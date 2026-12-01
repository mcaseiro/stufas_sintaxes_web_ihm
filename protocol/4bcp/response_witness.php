<?php
// SPDX-License-Identifier: Apache-2.0
require __DIR__.'/MockResponse.php';
while (($row=fgets(STDIN,8192))!==false) {
    $line=base64_decode(rtrim($row,"\n"),true);
    if($line===false) throw new RuntimeException('bad fixture encoding');
    try { $display=MockResponse::display($line); }
    catch (InvalidArgumentException|JsonException $e) { echo "REJECT\n"; continue; }
    echo $display,"\n";
}
