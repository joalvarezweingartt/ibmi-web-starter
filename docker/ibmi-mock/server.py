#!/usr/bin/env python3
import http.server, urllib.parse, xml.etree.ElementTree as ET

class Handler(http.server.BaseHTTPRequestHandler):
    def do_GET(self):
        parsed = urllib.parse.urlparse(self.path)
        xml_input = urllib.parse.parse_qs(parsed.query).get('', [''])[0]
        resp = ET.Element('script')
        pgm = ET.SubElement(resp, 'pgm')
        pgm.set('name', 'MOCK')
        out = ET.SubElement(pgm, 'parm')
        out.set('name', 'result')
        out.text = 'Mock response'
        self.send_response(200)
        self.send_header('Content-Type', 'text/xml')
        self.end_headers()
        self.wfile.write(ET.tostring(resp))

if __name__ == '__main__':
    server = http.server.HTTPServer(('0.0.0.0', 5001), Handler)
    print('IBM i Mock running on port 5001...')
    server.serve_forever()
