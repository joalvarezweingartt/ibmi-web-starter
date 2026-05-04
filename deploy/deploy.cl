 /*======================================================*/
 /*  DEPLOY CL - Deploy PHP Application to IBM i          */
 /*  Usage:  CALL DEPLOY ('/www/appdir')                  */
 /*======================================================*/
             PGM        PARM(&APPDIR)
             DCL        VAR(&APPDIR) TYPE(*CHAR) LEN(100)
             DCL        VAR(&CMD) TYPE(*CHAR) LEN(256)

 /* Step 1: Compile RPG service programs */
             CHGVAR     VAR(&CMD) VALUE('CRTBNDRPG PGM(MYLIB/CUSTOMER) +
                           SRCSTMF('' *TCAT &APPDIR *TCAT ''/rpg/customer.rpg'')')
             QCMDEXC    CMD(&CMD) LEN(256)

 /* Step 2: Copy PHP files to IFS */
             CHGVAR     VAR(&CMD) VALUE('CPY OBJ(''/' *TCAT &APPDIR *TCAT ''/php/'') +
                           TODIR(''/www/app/htdocs/'') SUBTREE(*ALL)')
             QCMDEXC    CMD(&CMD) LEN(256)

 /* Step 3: Start Apache if not running */
             CHGVAR     VAR(&CMD) VALUE('STRTCPSVR SERVER(*HTTP) +
                           HTTPSVR(APPSVR)')
             QCMDEXC    CMD(&CMD) LEN(256)

             SNDPGMMSG  MSG('Deployment complete for ' *TCAT &APPDIR)

             ENDPGM
