<?php
// AJUTINE fail parooliräsi genereerimiseks. Kustuta pärast kasutamist!

$parool = 'Kapakodu123';

$parooli_hash = password_hash($parool, PASSWORD_DEFAULT);

echo $parooli_hash;
