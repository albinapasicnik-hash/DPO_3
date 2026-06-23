<?php
$sectionsXml = simplexml_load_file('sections.xml');
$productsXml = simplexml_load_file('products.xml');

$productsBySection = [];
foreach ($productsXml->Товар as $product) {
    foreach ($product->Разделы->ИдРаздела as $sectionId) {
        $sid = (string)$sectionId;
        if (!isset($productsBySection[$sid])) {
            $productsBySection[$sid] = [];
        }
        $productsBySection[$sid][] = $product;
    }
}

$result = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><ЭлементыКаталога></ЭлементыКаталога>');
$sectionsNode = $result->addChild('Разделы');

foreach ($sectionsXml->Раздел as $section) {
    $sectionId = (string)$section->Ид;
    
    $sectionNode = $sectionsNode->addChild('Раздел');
    $sectionNode->addChild('Ид', $sectionId);
    $sectionNode->addChild('Наименование', (string)$section->Наименование);
    
    $goodsNode = $sectionNode->addChild('Товары');
    
    if (isset($productsBySection[$sectionId])) {
        foreach ($productsBySection[$sectionId] as $product) {
            $productNode = $goodsNode->addChild('Товар');
            $productNode->addChild('Ид', (string)$product->Ид);
            $productNode->addChild('Наименование', (string)$product->Наименование);
            $productNode->addChild('Артикул', (string)$product->Артикул);
        }
    }
}

$dom = dom_import_simplexml($result)->ownerDocument;
$dom->formatOutput = true;
$output = $dom->saveXML();

file_put_contents('output.xml', $output);
echo $output;
?>