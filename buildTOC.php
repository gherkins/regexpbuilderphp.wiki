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

file_put_contents("_Sidebar.md", $content);