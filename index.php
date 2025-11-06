<?php
require_once __DIR__ . '/src/AmoCrmV4Client.php';
require_once __DIR__ . '/src/LeadProcessor.php';

define('SUB_DOMAIN', 'strokshgr');
define('CLIENT_ID', 'd41b2575-87cc-464d-95e4-6395c3e49c6d');
define('CLIENT_SECRET', 'nJo2JPaISsOE2YOsI1p21hezH1MSJMKU9SFRGW3T3B1pJqGYM0g84YfCO5xBXIUZ');
define('CODE', 'def50200394cab5a838be691e3699019c72b435392efbe5afb976f0e91ee03a7a30dd9ea9f4ed03464ade55f9b89abf14227557b5dde79ee278ad6105362964e608ba400284d9fbee71ecb94a8acaa5ac6ee04efcd2127e884f22bc902fd67ab8bfe8dc512d0a042221716cc14cc45f0890f8275fce245b97da5d066396dd1d618d62a5c50156be5517367b400383a4634d12d96b1ff76e6c25782627e01071ca1b6d2e01f0296fdb7041802eb7e87509e3078fd00de5a3265e5b8ab7ca17aa75758f55382a6b7ad53994ec3b4a07ac246dcdd2001f3a69e1349be916b519c19d7623c071886c6cf2e87ec384ed757f29edcdd223d6624312039dec6cb72f594d63c24970adf5fa6bc912e5f8216bb87f02fd663d11d8cb1fd93e2f88cdee9fefbb0c6e7d0aff39769aaf289c16ca561c3bda1f82390309bc26366f5e97eb65a824081f38a652d230754ea97a070891ccfa1d39e5114cb1364362a65259edfe39b879de50156b4de35ad334b3a8a7d00574b6be9d639debe9d47444d9077fb89aaca76724844d65795cad2e48c17e5c95c175f05fb3743b737d04b4cb948b719db8342c3f88a73fb6fa42cb0f8898e6bb4df154c0c2713462d2470a400b1a876fa2ca8e53d74f445a784144e0f94ad4ad2823be453cf015b11d3f9f7e551b2066efb3f288d95e385ffd6f220');
define('REDIRECT_URL', 'https://strokshgr.amocrm.ru');

echo "<pre>";

try {
    $amoV4Client = new AmoCrmV4Client(SUB_DOMAIN, CLIENT_ID, CLIENT_SECRET, CODE, REDIRECT_URL);

    $leadProcessor = new LeadProcessor($amoV4Client);
    //$leadProcessor->budgetLeads();
    $leadProcessor->copyLeads();
}

catch (Exception $ex) {
    var_dump($ex);
    file_put_contents("ERROR_LOG.txt", 'Ошибка: ' . $ex->getMessage() . PHP_EOL . 'Код ошибки:' . $ex->getCode());
}


