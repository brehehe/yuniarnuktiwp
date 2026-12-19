---
customlog:
  -
    format: combined
    target: /etc/apache2/logs/domlogs/yuniarinukti.com
  -
    format: "\"%{%s}t %I .\\n%{%s}t %O .\""
    target: /etc/apache2/logs/domlogs/yuniarinukti.com-bytes_log
documentroot: /home/wwwa4998/public_html
group: wwwa4998
hascgi: 1
homedir: /home/wwwa4998
ip: 202.10.43.72
ipv6:
  2001:0df0:027b:0003:0000:0000:0002:e289:
    dedicated: 1
owner: admrwn3
phpopenbasedirprotect: 1
port: 80
scriptalias:
  -
    path: /home/wwwa4998/public_html/cgi-bin
    url: /cgi-bin/
serveradmin: webmaster@yuniarinukti.com
serveralias: www.yuniarinukti.com ipv6.yuniarinukti.com mail.yuniarinukti.com www.yuniarinukti.com.202-10-43-71.cpanel.site yuniarinukti.com.202-10-43-71.cpanel.site www.yuniarinukti.com.202-10-43-72.cpanel.site yuniarinukti.com.202-10-43-72.cpanel.site
servername: yuniarinukti.com
ssl: 1
usecanonicalname: 'Off'
user: wwwa4998
userdirprotect: ''
