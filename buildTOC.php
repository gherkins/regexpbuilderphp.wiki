<?php

$entries = [];

foreach (file("Home.md") as $line) {
    if (substr($line, 0, 1) === "#") {

        $link = str_replace(["#", "(", ")"], "", $line);
        $link = trim($link);
        $link = strtolower($link);
        $link = preg_replace(array('/[^-a-zA-Z0-9\s]/', '/[\s]/'), array('', '-'), $link);

        $title = substr($line, strpos($line, " ") + 1);
        $title = str_replace(["\n", "\r"], "", $title);

        $entries[] = sprintf("[%s](wiki/#%s)", $title, $link);

        if (substr($line, 0, 2) === "# ") {
            $entries[] = " ";
            $entries[] = " ";
        }

        if (substr($line, 0, 3) === "## ") {
            $entries[] = " ";
        }

    }
}

file_put_contents("_Sidebar.md", join("\n", $entries));