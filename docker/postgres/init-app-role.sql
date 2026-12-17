\getenv app_password DB_PASSWORD

CREATE ROLE marvel LOGIN PASSWORD :'app_password';
ALTER DATABASE marvel_identity OWNER TO marvel;
