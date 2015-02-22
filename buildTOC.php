<?php

$entries = [];
$content = "";

foreach (file("Home.md") as $line) {

    if (substr($line, 0, 2) === "# ") {
        continue;
    }

    if (substr($line, 0, 1) === "#") {

        $link = str_replace(["#", "(", ")"], "", $line);
        $link = trim($link);
        $link = strtolower($link);
        $link = preg_replace(array('/[^-a-zA-Z0-9\s]/', '/[\s]/'), array('', '-'), $link);

        $title = substr($line, strpos($line, " ") + 1);
        $title = str_replace(["\n", "\r"], "", $title);

        if (substr($line, 0, 3) === "## ") {

            if (count($entries) > 0) {
                sort($entries);
                $content .= join("\n", $entries) . "\n\n";
                $entries = [];
            }

            $content .= sprintf("**%s**\n\n", $title);
            continue;
        }

        $entries[] = sprintf("[%s](wiki/#%s)   ", $title, $link);


    }
}

sort($entries);
$content .= join("\n", $entries);
$content .= "\n";


require_once("../regexpbuilderphp/src/RegExpBuilder.php");
require_once("../regexpbuilderphp/src/RegExp.php");
$builder    = new \Gherkins\RegExpBuilderPHP\RegExpBuilder();
$builderRef = new ReflectionClass($builder);
$regExRef   = new ReflectionClass($builder->getRegExp());
foreach (array_merge(
             $builderRef->getMethods(ReflectionMethod::IS_PUBLIC),
             $regExRef->getMethods(ReflectionMethod::IS_PUBLIC)
         ) as $method) {
    if (false === strpos($content, sprintf("[%s", $method->getShortName()))) {
        echo sprintf("undocumented method %s\n", $method->getShortName());
    }
}


file_put_contents("_Sidebar.md", $content);