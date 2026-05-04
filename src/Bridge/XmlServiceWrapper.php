<?php
declare(strict_types=1);

namespace Neuraldev\Ibmi\Bridge;

class XmlServiceWrapper {
    private string $host;
    private string $user;
    private string $password;
    
    public function __construct(string $host, string $user, string $password) {
        $this->host = $host;
        $this->user = $user;
        $this->password = $password;
    }
    
    public function callProgram(string $program, array $params = []): array {
        $xml = $this->buildXml($program, $params);
        $response = $this->send($xml);
        return $this->parse($response);
    }
    
    public function callProcedure(string $schema, string $procedure, array $params = []): array {
        $xml = sprintf(
            '<script><sql>call %s.%s(%s)</sql></script>',
            $schema,
            $procedure,
            implode(',', array_map(fn($p) => '?' . $p, $params))
        );
        $response = $this->send($xml);
        return $this->parse($response);
    }
    
    private function buildXml(string $program, array $params): string {
        $xml = new \SimpleXMLElement('<script></script>');
        $pgm = $xml->addChild('pgm');
        $pgm->addAttribute('name', strtoupper(substr($program, 0, 10)));
        $pgm->addAttribute('lib', 'QGPL');
        
        foreach ($params as $name => $value) {
            $parm = $pgm->addChild('parm');
            $parm->addAttribute('name', $name);
            $parm[0] = (string) $value;
        }
        
        return $xml->asXML();
    }
    
    private function send(string $xml): string {
        $url = sprintf(
            'http://%s:5001/cgi-bin/xmlcgi.pgm?%s',
            $this->host,
            urlencode($xml)
        );
        
        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'timeout' => 30,
                'header' => 'Authorization: Basic ' . base64_encode("{$this->user}:{$this->password}"),
            ],
        ]);
        
        $result = @file_get_contents($url, false, $context);
        if ($result === false) {
            throw new \RuntimeException("XMLSERVICE connection failed: {$this->host}");
        }
        return $result;
    }
    
    private function parse(string $response): array {
        $xml = simplexml_load_string($response);
        if ($xml === false) {
            throw new \RuntimeException('Invalid XMLSERVICE response');
        }
        
        $result = [];
        if (isset($xml->pgm)) {
            foreach ($xml->pgm->parm as $parm) {
                $result[(string) $parm['name']] = (string) $parm;
            }
        }
        return $result;
    }
}
