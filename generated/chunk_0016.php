<?php
namespace AstroValidation;
function f660($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
$t1 = $l4 + 24; $t2 = 0; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l4 + 16; $t4 = 0; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l4 + 12; $t6 = ($l5) ? $l1 : 0; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 8; $t8 = 1; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$l5 = ($l0 + 320) & 0xFFFFFFFF;
do {
while (true) {
$t9 = f644(($l4 + 8) & 0xFFFFFFFF);
$l1 = $t9;
$t10 = ($l1 === 0);
if ($t10) { break 2; }
$t11 = $l1 + 8; if ($t11 + 1 > $__hbN) __oob($t11);
$t12 = f645(ord($__hbM[$t11]));
$l0 = $t12 & 65535;
$t13 = (($l0 & $l2) === $l0);
if ($t13) { continue 1; }
$t14 = f661($l1, $l3, $l2);
f306($l5, $t14);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l4 + 32) & 0xFFFFFFFF;
}

function f661($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l3 + 28; $t1 = 21; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 24; $t3 = ($l0 + 8) & 0xFFFFFFFF; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
f743(($l3 + 12) & 0xFFFFFFFF, 1063479, ($l3 + 24) & 0xFFFFFFFF);
$t4 = f510(1079148, ($l3 + 12) & 0xFFFFFFFF);
$t5 = $l0; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l0 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = f2628($t4, unpack('V', $__hbM, $t5)[1], unpack('V', $__hbM, $t6)[1]);
$t8 = f1409($t7, $l1, $l2);
$l0 = $t8;
$__hbG0 = ($l3 + 32) & 0xFFFFFFFF;
return $l0;
}

function f662($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
$t1 = $l4 + 24; $t2 = 0; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l4 + 16; $t4 = 0; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l4 + 12; $t6 = ($l5) ? $l1 : 0; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 8; $t8 = 1; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$l5 = ($l0 + 320) & 0xFFFFFFFF;
do {
while (true) {
$t9 = f644(($l4 + 8) & 0xFFFFFFFF);
$l1 = $t9;
$t10 = ($l1 === 0);
if ($t10) { break 2; }
$t11 = $l1 + 8; if ($t11 + 1 > $__hbN) __oob($t11);
$t12 = f645(ord($__hbM[$t11]));
$l0 = $t12 & 65535;
$t13 = (($l0 & $l2) === $l0);
if ($t13) { continue 1; }
$t14 = f649($l1, $l3, $l2);
f306($l5, $t14);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l4 + 32) & 0xFFFFFFFF;
}

function f663($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
$t1 = $l4 + 24; $t2 = 0; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l4 + 16; $t4 = 0; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l4 + 12; $t6 = ($l5) ? $l1 : 0; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 8; $t8 = 1; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$l5 = ($l0 + 320) & 0xFFFFFFFF;
do {
while (true) {
$t9 = f644(($l4 + 8) & 0xFFFFFFFF);
$l1 = $t9;
$t10 = ($l1 === 0);
if ($t10) { break 2; }
$t11 = $l1 + 8; if ($t11 + 1 > $__hbN) __oob($t11);
$t12 = f645(ord($__hbM[$t11]));
$l0 = $t12 & 65535;
$t13 = (($l0 & $l2) === $l0);
if ($t13) { continue 1; }
$t14 = f664($l1, $l3, $l2);
f306($l5, $t14);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l4 + 32) & 0xFFFFFFFF;
}

function f664($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l3 + 28; $t1 = 21; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 24; $t3 = ($l0 + 8) & 0xFFFFFFFF; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
f743(($l3 + 12) & 0xFFFFFFFF, 1063284, ($l3 + 24) & 0xFFFFFFFF);
$t4 = f510(1080210, ($l3 + 12) & 0xFFFFFFFF);
$t5 = $l0; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l0 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = f2628($t4, unpack('V', $__hbM, $t5)[1], unpack('V', $__hbM, $t6)[1]);
$t8 = f1409($t7, $l1, $l2);
$l0 = $t8;
$__hbG0 = ($l3 + 32) & 0xFFFFFFFF;
return $l0;
}

function f665($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l3 + 28; $t1 = 21; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 24; $t3 = ($l0 + 8) & 0xFFFFFFFF; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
f743(($l3 + 12) & 0xFFFFFFFF, 1063682, ($l3 + 24) & 0xFFFFFFFF);
$t4 = f510(1080973, ($l3 + 12) & 0xFFFFFFFF);
$t5 = $l0; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l0 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = f2628($t4, unpack('V', $__hbM, $t5)[1], unpack('V', $__hbM, $t6)[1]);
$t8 = f1409($t7, $l1, $l2);
$l0 = $t8;
$__hbG0 = ($l3 + 32) & 0xFFFFFFFF;
return $l0;
}

function f666($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
$t1 = $l4 + 24; $t2 = 0; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l4 + 16; $t4 = 0; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l4 + 12; $t6 = ($l5) ? $l1 : 0; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 8; $t8 = 1; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$l5 = ($l0 + 320) & 0xFFFFFFFF;
do {
while (true) {
$t9 = f644(($l4 + 8) & 0xFFFFFFFF);
$l1 = $t9;
$t10 = ($l1 === 0);
if ($t10) { break 2; }
$t11 = $l1 + 8; if ($t11 + 1 > $__hbN) __oob($t11);
$t12 = f645(ord($__hbM[$t11]));
$l0 = $t12 & 65535;
$t13 = (($l0 & $l2) === $l0);
if ($t13) { continue 1; }
$t14 = f667($l1, $l1, $l1);
f306($l5, $t14);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l4 + 32) & 0xFFFFFFFF;
}

function f667($l0, $l1, $l2) {
global $__hbM, $__hbN;
$t0 = f509(1081887, 5, 1081892, 67);
$t1 = $l0; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l0 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = f2628($t0, unpack('V', $__hbM, $t1)[1], unpack('V', $__hbM, $t2)[1]);
$t4 = f2633($t3, 1081959, 129);
return $t4;
}

function f668($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
$t1 = $l4 + 24; $t2 = 0; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l4 + 16; $t4 = 0; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l4 + 12; $t6 = ($l5) ? $l1 : 0; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 8; $t8 = 1; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$l5 = ($l0 + 320) & 0xFFFFFFFF;
do {
while (true) {
$t9 = f644(($l4 + 8) & 0xFFFFFFFF);
$l1 = $t9;
$t10 = ($l1 === 0);
if ($t10) { break 2; }
$t11 = $l1 + 8; if ($t11 + 1 > $__hbN) __oob($t11);
$t12 = f645(ord($__hbM[$t11]));
$l0 = $t12 & 65535;
$t13 = (($l0 & $l2) === $l0);
if ($t13) { continue 1; }
$t14 = f650($l1, $l3, $l2);
f306($l5, $t14);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l4 + 32) & 0xFFFFFFFF;
}

function f669($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l1 <= (((unpack('V', $__hbM, $t0)[1]) - $l2) & 0xFFFFFFFF));
if ($t2) { break 1; }
f637($l0, $l2, $l1);
} while (false);
}

function f670($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l1 <= (((unpack('V', $__hbM, $t0)[1]) - $l2) & 0xFFFFFFFF));
if ($t2) { break 1; }
f639($l0, $l2, $l1);
} while (false);
}

function f671($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l1 <= (((unpack('V', $__hbM, $t0)[1]) - $l2) & 0xFFFFFFFF));
if ($t2) { break 1; }
f641($l0, $l2, $l1);
} while (false);
}

function f672($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__hbG0;
$l7 = 0;
$l7 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l7;
f2778($l7, $l3, $l4, $l1, $l2);
f237($l0, $l1, $l2, $l7, $l5, $l6);
$__hbG0 = ($l7 + 64) & 0xFFFFFFFF;
}

function f673($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbG0;
$l6 = 0;
$l6 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l6;
f2777(($l6 + 4) & 0xFFFFFFFF, $l3, $l1, $l2);
f240($l0, $l1, $l2, ($l6 + 4) & 0xFFFFFFFF, $l4, $l5);
$__hbG0 = ($l6 + 32) & 0xFFFFFFFF;
}

function f674($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
while (true) {
$t0 = $l0 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
do {
do {
do {
$t1 = $l0; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ord($__hbM[$t1]);
if ($t2 === 0) { break 5; } elseif ($t2 === 1) { break 1; } elseif ($t2 === 2) { break 2; } elseif ($t2 === 3) { break 3; } else { break 5; }
} while (false);
f675($l2, $l1);
return;
} while (false);
f676($l2, $l1);
return;
} while (false);
$l0 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f677($l1, $l2);
}

function f675($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f2604(($l2 + 8) & 0xFFFFFFFF, ($l0 + 8) & 0xFFFFFFFF);
$t0 = $l2 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = ((unpack('V', $__hbM, $t0)[1]) << (5 & 31)) & 0xFFFFFFFF;
$t1 = $l2 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
do {
while (true) {
$t2 = ($l3 === 0);
if ($t2) { break 2; }
f674(($l4 + 16) & 0xFFFFFFFF, $l1);
$l3 = ($l3 + 4294967264) & 0xFFFFFFFF;
$l4 = ($l4 + 32) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t3 = $l0 + 24; if ($t3 + 4 > $__hbN) __oob($t3);
$l3 = unpack('V', $__hbM, $t3)[1];
$t4 = ($l3 === 0);
if ($t4) { break 1; }
f674(($l3 + 8) & 0xFFFFFFFF, $l1);
} while (false);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f676($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f2604(($l2 + 8) & 0xFFFFFFFF, ($l0 + 8) & 0xFFFFFFFF);
$t0 = $l2 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = ((unpack('V', $__hbM, $t0)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t1 = $l2 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
while (true) {
do {
do {
$t2 = ($l4 === 0);
if ($t2) { break 1; }
$t3 = ($l3 === 0);
if ($t3) { break 1; }
$t4 = $l4; if ($t4 + 1 > $__hbN) __oob($t4);
$t5 = ((ord($__hbM[$t4])) === 255);
if ($t5) { break 2; }
f674($l4, $l1);
break 2;
} while (false);
do {
$t6 = $l0 + 24; if ($t6 + 4 > $__hbN) __oob($t6);
$l4 = unpack('V', $__hbM, $t6)[1];
$t7 = ($l4 === 0);
if ($t7) { break 1; }
f674(($l4 + 8) & 0xFFFFFFFF, $l1);
} while (false);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}

function f677($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l2 = ($__hbG0 - 112) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
$t2 = $l1 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l5 = unpack('V', $__hbM, $t2)[1];
$t3 = $l1 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$l6 = unpack('V', $__hbM, $t3)[1];
$t4 = $l0; if ($t4 + 4 > $__hbN) __oob($t4);
$l7 = unpack('V', $__hbM, $t4)[1];
$t5 = $l7 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$l8 = unpack('V', $__hbM, $t5)[1];
$t6 = $l7; if ($t6 + 4 > $__hbN) __oob($t6);
$l9 = unpack('V', $__hbM, $t6)[1];
$t7 = $l0 + 4; if ($t7 + 4 > $__hbN) __oob($t7);
f2577(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t7)[1]);
$t8 = $l2 + 12; if ($t8 + 4 > $__hbN) __oob($t8);
$l10 = unpack('V', $__hbM, $t8)[1];
$t9 = $l2 + 8; if ($t9 + 4 > $__hbN) __oob($t9);
$l11 = unpack('V', $__hbM, $t9)[1];
do {
do {
$t10 = $l0 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l12 = unpack('V', $__hbM, $t10)[1];
$t11 = $l12 + 8; if ($t11 + 4 > $__hbN) __oob($t11);
$l13 = unpack('V', $__hbM, $t11)[1];
$t12 = $l13;
if ($t12) { break 1; }
break 2;
} while (false);
$t13 = $l12 + 12; if ($t13 + 4 > $__hbN) __oob($t13);
$l14 = unpack('V', $__hbM, $t13)[1];
$t14 = $l12 + 4; if ($t14 + 4 > $__hbN) __oob($t14);
$l15 = unpack('V', $__hbM, $t14)[1];
$t15 = $l12; if ($t15 + 4 > $__hbN) __oob($t15);
$l12 = unpack('V', $__hbM, $t15)[1];
} while (false);
$t16 = $l2 + 104; $t17 = $l5; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l2 + 100; $t19 = $l6; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l2 + 96; $t21 = $l3; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l2 + 92; $t23 = $l4; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l2 + 88; $t25 = 0; if ($t24 + 1 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255);
$t26 = $l2 + 84; $t27 = $l5; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l2 + 80; $t29 = $l6; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l2 + 76; $t31 = $l3; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l2 + 72; $t33 = $l4; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l2 + 68; $t35 = 0; if ($t34 + 1 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255);
$t36 = $l2 + 48; $t37 = 3; if ($t36 + 1 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255);
$t38 = $l2 + 44; $t39 = $l14; if ($t38 + 4 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255); $__hbM[$t38 + 1] = chr(($t39 >> 8) & 255); $__hbM[$t38 + 2] = chr(($t39 >> 16) & 255); $__hbM[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l2 + 40; $t41 = $l13; if ($t40 + 4 > $__hbN) __oob($t40);
$__hbM[$t40] = chr($t41 & 255); $__hbM[$t40 + 1] = chr(($t41 >> 8) & 255); $__hbM[$t40 + 2] = chr(($t41 >> 16) & 255); $__hbM[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l2 + 36; $t43 = $l15; if ($t42 + 4 > $__hbN) __oob($t42);
$__hbM[$t42] = chr($t43 & 255); $__hbM[$t42 + 1] = chr(($t43 >> 8) & 255); $__hbM[$t42 + 2] = chr(($t43 >> 16) & 255); $__hbM[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l2 + 32; $t45 = $l12; if ($t44 + 4 > $__hbN) __oob($t44);
$__hbM[$t44] = chr($t45 & 255); $__hbM[$t44 + 1] = chr(($t45 >> 8) & 255); $__hbM[$t44 + 2] = chr(($t45 >> 16) & 255); $__hbM[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l2 + 28; $t47 = $l8; if ($t46 + 4 > $__hbN) __oob($t46);
$__hbM[$t46] = chr($t47 & 255); $__hbM[$t46 + 1] = chr(($t47 >> 8) & 255); $__hbM[$t46 + 2] = chr(($t47 >> 16) & 255); $__hbM[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l2 + 24; $t49 = $l9; if ($t48 + 4 > $__hbN) __oob($t48);
$__hbM[$t48] = chr($t49 & 255); $__hbM[$t48 + 1] = chr(($t49 >> 8) & 255); $__hbM[$t48 + 2] = chr(($t49 >> 16) & 255); $__hbM[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l2 + 16; $t51 = $l11; if ($t50 + 4 > $__hbN) __oob($t50);
$__hbM[$t50] = chr($t51 & 255); $__hbM[$t50 + 1] = chr(($t51 >> 8) & 255); $__hbM[$t50 + 2] = chr(($t51 >> 16) & 255); $__hbM[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l7 + 72; if ($t52 + 1 > $__hbN) __oob($t52);
$t53 = $l2 + 108; $t54 = ord($__hbM[$t52]); if ($t53 + 1 > $__hbN) __oob($t53);
$__hbM[$t53] = chr($t54 & 255);
$t55 = $l2 + 20; $t56 = $l10; if ($t55 + 4 > $__hbN) __oob($t55);
$__hbM[$t55] = chr($t56 & 255); $__hbM[$t55 + 1] = chr(($t56 >> 8) & 255); $__hbM[$t55 + 2] = chr(($t56 >> 16) & 255); $__hbM[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l0 + 12; if ($t57 + 4 > $__hbN) __oob($t57);
$l0 = unpack('V', $__hbM, $t57)[1];
f700($l0, ($l2 + 16) & 0xFFFFFFFF);
$t58 = $l1 + 8; if ($t58 + 4 > $__hbN) __oob($t58);
$t59 = $l1 + 12; if ($t59 + 4 > $__hbN) __oob($t59);
$t60 = $l1; if ($t60 + 4 > $__hbN) __oob($t60);
$t61 = $l1 + 4; if ($t61 + 4 > $__hbN) __oob($t61);
f701($l0, unpack('V', $__hbM, $t58)[1], unpack('V', $__hbM, $t59)[1], unpack('V', $__hbM, $t60)[1], unpack('V', $__hbM, $t61)[1]);
$__hbG0 = ($l2 + 112) & 0xFFFFFFFF;
}

function f678($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
do {
$t0 = ($l3 < $l1);
if ($t0) { break 1; }
$t1 = $l0 + 4; $t2 = ($l3 - $l1) & 0xFFFFFFFF; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0; $t4 = ($l2 + $l1) & 0xFFFFFFFF; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
return;
} while (false);
f2958($l1, $l3, $l3, $l4);
throw new \RuntimeException('wasm trap: unreachable');
}

function f679($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
do {
while (true) {
$t2 = ($l1 === $l2);
if ($t2) { break 2; }
$l3 = ($l1 + 96) & 0xFFFFFFFF;
$t3 = $l0; $t4 = $l3; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$l4 = ($l1 + 92) & 0xFFFFFFFF;
$l1 = $l3;
$t5 = $l4; if ($t5 + 1 > $__hbN) __oob($t5);
$t6 = ((ord($__hbM[$t5])) !== 2);
if ($t6) { continue 1; }
break;
}
} while (false);
}

function f680($l0) {
while (true) {
$t0 = f681($l0);
$t1 = (($t0 & 255) !== 2);
if ($t1) { continue 1; }
break;
}
}

function f681($l0) {
global $__hbM, $__hbN;
$l1 = 0;
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l1 !== (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
$s0 = 2;
return $s0;
} while (false);
$t3 = $l0; $t4 = ($l1 + 8) & 0xFFFFFFFF; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l1; if ($t5 + 1 > $__hbN) __oob($t5);
return ord($__hbM[$t5]);
}

function f682($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
do {
while (true) {
$t2 = ($l1 === $l2);
if ($t2) { break 2; }
$l3 = ($l1 + 16) & 0xFFFFFFFF;
$t3 = $l0; $t4 = $l3; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l1; if ($t5 + 1 > $__hbN) __oob($t5);
$l4 = ord($__hbM[$t5]);
$l1 = $l3;
$t6 = ($l4 !== 255);
if ($t6) { continue 1; }
break;
}
} while (false);
}

function f683($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0; $t2 = 0; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
while (true) {
do {
$t3 = $l3;
if ($t3) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t4 = $l3; if ($t4 + 4 > $__hbN) __oob($t4);
$l0 = unpack('V', $__hbM, $t4)[1];
$t5 = $l2; $t6 = $l0; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l3 + 4; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = $l2 + 4; $t9 = ($l0 + (__mul32((unpack('V', $__hbM, $t7)[1]), 12))) & 0xFFFFFFFF; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$l3 = 0;
$t10 = f684($l2);
$l0 = $t10;
$t11 = ($l0 === 0);
if ($t11) { continue 1; }
break;
}
return $l0;
}

function f684($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
while (true) {
do {
$t2 = ($l1 !== $l2);
if ($t2) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$l3 = ($l1 + 12) & 0xFFFFFFFF;
$t3 = $l0; $t4 = $l3; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$l4 = ($l1 + 8) & 0xFFFFFFFF;
$l1 = $l3;
$t5 = $l4; if ($t5 + 1 > $__hbN) __oob($t5);
$t6 = ((ord($__hbM[$t5])) !== 4);
if ($t6) { continue 1; }
break;
}
return ($l3 + 4294967284) & 0xFFFFFFFF;
}

function f685($l0, $l1, $l2) {
f1433($l0, $l2, $l1, $l2);
}

function f686($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f2604(($l2 + 8) & 0xFFFFFFFF, ($l0 + 8) & 0xFFFFFFFF);
$t0 = $l2 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$l0 = __mul32((unpack('V', $__hbM, $t0)[1]), 36);
$t1 = $l2 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
do {
while (true) {
$t2 = ($l0 === 0);
if ($t2) { break 2; }
f674(($l3 + 8) & 0xFFFFFFFF, $l1);
$l0 = ($l0 + 4294967260) & 0xFFFFFFFF;
$l3 = ($l3 + 36) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f687($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
do {
while (true) {
$l3 = $l1;
$t2 = ($l3 === $l2);
if ($t2) { break 2; }
$l1 = ($l3 + 1) & 0xFFFFFFFF;
$t3 = $l0; $t4 = $l1; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l3; if ($t5 + 1 > $__hbN) __oob($t5);
$l4 = ((ord($__hbM[$t5])) + 4294967287) & 0xFFFFFFFF;
$t6 = ($l4 > 23);
if ($t6) { break 2; }
$t7 = ((1 << ($l4 & 31)) & 0xFFFFFFFF) & 8388635;
if ($t7) { continue 1; }
break;
}
} while (false);
return (int)(($l3 !== $l2));
}

function f688($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
f494($l0, $l2, ($l2 + (__mul32((unpack('V', $__hbM, $t1)[1]), 20))) & 0xFFFFFFFF, $l1);
}

function f689($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l2 + 8; $t2 = unpack('V', $__hbM, $t0)[1]; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l1 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$l3 = unpack('V', $__hbM, $t3)[1];
$t4 = $l2; $t5 = $l3; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l2 + 4; $t7 = $l3; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l1 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = $l2 + 12; $t10 = ($l3 + (((unpack('V', $__hbM, $t8)[1]) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
f690($l0, $l2);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f690($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
f1369($l0, $l3, (((unpack('V', $__hbM, $t1)[1]) - $l3) & 0xFFFFFFFF) >> (2 & 31));
$t2 = $l1 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l0 = unpack('V', $__hbM, $t2)[1];
$t3 = $l1; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l2 + 12; $t5 = unpack('V', $__hbM, $t3)[1]; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l2 + 8; $t7 = $l0; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
f547(($l2 + 8) & 0xFFFFFFFF);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f691($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
f2575(($l3 + 8) & 0xFFFFFFFF, $l2);
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l3 + 8; if ($t1 + 1 > $__hbN) __oob($t1);
$l4 = ord($__hbM[$t1]);
$t2 = $l3 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l1 + 4; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l1; if ($t5 + 1 > $__hbN) __oob($t5);
$l5 = ord($__hbM[$t5]);
$t6 = $l1; $t7 = $l4; if ($t6 + 1 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255);
$t8 = $l0 + 4; $t9 = $l2; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0; $t11 = $l5; if ($t10 + 1 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f692($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = (unpack('V', $__hbM, $t0)[1]); if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l0 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = (unpack('V', $__hbM, $t2)[1]); if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = f693(unpack('V', $__hbM, $t1)[1], ((((unpack('V', $__hbM, $t3)[1]) - (($l1 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF);
return $t4;
}

function f693($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l1 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = f586(unpack('V', $__hbM, $t0)[1], unpack('V', $__hbM, $t1)[1], unpack('V', $__hbM, $t2)[1], unpack('V', $__hbM, $t3)[1]);
return $t4;
}

function f694($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = f2761(unpack('V', $__hbM, $t0)[1], $l1);
return $t1;
}

function f695($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = (unpack('V', $__hbM, $t0)[1]); if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l0 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = (unpack('V', $__hbM, $t2)[1]); if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = f381(unpack('V', $__hbM, $t1)[1], ((((unpack('V', $__hbM, $t3)[1]) + (__mul32(((0 - $l1) & 0xFFFFFFFF), 24))) & 0xFFFFFFFF) + 4294967272) & 0xFFFFFFFF);
return $t4;
}

function f696($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = (unpack('V', $__hbM, $t1)[1]); if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = f697(unpack('V', $__hbM, $t0)[1], ((((unpack('V', $__hbM, $t2)[1]) - (($l1 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF);
return $t3;
}

function f697($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = f381(unpack('V', $__hbM, $t0)[1], $l1);
return $t1;
}

function f698($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__hbG0 - 96) & 0xFFFFFFFF;
$__hbG0 = $l3;
f1049(($l3 + 8) & 0xFFFFFFFF, $l1, 0, $l2);
do {
do {
$t0 = $l3 + 92; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ((ord($__hbM[$t0])) !== 2);
if ($t1) { break 1; }
$t2 = $l3 + 84; if ($t2 + 1 > $__hbN) __oob($t2);
$l4 = ord($__hbM[$t2]);
$t3 = $l3 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$l5 = unpack('V', $__hbM, $t3)[1];
$t4 = $l3 + 8; if ($t4 + 4 > $__hbN) __oob($t4);
$l6 = unpack('V', $__hbM, $t4)[1];
do {
do {
$t5 = $l1 + 544; if ($t5 + 4 > $__hbN) __oob($t5);
$l7 = unpack('V', $__hbM, $t5)[1];
$t6 = $l7 + 8; if ($t6 + 4 > $__hbN) __oob($t6);
$l2 = unpack('V', $__hbM, $t6)[1];
$t7 = $l2 + 16; if ($t7 + 4 > $__hbN) __oob($t7);
$l1 = unpack('V', $__hbM, $t7)[1];
$t8 = ($l1 < 80);
if ($t8) { break 1; }
$l1 = (($l1 + 4294967216) & 0xFFFFFFFF) & 4294967292;
$t9 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = ($l1 < (unpack('V', $__hbM, $t9)[1]));
if ($t10) { break 1; }
$t11 = $l2 + 16; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
break 2;
} while (false);
$t13 = f2853($l7, 4, 80);
$l1 = $t13;
$t14 = ($l1 === 0);
if ($t14) { break 3; }
} while (false);
$t15 = $l1 + 4; $t16 = $l5; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l1; $t18 = $l6; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
__copy($__hbM, ($l1 + 8) & 0xFFFFFFFF, ((($l3 + 8) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, 36);
$t19 = $l1 + 76; $t20 = $l4; if ($t19 + 1 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255);
$t21 = $l1 + 72; $t22 = 4294967295; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l3 + 76; if ($t23 + 4 > $__hbN) __oob($t23);
$t24 = $l1 + 68; $t25 = unpack('V', $__hbM, $t23)[1]; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l3 + 68; if ($t26 + 8 > $__hbN) __oob($t26);
$t27 = $l1 + 60; $t28 = unpack('P', $__hbM, $t26)[1]; if ($t27 + 8 > $__hbN) __oob($t27);
__st64($__hbM, $t27, $t28);
$t29 = $l3 + 60; if ($t29 + 8 > $__hbN) __oob($t29);
$t30 = $l1 + 52; $t31 = unpack('P', $__hbM, $t29)[1]; if ($t30 + 8 > $__hbN) __oob($t30);
__st64($__hbM, $t30, $t31);
$t32 = $l3 + 52; if ($t32 + 8 > $__hbN) __oob($t32);
$t33 = $l1 + 44; $t34 = unpack('P', $__hbM, $t32)[1]; if ($t33 + 8 > $__hbN) __oob($t33);
__st64($__hbM, $t33, $t34);
$t35 = $l0 + 4; $t36 = $l1; if ($t35 + 4 > $__hbN) __oob($t35);
$__hbM[$t35] = chr($t36 & 255); $__hbM[$t35 + 1] = chr(($t36 >> 8) & 255); $__hbM[$t35 + 2] = chr(($t36 >> 16) & 255); $__hbM[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l0; $t38 = 0; if ($t37 + 1 > $__hbN) __oob($t37);
$__hbM[$t37] = chr($t38 & 255);
$__hbG0 = ($l3 + 96) & 0xFFFFFFFF;
return;
} while (false);
f2953(1067337, 40, 1069344);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f699($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 96) & 0xFFFFFFFF;
$__hbG0 = $l3;
f1049(($l3 + 8) & 0xFFFFFFFF, $l1, 1, $l2);
do {
$t0 = $l3 + 92; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ((ord($__hbM[$t0])) === 2);
if ($t1) { break 1; }
__copy($__hbM, $l0, ($l3 + 8) & 0xFFFFFFFF, 88);
$__hbG0 = ($l3 + 96) & 0xFFFFFFFF;
return;
} while (false);
f2953(1067337, 40, 1069328);
throw new \RuntimeException('wasm trap: unreachable');
}

function f700($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
do {
$t0 = $l0 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l2 !== (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
$t3 = f710($l0, $l2, 1);
$t4 = (($t3 & 255) !== 2);
if ($t4) { break 2; }
$t5 = $l0 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$l2 = unpack('V', $__hbM, $t5)[1];
} while (false);
$t6 = $l0; if ($t6 + 4 > $__hbN) __oob($t6);
__copy($__hbM, ((unpack('V', $__hbM, $t6)[1]) + (__mul32($l2, 96))) & 0xFFFFFFFF, $l1, 96);
$t7 = $l0 + 4; $t8 = ($l2 + 1) & 0xFFFFFFFF; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
return;
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
}

function f701($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l5 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l5;
$t0 = $l5 + 40; $t1 = $l2; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l5 + 36; $t3 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$l6 = ($l0 + 124) & 0xFFFFFFFF;
$l7 = ($l0 + 144) & 0xFFFFFFFF;
$t4 = f507($l7, ($l5 + 36) & 0xFFFFFFFF);
$l14 = $t4;
$t5 = $l5 + 44; $t6 = ($l5 + 36) & 0xFFFFFFFF; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
$t7 = $l0 + 132; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = unpack('V', $__hbM, $t7)[1];
if ($t8) { break 1; }
f481(($l5 + 24) & 0xFFFFFFFF, $l6, 1, $l7, 1);
} while (false);
$t9 = $l5 + 52; $t10 = $l6; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l5 + 48; $t12 = ($l5 + 44) & 0xFFFFFFFF; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$l8 = 0;
$t13 = $l5 + 60; $t14 = 0; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0 + 128; if ($t15 + 4 > $__hbN) __oob($t15);
$l9 = unpack('V', $__hbM, $t15)[1];
$l7 = $l9 & (($l14 & 0xFFFFFFFF));
$t16 = $l5 + 56; $t17 = $l7; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$l15 = __shru64($l14, 25);
$l16 = __mul64($l15, 72340172838076673);
$t18 = $l0 + 124; if ($t18 + 4 > $__hbN) __oob($t18);
$l10 = unpack('V', $__hbM, $t18)[1];
$l11 = 0;
do {
do {
while (true) {
$t19 = (($l10 + $l7) & 0xFFFFFFFF); if ($t19 + 8 > $__hbN) __oob($t19);
$l14 = unpack('P', $__hbM, $t19)[1];
$t20 = $l5 + 64; $t21 = $l14; if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
$l17 = $l14 ^ $l16;
$t22 = $l5 + 72; $t23 = (($l17 ^ -1) & (__add64($l17, -72340172838076673))) & -9187201950435737472; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
do {
while (true) {
f472(($l5 + 16) & 0xFFFFFFFF, ($l5 + 72) & 0xFFFFFFFF);
$t24 = $l5 + 16; if ($t24 + 4 > $__hbN) __oob($t24);
$t25 = ((unpack('V', $__hbM, $t24)[1]) !== 1);
if ($t25) { break 2; }
$t26 = $l5 + 20; if ($t26 + 4 > $__hbN) __oob($t26);
$l12 = (((unpack('V', $__hbM, $t26)[1]) + $l7) & 0xFFFFFFFF) & $l9;
$t27 = f696(($l5 + 48) & 0xFFFFFFFF, $l12);
$t28 = ($t27 === 0);
if ($t28) { continue 1; }
break;
}
$l7 = ($l10 - (($l12 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l10 = ($l7 + 4294967292) & 0xFFFFFFFF;
$t29 = $l10; if ($t29 + 4 > $__hbN) __oob($t29);
$l6 = unpack('V', $__hbM, $t29)[1];
$t30 = $l10; $t31 = $l4; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$l7 = ($l7 + 4294967288) & 0xFFFFFFFF;
$t32 = $l7; if ($t32 + 4 > $__hbN) __oob($t32);
$l10 = unpack('V', $__hbM, $t32)[1];
$t33 = $l7; $t34 = $l3; if ($t33 + 4 > $__hbN) __oob($t33);
$__hbM[$t33] = chr($t34 & 255); $__hbM[$t33 + 1] = chr(($t34 >> 8) & 255); $__hbM[$t33 + 2] = chr(($t34 >> 16) & 255); $__hbM[$t33 + 3] = chr(($t34 >> 24) & 255);
do {
$t35 = $l0 + 20; if ($t35 + 4 > $__hbN) __oob($t35);
$l7 = unpack('V', $__hbM, $t35)[1];
$t36 = $l0 + 24; if ($t36 + 4 > $__hbN) __oob($t36);
$t37 = ($l7 !== (unpack('V', $__hbM, $t36)[1]));
if ($t37) { break 1; }
$t38 = f642(($l0 + 16) & 0xFFFFFFFF, $l7, 1);
$t39 = (($t38 & 255) !== 2);
if ($t39) { break 5; }
$t40 = $l0 + 20; if ($t40 + 4 > $__hbN) __oob($t40);
$l7 = unpack('V', $__hbM, $t40)[1];
} while (false);
$t41 = $l0 + 20; $t42 = ($l7 + 1) & 0xFFFFFFFF; if ($t41 + 4 > $__hbN) __oob($t41);
$__hbM[$t41] = chr($t42 & 255); $__hbM[$t41 + 1] = chr(($t42 >> 8) & 255); $__hbM[$t41 + 2] = chr(($t42 >> 16) & 255); $__hbM[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l0 + 16; if ($t43 + 4 > $__hbN) __oob($t43);
$l0 = ((unpack('V', $__hbM, $t43)[1]) + (($l7 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t44 = $l0 + 12; $t45 = $l2; if ($t44 + 4 > $__hbN) __oob($t44);
$__hbM[$t44] = chr($t45 & 255); $__hbM[$t44 + 1] = chr(($t45 >> 8) & 255); $__hbM[$t44 + 2] = chr(($t45 >> 16) & 255); $__hbM[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l0 + 8; $t47 = $l1; if ($t46 + 4 > $__hbN) __oob($t46);
$__hbM[$t46] = chr($t47 & 255); $__hbM[$t46 + 1] = chr(($t47 >> 8) & 255); $__hbM[$t46 + 2] = chr(($t47 >> 16) & 255); $__hbM[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l0 + 4; $t49 = $l6; if ($t48 + 4 > $__hbN) __oob($t48);
$__hbM[$t48] = chr($t49 & 255); $__hbM[$t48 + 1] = chr(($t49 >> 8) & 255); $__hbM[$t48 + 2] = chr(($t49 >> 16) & 255); $__hbM[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l0; $t51 = $l10; if ($t50 + 4 > $__hbN) __oob($t50);
$__hbM[$t50] = chr($t51 & 255); $__hbM[$t50 + 1] = chr(($t51 >> 8) & 255); $__hbM[$t50 + 2] = chr(($t51 >> 16) & 255); $__hbM[$t50 + 3] = chr(($t51 >> 24) & 255);
break 3;
} while (false);
do {
$t52 = $l8;
if ($t52) { break 1; }
f731(($l5 + 8) & 0xFFFFFFFF, $l6, ($l5 + 64) & 0xFFFFFFFF, ($l5 + 56) & 0xFFFFFFFF);
$t53 = $l5 + 12; if ($t53 + 4 > $__hbN) __oob($t53);
$l13 = unpack('V', $__hbM, $t53)[1];
$t54 = $l5 + 8; if ($t54 + 4 > $__hbN) __oob($t54);
$l8 = unpack('V', $__hbM, $t54)[1];
} while (false);
do {
do {
$t55 = ($l8 !== 1);
if ($t55) { break 1; }
$t56 = ((($l14 & ($l14 << (1 & 63))) & -9187201950435737472) !== 0);
if ($t56) { break 2; }
} while (false);
$l11 = ($l11 + 8) & 0xFFFFFFFF;
$t57 = $l5 + 60; $t58 = $l11; if ($t57 + 4 > $__hbN) __oob($t57);
$__hbM[$t57] = chr($t58 & 255); $__hbM[$t57 + 1] = chr(($t58 >> 8) & 255); $__hbM[$t57 + 2] = chr(($t58 >> 16) & 255); $__hbM[$t57 + 3] = chr(($t58 >> 24) & 255);
$l7 = (($l7 + $l11) & 0xFFFFFFFF) & $l9;
$t59 = $l5 + 56; $t60 = $l7; if ($t59 + 4 > $__hbN) __oob($t59);
$__hbM[$t59] = chr($t60 & 255); $__hbM[$t59 + 1] = chr(($t60 >> 8) & 255); $__hbM[$t59 + 2] = chr(($t60 >> 16) & 255); $__hbM[$t59 + 3] = chr(($t60 >> 24) & 255);
continue 2;
} while (false);
break;
}
$t61 = f732($l6, $l13);
$l0 = $t61;
$t62 = (($l10 + $l0) & 0xFFFFFFFF); if ($t62 + 1 > $__hbN) __oob($t62);
f733($l6, $l0, ord($__hbM[$t62]), ($l15 & 0xFFFFFFFF));
$t63 = $l6; if ($t63 + 4 > $__hbN) __oob($t63);
$l0 = ((unpack('V', $__hbM, $t63)[1]) - (($l0 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t64 = (($l0 + 4294967292) & 0xFFFFFFFF); $t65 = $l4; if ($t64 + 4 > $__hbN) __oob($t64);
$__hbM[$t64] = chr($t65 & 255); $__hbM[$t64 + 1] = chr(($t65 >> 8) & 255); $__hbM[$t64 + 2] = chr(($t65 >> 16) & 255); $__hbM[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = (($l0 + 4294967288) & 0xFFFFFFFF); $t67 = $l3; if ($t66 + 4 > $__hbN) __oob($t66);
$__hbM[$t66] = chr($t67 & 255); $__hbM[$t66 + 1] = chr(($t67 >> 8) & 255); $__hbM[$t66 + 2] = chr(($t67 >> 16) & 255); $__hbM[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = (($l0 + 4294967284) & 0xFFFFFFFF); $t69 = $l2; if ($t68 + 4 > $__hbN) __oob($t68);
$__hbM[$t68] = chr($t69 & 255); $__hbM[$t68 + 1] = chr(($t69 >> 8) & 255); $__hbM[$t68 + 2] = chr(($t69 >> 16) & 255); $__hbM[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = (($l0 + 4294967280) & 0xFFFFFFFF); $t71 = $l1; if ($t70 + 4 > $__hbN) __oob($t70);
$__hbM[$t70] = chr($t71 & 255); $__hbM[$t70 + 1] = chr(($t71 >> 8) & 255); $__hbM[$t70 + 2] = chr(($t71 >> 16) & 255); $__hbM[$t70 + 3] = chr(($t71 >> 24) & 255);
} while (false);
$__hbG0 = ($l5 + 80) & 0xFFFFFFFF;
return;
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
}

function f702() {
f2866();
throw new \RuntimeException('wasm trap: unreachable');
}

function f703($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l3 + 12; $t2 = unpack('V', $__hbM, $t0)[1]; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = f452(($l3 + 12) & 0xFFFFFFFF, $l1, $l2);
$l4 = $t3;
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
return $l4;
}

function f704($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l0; if ($t0 + 8 > $__hbN) __oob($t0);
$t1 = $l2 + 8; $t2 = unpack('P', $__hbM, $t0)[1]; if ($t1 + 8 > $__hbN) __oob($t1);
__st64($__hbM, $t1, $t2);
$t3 = f692(($l2 + 8) & 0xFFFFFFFF, $l1);
$l0 = $t3;
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
}

function f705($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l3 + 12; $t2 = unpack('V', $__hbM, $t0)[1]; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = f459(($l3 + 12) & 0xFFFFFFFF, $l1, $l2);
$l4 = $t3;
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
return $l4;
}

function f706($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l0; if ($t0 + 8 > $__hbN) __oob($t0);
$t1 = $l2 + 8; $t2 = unpack('P', $__hbM, $t0)[1]; if ($t1 + 8 > $__hbN) __oob($t1);
__st64($__hbM, $t1, $t2);
$t3 = f433(($l2 + 8) & 0xFFFFFFFF, $l1);
$l0 = $t3;
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
}

function f707($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l3 + 12; $t2 = unpack('V', $__hbM, $t0)[1]; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = f466(($l3 + 12) & 0xFFFFFFFF, $l1, $l2);
$l4 = $t3;
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
return $l4;
}

function f708($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l0; if ($t0 + 8 > $__hbN) __oob($t0);
$t1 = $l2 + 8; $t2 = unpack('P', $__hbM, $t0)[1]; if ($t1 + 8 > $__hbN) __oob($t1);
__st64($__hbM, $t1, $t2);
$t3 = f463(($l2 + 8) & 0xFFFFFFFF, $l1);
$l0 = $t3;
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
}

function f709($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
$l4 = 0;
$l5 = 0;
do {
do {
do {
$t0 = $l3 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = $l4 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l5 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l2 > $l5);
if ($t2) { break 1; }
$l5 = ($l5 - $l2) & 0xFFFFFFFF;
$t3 = $l4; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l5 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l4 + 16; $t6 = $l5; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l3, 1, $l2);
$l5 = $t7;
$t8 = ($l5 === 0);
if ($t8) { break 2; }
} while (false);
do {
$t9 = ($l2 === 0);
if ($t9) { break 1; }
__copy($__hbM, $l5, $l1, $l2);
} while (false);
$t10 = $l0 + 12; $t11 = $l3; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$l2 = ($l5 + $l2) & 0xFFFFFFFF;
$t12 = $l0 + 8; $t13 = $l2; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0 + 4; $t15 = $l2; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l0; $t17 = $l5; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f710($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = 1;
do {
do {
$l1 = ($l2 + $l1) & 0xFFFFFFFF;
$t0 = ($l1 < $l2);
if ($t0) { break 1; }
$l3 = 1;
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
$l2 = ($l4 << (1 & 31)) & 0xFFFFFFFF;
$l2 = (($l2 > $l1)) ? $l2 : $l1;
$t2 = ($l2 > 22369621);
if ($t2) { break 1; }
$l3 = __mul32($l2, 96);
do {
do {
$t3 = ($l4 === 0);
if ($t3) { break 1; }
$t4 = $l0 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l0; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = f2664(unpack('V', $__hbM, $t4)[1], unpack('V', $__hbM, $t5)[1], 4, __mul32($l4, 96), 4, $l3);
$l1 = $t6;
break 2;
} while (false);
do {
$t7 = $l0 + 12; if ($t7 + 4 > $__hbN) __oob($t7);
$l5 = unpack('V', $__hbM, $t7)[1];
$t8 = $l5 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
$l4 = unpack('V', $__hbM, $t8)[1];
$t9 = $l4 + 16; if ($t9 + 4 > $__hbN) __oob($t9);
$l1 = unpack('V', $__hbM, $t9)[1];
$t10 = ($l3 > $l1);
if ($t10) { break 1; }
$l1 = (($l1 - $l3) & 0xFFFFFFFF) & 4294967292;
$t11 = $l4; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l1 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
$t13 = $l4 + 16; $t14 = $l1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
break 2;
} while (false);
$t15 = f2853($l5, 4, $l3);
$l1 = $t15;
$t16 = ($l1 === 0);
if ($t16) { break 3; }
} while (false);
$t17 = $l0 + 8; $t18 = $l2; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = $l1; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$l3 = 2;
} while (false);
$s0 = $l3;
return $s0;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f711($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
do {
$t0 = $l0 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l2 !== (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
$t3 = f712($l0, $l2, 1);
$t4 = (($t3 & 255) !== 2);
if ($t4) { break 2; }
$t5 = $l0 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$l2 = unpack('V', $__hbM, $t5)[1];
} while (false);
$t6 = $l0 + 4; $t7 = ($l2 + 1) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0; if ($t8 + 4 > $__hbN) __oob($t8);
$l0 = ((unpack('V', $__hbM, $t8)[1]) + (__mul32($l2, 12))) & 0xFFFFFFFF;
$t9 = $l1; if ($t9 + 8 > $__hbN) __oob($t9);
$t10 = $l0; $t11 = unpack('P', $__hbM, $t9)[1]; if ($t10 + 8 > $__hbN) __oob($t10);
__st64($__hbM, $t10, $t11);
$t12 = $l1 + 8; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = $l0 + 8; $t14 = unpack('V', $__hbM, $t12)[1]; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
return;
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
}

function f712($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = 1;
do {
do {
$l1 = ($l2 + $l1) & 0xFFFFFFFF;
$t0 = ($l1 < $l2);
if ($t0) { break 1; }
$l3 = 1;
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
$l2 = ($l4 << (1 & 31)) & 0xFFFFFFFF;
$l2 = (($l2 > $l1)) ? $l2 : $l1;
$t2 = ($l2 > 178956970);
if ($t2) { break 1; }
$l3 = __mul32($l2, 12);
do {
do {
$t3 = ($l4 === 0);
if ($t3) { break 1; }
$t4 = $l0 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l0; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = f2664(unpack('V', $__hbM, $t4)[1], unpack('V', $__hbM, $t5)[1], 4, __mul32($l4, 12), 4, $l3);
$l1 = $t6;
break 2;
} while (false);
do {
$t7 = $l0 + 12; if ($t7 + 4 > $__hbN) __oob($t7);
$l5 = unpack('V', $__hbM, $t7)[1];
$t8 = $l5 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
$l4 = unpack('V', $__hbM, $t8)[1];
$t9 = $l4 + 16; if ($t9 + 4 > $__hbN) __oob($t9);
$l1 = unpack('V', $__hbM, $t9)[1];
$t10 = ($l3 > $l1);
if ($t10) { break 1; }
$l1 = (($l1 - $l3) & 0xFFFFFFFF) & 4294967292;
$t11 = $l4; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l1 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
$t13 = $l4 + 16; $t14 = $l1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
break 2;
} while (false);
$t15 = f2853($l5, 4, $l3);
$l1 = $t15;
$t16 = ($l1 === 0);
if ($t16) { break 3; }
} while (false);
$t17 = $l0 + 8; $t18 = $l2; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = $l1; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$l3 = 2;
} while (false);
$s0 = $l3;
return $s0;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f713($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 >= $l3);
if ($t1) { break 1; }
$t2 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$l4 = ((unpack('V', $__hbM, $t2)[1]) + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t3 = $l4; if ($t3 + 1 > $__hbN) __oob($t3);
$l5 = ord($__hbM[$t3]);
$t4 = $l4 + 4; if ($t4 + 4 > $__hbN) __oob($t4);
$l6 = unpack('V', $__hbM, $t4)[1];
do {
$l2 = ((($l3 + ($l2 ^ 4294967295)) & 0xFFFFFFFF) << (3 & 31)) & 0xFFFFFFFF;
$t5 = ($l2 === 0);
if ($t5) { break 1; }
__copy($__hbM, $l4, ($l4 + 8) & 0xFFFFFFFF, $l2);
} while (false);
$t6 = $l1 + 4; $t7 = ($l3 + 4294967295) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0 + 4; $t9 = $l6; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0; $t11 = $l5; if ($t10 + 1 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255);
return;
} while (false);
f2953(1068612, 29, 1068644);
throw new \RuntimeException('wasm trap: unreachable');
}

function f714($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = 1;
do {
do {
$l1 = ($l2 + $l1) & 0xFFFFFFFF;
$t0 = ($l1 < $l2);
if ($t0) { break 1; }
$l3 = 1;
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
$l2 = ($l4 << (1 & 31)) & 0xFFFFFFFF;
$l2 = (($l2 > $l1)) ? $l2 : $l1;
$t2 = ($l2 > 24403223);
if ($t2) { break 1; }
$l3 = __mul32($l2, 88);
do {
do {
$t3 = ($l4 === 0);
if ($t3) { break 1; }
$t4 = $l0 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l0; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = f2664(unpack('V', $__hbM, $t4)[1], unpack('V', $__hbM, $t5)[1], 4, __mul32($l4, 88), 4, $l3);
$l1 = $t6;
break 2;
} while (false);
do {
$t7 = $l0 + 12; if ($t7 + 4 > $__hbN) __oob($t7);
$l5 = unpack('V', $__hbM, $t7)[1];
$t8 = $l5 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
$l4 = unpack('V', $__hbM, $t8)[1];
$t9 = $l4 + 16; if ($t9 + 4 > $__hbN) __oob($t9);
$l1 = unpack('V', $__hbM, $t9)[1];
$t10 = ($l3 > $l1);
if ($t10) { break 1; }
$l1 = (($l1 - $l3) & 0xFFFFFFFF) & 4294967292;
$t11 = $l4; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l1 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
$t13 = $l4 + 16; $t14 = $l1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
break 2;
} while (false);
$t15 = f2853($l5, 4, $l3);
$l1 = $t15;
$t16 = ($l1 === 0);
if ($t16) { break 3; }
} while (false);
$t17 = $l0 + 8; $t18 = $l2; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = $l1; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$l3 = 2;
} while (false);
$s0 = $l3;
return $s0;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f715($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = 1;
do {
do {
$l1 = ($l2 + $l1) & 0xFFFFFFFF;
$t0 = ($l1 < $l2);
if ($t0) { break 1; }
$l3 = 1;
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
$l2 = ($l4 << (1 & 31)) & 0xFFFFFFFF;
$l2 = (($l2 > $l1)) ? $l2 : $l1;
$t2 = ($l2 > 26843545);
if ($t2) { break 1; }
$l3 = __mul32($l2, 80);
do {
do {
$t3 = ($l4 === 0);
if ($t3) { break 1; }
$t4 = $l0 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l0; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = f2664(unpack('V', $__hbM, $t4)[1], unpack('V', $__hbM, $t5)[1], 4, __mul32($l4, 80), 4, $l3);
$l1 = $t6;
break 2;
} while (false);
do {
$t7 = $l0 + 12; if ($t7 + 4 > $__hbN) __oob($t7);
$l5 = unpack('V', $__hbM, $t7)[1];
$t8 = $l5 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
$l4 = unpack('V', $__hbM, $t8)[1];
$t9 = $l4 + 16; if ($t9 + 4 > $__hbN) __oob($t9);
$l1 = unpack('V', $__hbM, $t9)[1];
$t10 = ($l3 > $l1);
if ($t10) { break 1; }
$l1 = (($l1 - $l3) & 0xFFFFFFFF) & 4294967292;
$t11 = $l4; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l1 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
$t13 = $l4 + 16; $t14 = $l1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
break 2;
} while (false);
$t15 = f2853($l5, 4, $l3);
$l1 = $t15;
$t16 = ($l1 === 0);
if ($t16) { break 3; }
} while (false);
$t17 = $l0 + 8; $t18 = $l2; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = $l1; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$l3 = 2;
} while (false);
$s0 = $l3;
return $s0;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f716($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
do {
$t0 = $l0 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l2 !== (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
$t3 = f341($l0, $l2, 1);
$t4 = (($t3 & 255) !== 2);
if ($t4) { break 2; }
$t5 = $l0 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$l2 = unpack('V', $__hbM, $t5)[1];
} while (false);
$t6 = $l0 + 4; $t7 = ($l2 + 1) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0; if ($t8 + 4 > $__hbN) __oob($t8);
$l0 = ((unpack('V', $__hbM, $t8)[1]) + (($l2 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t9 = $l1; if ($t9 + 8 > $__hbN) __oob($t9);
$t10 = $l0; $t11 = unpack('P', $__hbM, $t9)[1]; if ($t10 + 8 > $__hbN) __oob($t10);
__st64($__hbM, $t10, $t11);
$t12 = $l1 + 8; if ($t12 + 8 > $__hbN) __oob($t12);
$t13 = $l0 + 8; $t14 = unpack('P', $__hbM, $t12)[1]; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
$t15 = $l1 + 16; if ($t15 + 8 > $__hbN) __oob($t15);
$t16 = $l0 + 16; $t17 = unpack('P', $__hbM, $t15)[1]; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$t18 = $l1 + 24; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l0 + 24; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
return;
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
}

function f717($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
do {
$t0 = $l0 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l2 !== (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
$t3 = f289($l0, $l2, 1);
$t4 = (($t3 & 255) !== 2);
if ($t4) { break 2; }
$t5 = $l0 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$l2 = unpack('V', $__hbM, $t5)[1];
} while (false);
$t6 = $l0; if ($t6 + 4 > $__hbN) __oob($t6);
__copy($__hbM, ((unpack('V', $__hbM, $t6)[1]) + (__mul32($l2, 36))) & 0xFFFFFFFF, $l1, 36);
$t7 = $l0 + 4; $t8 = ($l2 + 1) & 0xFFFFFFFF; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
return;
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
}

