<?php
namespace AstroValidation;
function f394($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l4 + 12; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
f395($l4, $l3, ($l4 + 12) & 0xFFFFFFFF);
$t2 = $l4; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l4 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$l3 = unpack('V', $__hbM, $t3)[1];
$t4 = f2826($l1, $l2, unpack('V', $__hbM, $t2)[1], $l3);
$l5 = $t4;
$t5 = $l0 + 4; $t6 = ($l2 - $l3) & 0xFFFFFFFF; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0; $t8 = ($l5) ? $l1 : 0; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$__hbG0 = ($l4 + 16) & 0xFFFFFFFF;
}

function f395($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
do {
do {
$t0 = ($l1 >= 128);
if ($t0) { break 1; }
$l3 = 1;
break 2;
} while (false);
do {
$t1 = ($l1 >= 2048);
if ($t1) { break 1; }
$l3 = 2;
break 2;
} while (false);
$l3 = (($l1 < 65536)) ? 3 : 4;
} while (false);
f217($l1, $l2);
$t2 = $l0 + 4; $t3 = $l3; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0; $t5 = $l2; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
}

function f396($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l5 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l5;
f2982(($l5 + 16) & 0xFFFFFFFF, $l1, $l2, $l3, $l4);
f238(($l5 + 4) & 0xFFFFFFFF, ($l5 + 16) & 0xFFFFFFFF);
$t0 = $l5 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = $l5 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l0 + 4; $t3 = unpack('V', $__hbM, $t1)[1]; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0; $t5 = $l4; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$__hbG0 = ($l5 + 80) & 0xFFFFFFFF;
}

function f397($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l3;
f398(($l3 + 20) & 0xFFFFFFFF, 62, $l1, $l2);
f241(($l3 + 8) & 0xFFFFFFFF, ($l3 + 20) & 0xFFFFFFFF);
$t0 = $l3 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l3 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l0 + 4; $t3 = unpack('V', $__hbM, $t1)[1]; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0; $t5 = $l2; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$__hbG0 = ($l3 + 48) & 0xFFFFFFFF;
}

function f398($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l4 + 12; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
f395($l4, $l1, ($l4 + 12) & 0xFFFFFFFF);
$t2 = $l4 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$l5 = unpack('V', $__hbM, $t2)[1];
$t3 = $l0 + 16; $t4 = $l3; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 12; $t6 = 0; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0 + 8; $t8 = $l3; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0 + 4; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0 + 24; $t12 = $l5; if ($t11 + 1 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255);
$t13 = $l0; $t14 = $l1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4 + 12; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = $l0 + 20; $t17 = unpack('V', $__hbM, $t15)[1]; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$__hbG0 = ($l4 + 16) & 0xFFFFFFFF;
}

function f399($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l4;
do {
do {
$t0 = ($l3 < $l1);
if ($t0) { break 1; }
$l5 = 0;
$t1 = ($l3 !== $l1);
if ($t1) { break 2; }
$t2 = f3023($l2, $l0, $l3);
$l5 = (int)(($t2 === 0));
break 2;
} while (false);
f2982(($l4 + 16) & 0xFFFFFFFF, $l0, $l1, $l2, $l3);
f238(($l4 + 4) & 0xFFFFFFFF, ($l4 + 16) & 0xFFFFFFFF);
$t3 = $l4 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$l5 = unpack('V', $__hbM, $t3)[1];
} while (false);
$__hbG0 = ($l4 + 80) & 0xFFFFFFFF;
return $l5;
}

function f400($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
f401(($l3 + 8) & 0xFFFFFFFF, $l2, $l0, $l1);
$t0 = $l3 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
return (int)(($l1 === 1));
}

function f401($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l4;
do {
do {
do {
$t0 = ($l3 > 7);
if ($t0) { break 1; }
$l5 = 0;
$l6 = $l1 & 255;
$l1 = 0;
while (true) {
do {
$t1 = ($l3 !== $l1);
if ($t1) { break 1; }
break 5;
} while (false);
$t2 = (($l2 + $l1) & 0xFFFFFFFF); if ($t2 + 1 > $__hbN) __oob($t2);
$t3 = ((ord($__hbM[$t2])) === $l6);
if ($t3) { break 3; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2994(($l4 + 8) & 0xFFFFFFFF, $l1, $l2, $l3);
$l5 = 0;
$t4 = $l4 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
$l1 = unpack('V', $__hbM, $t4)[1];
$t5 = $l4 + 8; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = ((unpack('V', $__hbM, $t5)[1]) !== 1);
if ($t6) { break 2; }
} while (false);
$l5 = 1;
} while (false);
$t7 = $l0 + 4; $t8 = $l1; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0; $t10 = $l5; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$__hbG0 = ($l4 + 16) & 0xFFFFFFFF;
}

function f402($l0) {
do {
$t0 = ($l0 !== 4294967295);
if ($t0) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t1 = f403($l0);
return $t1;
}

function f403($l0) {
do {
$t0 = ($l0 < 128);
if ($t0) { break 1; }
$t1 = f1245($l0);
$s0 = $t1;
return $s0;
} while (false);
$t2 = f1282($l0);
return $t2;
}

function f404($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__hbM, $__hbN;
$l7 = 0;
$l8 = 0;
do {
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l7 = unpack('V', $__hbM, $t0)[1];
$t1 = $l7 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l8 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l8 < 28);
if ($t2) { break 1; }
$l8 = (($l8 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t3 = $l7; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l8 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l7 + 16; $t6 = $l8; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l0, 4, 28);
$l8 = $t7;
$t8 = $l8;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l8 + 24; $t10 = 4294967295; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l8 + 20; $t12 = $l6; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l8 + 16; $t14 = $l5; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l8 + 12; $t16 = $l4; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l8 + 8; $t18 = $l3; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l8 + 4; $t20 = $l2; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l8; $t22 = $l1; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
return $l8;
}

function f405($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbM, $__hbN;
$l6 = 0;
$l7 = 0;
do {
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l6 = unpack('V', $__hbM, $t0)[1];
$t1 = $l6 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l7 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l7 < 36);
if ($t2) { break 1; }
$l7 = (($l7 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t3 = $l6; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l7 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l6 + 16; $t6 = $l7; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l0, 4, 36);
$l7 = $t7;
$t8 = $l7;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l7 + 8; $t10 = $l3; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l7 + 4; $t12 = $l2; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l7; $t14 = $l1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l7 + 32; $t16 = 4294967295; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l7 + 28; $t18 = $l5; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l4; if ($t19 + 8 > $__hbN) __oob($t19);
$t20 = $l7 + 12; $t21 = unpack('P', $__hbM, $t19)[1]; if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
$t22 = $l4 + 8; if ($t22 + 8 > $__hbN) __oob($t22);
$t23 = $l7 + 20; $t24 = unpack('P', $__hbM, $t22)[1]; if ($t23 + 8 > $__hbN) __oob($t23);
__st64($__hbM, $t23, $t24);
return $l7;
}

function f406($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
$l5 = 0;
$l6 = 0;
do {
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
$t1 = $l5 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l6 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l6 < 16);
if ($t2) { break 1; }
$l6 = (($l6 + 4294967280) & 0xFFFFFFFF) & 4294967292;
$t3 = $l5; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l6 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l5 + 16; $t6 = $l6; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l0, 4, 16);
$l6 = $t7;
$t8 = $l6;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l6 + 12; $t10 = $l4; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l6 + 8; $t12 = $l3; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l6 + 4; $t14 = $l2; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l6; $t16 = $l1; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
return $l6;
}

function f407($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__hbM, $__hbN;
$l7 = 0;
$l8 = 0;
do {
do {
do {
$t0 = $l6 + 8; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ((ord($__hbM[$t0])) !== 255);
if ($t1) { break 1; }
$l7 = 0;
break 2;
} while (false);
do {
do {
$t2 = $l1 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l8 = unpack('V', $__hbM, $t2)[1];
$t3 = $l8 + 16; if ($t3 + 4 > $__hbN) __oob($t3);
$l7 = unpack('V', $__hbM, $t3)[1];
$t4 = ($l7 < 20);
if ($t4) { break 1; }
$l7 = (($l7 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t5 = $l8; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = ($l7 < (unpack('V', $__hbM, $t5)[1]));
if ($t6) { break 1; }
$t7 = $l8 + 16; $t8 = $l7; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
break 2;
} while (false);
$t9 = f2853($l1, 4, 20);
$l7 = $t9;
$t10 = ($l7 === 0);
if ($t10) { break 3; }
} while (false);
$t11 = $l6 + 16; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = $l7 + 16; $t13 = unpack('V', $__hbM, $t11)[1]; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l6 + 8; if ($t14 + 8 > $__hbN) __oob($t14);
$t15 = $l7 + 8; $t16 = unpack('P', $__hbM, $t14)[1]; if ($t15 + 8 > $__hbN) __oob($t15);
__st64($__hbM, $t15, $t16);
$t17 = $l6; if ($t17 + 8 > $__hbN) __oob($t17);
$t18 = $l7; $t19 = unpack('P', $__hbM, $t17)[1]; if ($t18 + 8 > $__hbN) __oob($t18);
__st64($__hbM, $t18, $t19);
} while (false);
do {
do {
$t20 = $l1 + 8; if ($t20 + 4 > $__hbN) __oob($t20);
$l8 = unpack('V', $__hbM, $t20)[1];
$t21 = $l8 + 16; if ($t21 + 4 > $__hbN) __oob($t21);
$l6 = unpack('V', $__hbM, $t21)[1];
$t22 = ($l6 < 36);
if ($t22) { break 1; }
$l6 = (($l6 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t23 = $l8; if ($t23 + 4 > $__hbN) __oob($t23);
$t24 = ($l6 < (unpack('V', $__hbM, $t23)[1]));
if ($t24) { break 1; }
$t25 = $l8 + 16; $t26 = $l6; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
break 2;
} while (false);
$t27 = f2853($l1, 4, 36);
$l6 = $t27;
$t28 = ($l6 === 0);
if ($t28) { break 2; }
} while (false);
$t29 = $l6 + 4; $t30 = $l3; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l6; $t32 = $l2; if ($t31 + 4 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255); $__hbM[$t31 + 1] = chr(($t32 >> 8) & 255); $__hbM[$t31 + 2] = chr(($t32 >> 16) & 255); $__hbM[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l6 + 32; $t34 = $l5; if ($t33 + 1 > $__hbN) __oob($t33);
$__hbM[$t33] = chr($t34 & 255);
$t35 = $l6 + 28; $t36 = 4294967295; if ($t35 + 4 > $__hbN) __oob($t35);
$__hbM[$t35] = chr($t36 & 255); $__hbM[$t35 + 1] = chr(($t36 >> 8) & 255); $__hbM[$t35 + 2] = chr(($t36 >> 16) & 255); $__hbM[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l6 + 24; $t38 = $l7; if ($t37 + 4 > $__hbN) __oob($t37);
$__hbM[$t37] = chr($t38 & 255); $__hbM[$t37 + 1] = chr(($t38 >> 8) & 255); $__hbM[$t37 + 2] = chr(($t38 >> 16) & 255); $__hbM[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l4; if ($t39 + 8 > $__hbN) __oob($t39);
$t40 = $l6 + 8; $t41 = unpack('P', $__hbM, $t39)[1]; if ($t40 + 8 > $__hbN) __oob($t40);
__st64($__hbM, $t40, $t41);
$t42 = $l4 + 8; if ($t42 + 8 > $__hbN) __oob($t42);
$t43 = $l6 + 16; $t44 = unpack('P', $__hbM, $t42)[1]; if ($t43 + 8 > $__hbN) __oob($t43);
__st64($__hbM, $t43, $t44);
$t45 = $l0 + 4; $t46 = $l6; if ($t45 + 4 > $__hbN) __oob($t45);
$__hbM[$t45] = chr($t46 & 255); $__hbM[$t45 + 1] = chr(($t46 >> 8) & 255); $__hbM[$t45 + 2] = chr(($t46 >> 16) & 255); $__hbM[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l0; $t48 = 30; if ($t47 + 1 > $__hbN) __oob($t47);
$__hbM[$t47] = chr($t48 & 255);
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

function f408($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__hbM, $__hbN;
$l7 = 0;
$l8 = 0;
do {
do {
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l7 = unpack('V', $__hbM, $t0)[1];
$t1 = $l7 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l8 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l8 < 24);
if ($t2) { break 1; }
$l8 = (($l8 + 4294967272) & 0xFFFFFFFF) & 4294967292;
$t3 = $l7; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l8 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l7 + 16; $t6 = $l8; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l1, 4, 24);
$l8 = $t7;
$t8 = $l8;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l8 + 20; $t10 = 4294967295; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l8 + 16; $t12 = $l6; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l8 + 12; $t14 = $l5; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l8 + 8; $t16 = $l4; if ($t15 + 1 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255);
$t17 = $l8 + 4; $t18 = $l3; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l8; $t20 = $l2; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0 + 4; $t22 = $l8; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l0; $t24 = 32; if ($t23 + 1 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255);
}

function f409($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
global $__hbM, $__hbN;
$l14 = 0;
$l15 = 0;
do {
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l14 = unpack('V', $__hbM, $t0)[1];
$t1 = $l14 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l15 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l15 < 48);
if ($t2) { break 1; }
$l15 = (($l15 + 4294967248) & 0xFFFFFFFF) & 4294967292;
$t3 = $l14; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l15 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l14 + 16; $t6 = $l15; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l0, 4, 48);
$l15 = $t7;
$t8 = $l15;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l15 + 4; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l15; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l15 + 46; $t14 = $l13; if ($t13 + 1 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255);
$t15 = $l15 + 45; $t16 = $l12; if ($t15 + 1 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255);
$t17 = $l15 + 44; $t18 = $l11; if ($t17 + 1 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255);
$t19 = $l15 + 43; $t20 = $l10; if ($t19 + 1 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255);
$t21 = $l15 + 42; $t22 = $l9; if ($t21 + 1 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255);
$t23 = $l15 + 41; $t24 = $l8; if ($t23 + 1 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255);
$t25 = $l15 + 40; $t26 = $l3; if ($t25 + 1 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255);
$t27 = $l15 + 36; $t28 = 4294967295; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l15 + 32; $t30 = $l7; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l15 + 28; $t32 = $l6; if ($t31 + 4 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255); $__hbM[$t31 + 1] = chr(($t32 >> 8) & 255); $__hbM[$t31 + 2] = chr(($t32 >> 16) & 255); $__hbM[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l15 + 24; $t34 = $l5; if ($t33 + 1 > $__hbN) __oob($t33);
$__hbM[$t33] = chr($t34 & 255);
$t35 = $l4; if ($t35 + 8 > $__hbN) __oob($t35);
$t36 = $l15 + 8; $t37 = unpack('P', $__hbM, $t35)[1]; if ($t36 + 8 > $__hbN) __oob($t36);
__st64($__hbM, $t36, $t37);
$t38 = $l4 + 8; if ($t38 + 8 > $__hbN) __oob($t38);
$t39 = $l15 + 16; $t40 = unpack('P', $__hbM, $t38)[1]; if ($t39 + 8 > $__hbN) __oob($t39);
__st64($__hbM, $t39, $t40);
return $l15;
}

function f410($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
$l4 = 0;
$l5 = 0;
do {
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = $l4 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l5 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l5 < 28);
if ($t2) { break 1; }
$l5 = (($l5 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t3 = $l4; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l5 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l4 + 16; $t6 = $l5; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l0, 4, 28);
$l5 = $t7;
$t8 = $l5;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l5 + 4; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l5; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l5 + 20; $t14 = 4294967295; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
$t15 = $l3; if ($t15 + 8 > $__hbN) __oob($t15);
$t16 = $l5 + 8; $t17 = unpack('P', $__hbM, $t15)[1]; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$t18 = $l3 + 8; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = $l5 + 16; $t20 = unpack('V', $__hbM, $t18)[1]; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
return $l5;
}

function f411($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__hbM, $__hbN;
$l7 = 0;
$l8 = 0;
do {
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l7 = unpack('V', $__hbM, $t0)[1];
$t1 = $l7 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l8 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l8 < 40);
if ($t2) { break 1; }
$l8 = (($l8 + 4294967256) & 0xFFFFFFFF) & 4294967292;
$t3 = $l7; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l8 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l7 + 16; $t6 = $l8; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l0, 4, 40);
$l8 = $t7;
$t8 = $l8;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l8 + 16; $t10 = $l5; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l8 + 12; $t12 = $l4; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l8 + 8; $t14 = $l3; if ($t13 + 1 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255);
$t15 = $l8 + 4; $t16 = $l2; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l8; $t18 = $l1; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l8 + 36; $t20 = 4294967295; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l6; if ($t21 + 8 > $__hbN) __oob($t21);
$t22 = $l8 + 20; $t23 = unpack('P', $__hbM, $t21)[1]; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
$t24 = $l6 + 8; if ($t24 + 8 > $__hbN) __oob($t24);
$t25 = $l8 + 28; $t26 = unpack('P', $__hbM, $t24)[1]; if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
return $l8;
}

function f412($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$t0 = f413($l3, $l4);
$l5 = $t0;
do {
do {
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l6 = unpack('V', $__hbM, $t1)[1];
$t2 = $l6 + 16; if ($t2 + 4 > $__hbN) __oob($t2);
$l7 = unpack('V', $__hbM, $t2)[1];
$t3 = ($l7 < 28);
if ($t3) { break 1; }
$l7 = (($l7 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t4 = $l6; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = ($l7 < (unpack('V', $__hbM, $t4)[1]));
if ($t5) { break 1; }
$t6 = $l6 + 16; $t7 = $l7; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
break 2;
} while (false);
$t8 = f2853($l0, 4, 28);
$l7 = $t8;
$t9 = $l7;
if ($t9) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t10 = $l7 + 20; $t11 = 4294967295; if ($t10 + 8 > $__hbN) __oob($t10);
__st64($__hbM, $t10, $t11);
$t12 = $l7 + 16; $t13 = $l5; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l7 + 12; $t15 = $l4; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l7 + 8; $t17 = $l3; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l7 + 4; $t19 = $l2; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l7; $t21 = $l1; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
return $l7;
}

function f413($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
$t0 = $l1;
if ($t0) { break 1; }
$s0 = 0;
return $s0;
} while (false);
do {
do {
$t1 = ($l1 < 4);
if ($t1) { break 1; }
$t2 = ($l1 < 9);
if ($t2) { break 2; }
$t3 = f1406($l0, $l1, 0);
$l2 = $t3;
do {
$t4 = ($l1 < 17);
if ($t4) { break 1; }
$t5 = f1406($l0, $l1, __divu($l1, 3));
$l3 = $t5;
$t6 = f1406($l0, $l1, __divu((($l1 << (1 & 31)) & 0xFFFFFFFF), 3));
$t7 = f1406($l0, $l1, ($l1 + 4294967292) & 0xFFFFFFFF);
$l4 = __mul64(((($t6 ^ $t7) ^ 2246822507)), ((($l2 ^ $l3) ^ 2654435769)));
$s0 = (((__shru64($l4, 32)) ^ $l4) & 0xFFFFFFFF);
return $s0;
} while (false);
$t8 = f1406($l0, $l1, (($l1 >> (1 & 31)) + 4294967294) & 0xFFFFFFFF);
$l3 = $t8;
$t9 = f1406($l0, $l1, ($l1 + 4294967292) & 0xFFFFFFFF);
$l4 = __mul64((($t9 ^ 2246822507)), ((($l2 ^ $l3) ^ 2654435769)));
$s0 = (((__shru64($l4, 32)) ^ $l4) & 0xFFFFFFFF);
return $s0;
} while (false);
$t10 = (($l0 + ($l1 >> (1 & 31))) & 0xFFFFFFFF); if ($t10 + 1 > $__hbN) __oob($t10);
$t11 = $l0; if ($t11 + 1 > $__hbN) __oob($t11);
$t12 = (((($l0 + $l1) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF); if ($t12 + 1 > $__hbN) __oob($t12);
$l1 = ((((ord($__hbM[$t10])) << (8 & 31)) & 0xFFFFFFFF) | (((ord($__hbM[$t11])) << (16 & 31)) & 0xFFFFFFFF)) | (ord($__hbM[$t12]));
$l4 = __mul64((($l1 ^ 2246822507)), (($l1 ^ 2654435769)));
$s0 = (((__shru64($l4, 32)) ^ $l4) & 0xFFFFFFFF);
return $s0;
} while (false);
$t13 = f1406($l0, $l1, 0);
$l2 = $t13;
$t14 = f1406($l0, $l1, ($l1 + 4294967292) & 0xFFFFFFFF);
$l4 = __mul64((($t14 ^ 2246822507)), (($l2 ^ 2654435769)));
return (((__shru64($l4, 32)) ^ $l4) & 0xFFFFFFFF);
}

function f414($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__hbM, $__hbN;
$l8 = 0;
$l9 = 0;
do {
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l8 = unpack('V', $__hbM, $t0)[1];
$t1 = $l8 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l9 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l9 < 76);
if ($t2) { break 1; }
$l9 = (($l9 + 4294967220) & 0xFFFFFFFF) & 4294967292;
$t3 = $l8; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l9 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l8 + 16; $t6 = $l9; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l0, 4, 76);
$l9 = $t7;
$t8 = $l9;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l9 + 12; $t10 = $l4; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l9 + 8; $t12 = $l3; if ($t11 + 1 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255);
$t13 = $l9 + 4; $t14 = $l2; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l9; $t16 = $l1; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l9 + 72; $t18 = $l7; if ($t17 + 1 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255);
$t19 = $l9 + 64; $t20 = -4294967296; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$t21 = $l5; if ($t21 + 8 > $__hbN) __oob($t21);
$t22 = $l9 + 16; $t23 = unpack('P', $__hbM, $t21)[1]; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
$t24 = $l5 + 8; if ($t24 + 8 > $__hbN) __oob($t24);
$t25 = $l9 + 24; $t26 = unpack('P', $__hbM, $t24)[1]; if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
$t27 = $l6; if ($t27 + 8 > $__hbN) __oob($t27);
$t28 = $l9 + 32; $t29 = unpack('P', $__hbM, $t27)[1]; if ($t28 + 8 > $__hbN) __oob($t28);
__st64($__hbM, $t28, $t29);
$t30 = $l6 + 8; if ($t30 + 8 > $__hbN) __oob($t30);
$t31 = $l9 + 40; $t32 = unpack('P', $__hbM, $t30)[1]; if ($t31 + 8 > $__hbN) __oob($t31);
__st64($__hbM, $t31, $t32);
$t33 = $l6 + 16; if ($t33 + 8 > $__hbN) __oob($t33);
$t34 = $l9 + 48; $t35 = unpack('P', $__hbM, $t33)[1]; if ($t34 + 8 > $__hbN) __oob($t34);
__st64($__hbM, $t34, $t35);
$t36 = $l6 + 24; if ($t36 + 8 > $__hbN) __oob($t36);
$t37 = $l9 + 56; $t38 = unpack('P', $__hbM, $t36)[1]; if ($t37 + 8 > $__hbN) __oob($t37);
__st64($__hbM, $t37, $t38);
return $l9;
}

function f415($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l1 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = f334($l1, $l2);
$l5 = $t1;
f416(($l3 + 24) & 0xFFFFFFFF, $l1);
$t2 = $l3 + 28; if ($t2 + 4 > $__hbN) __oob($t2);
$l6 = unpack('V', $__hbM, $t2)[1];
$t3 = $l3 + 24; if ($t3 + 1 > $__hbN) __oob($t3);
$l7 = ord($__hbM[$t3]);
do {
do {
$t4 = $l5;
if ($t4) { break 1; }
$t5 = $l1 + 296; if ($t5 + 1 > $__hbN) __oob($t5);
$t6 = (($l2 & 255) !== ((ord($__hbM[$t5])) & 255));
if ($t6) { break 2; }
} while (false);
$t7 = $l1 + 544; if ($t7 + 4 > $__hbN) __oob($t7);
f417(($l3 + 32) & 0xFFFFFFFF, unpack('V', $__hbM, $t7)[1], $l7, $l6);
while (true) {
do {
$t8 = f334($l1, $l2);
$t9 = $t8;
if ($t9) { break 1; }
$t10 = $l1 + 548; if ($t10 + 4 > $__hbN) __oob($t10);
$l6 = unpack('V', $__hbM, $t10)[1];
do {
do {
$l2 = $l2 & 255;
$t11 = ($l2 === 92);
if ($t11) { break 1; }
$t12 = ($l2 === 119);
if ($t12) { break 2; }
f2953(1067337, 40, 1067380);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t13 = $l1 + 544; if ($t13 + 4 > $__hbN) __oob($t13);
f418(($l3 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t13)[1], $l4, $l6, ($l3 + 32) & 0xFFFFFFFF);
$l7 = 21;
$t14 = $l3 + 12; if ($t14 + 4 > $__hbN) __oob($t14);
$l6 = unpack('V', $__hbM, $t14)[1];
break 4;
} while (false);
$t15 = $l1 + 544; if ($t15 + 4 > $__hbN) __oob($t15);
f419(($l3 + 16) & 0xFFFFFFFF, unpack('V', $__hbM, $t15)[1], $l4, $l6, ($l3 + 32) & 0xFFFFFFFF);
$l7 = 33;
$t16 = $l3 + 20; if ($t16 + 4 > $__hbN) __oob($t16);
$l6 = unpack('V', $__hbM, $t16)[1];
break 3;
} while (false);
f416($l3, $l1);
$t17 = $l3; if ($t17 + 1 > $__hbN) __oob($t17);
$t18 = $l3 + 4; if ($t18 + 4 > $__hbN) __oob($t18);
f286(($l3 + 32) & 0xFFFFFFFF, ord($__hbM[$t17]), unpack('V', $__hbM, $t18)[1]);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t19 = $l0; $t20 = $l7; if ($t19 + 1 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255);
$t21 = $l0 + 4; $t22 = $l6; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$__hbG0 = ($l3 + 48) & 0xFFFFFFFF;
}

function f416($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$l3 = ord($__hbM[$t0]);
$t1 = ($l3 + 4294967239) & 0xFFFFFFFF;
if ($t1 === 0) { break 3; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 2; } elseif ($t1 === 3) { break 4; } else { break 1; }
} while (false);
$t2 = ($l3 === 65);
if ($t2) { break 4; }
$t3 = ($l3 === 74);
if ($t3) { break 5; }
} while (false);
$t4 = $l1 + 553; if ($t4 + 1 > $__hbN) __oob($t4);
$l4 = ord($__hbM[$t4]);
$t5 = $l1 + 553; $t6 = $l4 & 223; if ($t5 + 1 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255);
f1204(($l2 + 8) & 0xFFFFFFFF, $l1);
$t7 = $l2 + 12; if ($t7 + 4 > $__hbN) __oob($t7);
$l3 = unpack('V', $__hbM, $t7)[1];
$t8 = $l2 + 8; if ($t8 + 1 > $__hbN) __oob($t8);
$l5 = ord($__hbM[$t8]);
$t9 = $l1 + 553; $t10 = $l4; if ($t9 + 1 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255);
break 5;
} while (false);
f1160(($l2 + 16) & 0xFFFFFFFF, $l1);
$l5 = 20;
$t11 = $l2 + 20; if ($t11 + 4 > $__hbN) __oob($t11);
$l3 = unpack('V', $__hbM, $t11)[1];
break 4;
} while (false);
f1178(($l2 + 24) & 0xFFFFFFFF, $l1, 0);
$l5 = 29;
$t12 = $l2 + 28; if ($t12 + 4 > $__hbN) __oob($t12);
$l3 = unpack('V', $__hbM, $t12)[1];
break 3;
} while (false);
f1178(($l2 + 32) & 0xFFFFFFFF, $l1, 2);
$l5 = 29;
$t13 = $l2 + 36; if ($t13 + 4 > $__hbN) __oob($t13);
$l3 = unpack('V', $__hbM, $t13)[1];
break 2;
} while (false);
f1178(($l2 + 40) & 0xFFFFFFFF, $l1, 1);
$l5 = 29;
$t14 = $l2 + 44; if ($t14 + 4 > $__hbN) __oob($t14);
$l3 = unpack('V', $__hbM, $t14)[1];
} while (false);
$t15 = $l0; $t16 = $l5; if ($t15 + 1 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255);
$t17 = $l0 + 4; $t18 = $l3; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$__hbG0 = ($l2 + 48) & 0xFFFFFFFF;
}

function f417($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
$l4 = 0;
$l5 = 0;
do {
do {
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = $l4 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l5 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l5 < 8);
if ($t2) { break 1; }
$l5 = (($l5 + 4294967288) & 0xFFFFFFFF) & 4294967292;
$t3 = $l4; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l5 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l4 + 16; $t6 = $l5; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l1, 4, 8);
$l5 = $t7;
$t8 = $l5;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l5 + 4; $t10 = $l3; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0 + 12; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0 + 4; $t14 = 4294967297; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
$t15 = $l0; $t16 = $l5; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l5; $t18 = $l2 & 255; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
}

function f418($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
$l5 = 0;
$l6 = 0;
do {
do {
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
$t1 = $l5 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l6 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l6 < 28);
if ($t2) { break 1; }
$l6 = (($l6 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t3 = $l5; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l6 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l5 + 16; $t6 = $l6; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l1, 4, 28);
$l6 = $t7;
$t8 = $l6;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l6 + 4; $t10 = $l3; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l6; $t12 = $l2; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l6 + 24; $t14 = 4294967295; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4; if ($t15 + 8 > $__hbN) __oob($t15);
$t16 = $l6 + 8; $t17 = unpack('P', $__hbM, $t15)[1]; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$t18 = $l4 + 8; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l6 + 16; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$t21 = $l0 + 4; $t22 = $l6; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l0; $t24 = 21; if ($t23 + 1 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255);
}

function f419($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
$l5 = 0;
$l6 = 0;
do {
do {
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
$t1 = $l5 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l6 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l6 < 28);
if ($t2) { break 1; }
$l6 = (($l6 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t3 = $l5; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l6 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l5 + 16; $t6 = $l6; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l1, 4, 28);
$l6 = $t7;
$t8 = $l6;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l6 + 4; $t10 = $l3; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l6; $t12 = $l2; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l6 + 24; $t14 = 4294967295; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4; if ($t15 + 8 > $__hbN) __oob($t15);
$t16 = $l6 + 8; $t17 = unpack('P', $__hbM, $t15)[1]; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$t18 = $l4 + 8; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l6 + 16; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$t21 = $l0 + 4; $t22 = $l6; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l0; $t24 = 33; if ($t23 + 1 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255);
}

function f420($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l1 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = f334($l1, $l2);
$l5 = $t1;
f421(($l3 + 24) & 0xFFFFFFFF, $l1);
$t2 = $l3 + 28; if ($t2 + 4 > $__hbN) __oob($t2);
$l6 = unpack('V', $__hbM, $t2)[1];
$t3 = $l3 + 24; if ($t3 + 1 > $__hbN) __oob($t3);
$l7 = ord($__hbM[$t3]);
do {
do {
$t4 = $l5;
if ($t4) { break 1; }
$t5 = $l1 + 296; if ($t5 + 1 > $__hbN) __oob($t5);
$t6 = (($l2 & 255) !== ((ord($__hbM[$t5])) & 255));
if ($t6) { break 2; }
} while (false);
$t7 = $l1 + 544; if ($t7 + 4 > $__hbN) __oob($t7);
f417(($l3 + 32) & 0xFFFFFFFF, unpack('V', $__hbM, $t7)[1], $l7, $l6);
while (true) {
do {
$t8 = f334($l1, $l2);
$t9 = $t8;
if ($t9) { break 1; }
$t10 = $l1 + 548; if ($t10 + 4 > $__hbN) __oob($t10);
$l6 = unpack('V', $__hbM, $t10)[1];
do {
do {
$l2 = $l2 & 255;
$t11 = ($l2 === 92);
if ($t11) { break 1; }
$t12 = ($l2 === 119);
if ($t12) { break 2; }
f2953(1067337, 40, 1067380);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t13 = $l1 + 544; if ($t13 + 4 > $__hbN) __oob($t13);
f418(($l3 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t13)[1], $l4, $l6, ($l3 + 32) & 0xFFFFFFFF);
$l7 = 21;
$t14 = $l3 + 12; if ($t14 + 4 > $__hbN) __oob($t14);
$l6 = unpack('V', $__hbM, $t14)[1];
break 4;
} while (false);
$t15 = $l1 + 544; if ($t15 + 4 > $__hbN) __oob($t15);
f419(($l3 + 16) & 0xFFFFFFFF, unpack('V', $__hbM, $t15)[1], $l4, $l6, ($l3 + 32) & 0xFFFFFFFF);
$l7 = 33;
$t16 = $l3 + 20; if ($t16 + 4 > $__hbN) __oob($t16);
$l6 = unpack('V', $__hbM, $t16)[1];
break 3;
} while (false);
f421($l3, $l1);
$t17 = $l3; if ($t17 + 1 > $__hbN) __oob($t17);
$t18 = $l3 + 4; if ($t18 + 4 > $__hbN) __oob($t18);
f286(($l3 + 32) & 0xFFFFFFFF, ord($__hbM[$t17]), unpack('V', $__hbM, $t18)[1]);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t19 = $l0; $t20 = $l7; if ($t19 + 1 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255);
$t21 = $l0 + 4; $t22 = $l6; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$__hbG0 = ($l3 + 48) & 0xFFFFFFFF;
}

function f421($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f415(($l2 + 8) & 0xFFFFFFFF, $l1, 92);
$t0 = $l2 + 8; if ($t0 + 1 > $__hbN) __oob($t0);
$l1 = ord($__hbM[$t0]);
$t1 = $l2 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l0 + 4; $t3 = unpack('V', $__hbM, $t1)[1]; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0; $t5 = $l1; if ($t4 + 1 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f422($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
$l4 = 0;
do {
do {
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l3 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l4 < 12);
if ($t2) { break 1; }
$l4 = (($l4 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t3 = $l3; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l4 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l3 + 16; $t6 = $l4; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l1, 4, 12);
$l4 = $t7;
$t8 = $l4;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l0 + 12; $t10 = $l1; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0 + 4; $t12 = 4294967297; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
$t13 = $l0; $t14 = $l4; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l2 + 8; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = $l4 + 8; $t17 = unpack('V', $__hbM, $t15)[1]; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l2; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l4; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
}

function f423($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
do {
do {
$t0 = $l0 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l2 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = $l3 + 16; if ($t2 + 4 > $__hbN) __oob($t2);
$l0 = unpack('V', $__hbM, $t2)[1];
$t3 = ($l0 < 24);
if ($t3) { break 1; }
$l0 = (($l0 + 4294967272) & 0xFFFFFFFF) & 4294967292;
$t4 = $l3; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = ($l0 < (unpack('V', $__hbM, $t4)[1]));
if ($t5) { break 1; }
$t6 = $l3 + 16; $t7 = $l0; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
break 2;
} while (false);
$t8 = f2853($l2, 4, 24);
$l0 = $t8;
$t9 = $l0;
if ($t9) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t10 = $l1 + 16; if ($t10 + 8 > $__hbN) __oob($t10);
$t11 = $l0 + 16; $t12 = unpack('P', $__hbM, $t10)[1]; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
$t13 = $l1 + 8; if ($t13 + 8 > $__hbN) __oob($t13);
$t14 = $l0 + 8; $t15 = unpack('P', $__hbM, $t13)[1]; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$t16 = $l1; if ($t16 + 8 > $__hbN) __oob($t16);
$t17 = $l0; $t18 = unpack('P', $__hbM, $t16)[1]; if ($t17 + 8 > $__hbN) __oob($t17);
__st64($__hbM, $t17, $t18);
return $l0;
}

function f424($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
do {
do {
$t0 = $l0 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l2 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = $l3 + 16; if ($t2 + 4 > $__hbN) __oob($t2);
$l0 = unpack('V', $__hbM, $t2)[1];
$t3 = ($l0 < 44);
if ($t3) { break 1; }
$l0 = (($l0 + 4294967252) & 0xFFFFFFFF) & 4294967292;
$t4 = $l3; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = ($l0 < (unpack('V', $__hbM, $t4)[1]));
if ($t5) { break 1; }
$t6 = $l3 + 16; $t7 = $l0; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
break 2;
} while (false);
$t8 = f2853($l2, 4, 44);
$l0 = $t8;
$t9 = $l0;
if ($t9) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__copy($__hbM, $l0, $l1, 44);
return $l0;
}

function f425($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
do {
do {
$t0 = $l0 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l2 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = $l3 + 16; if ($t2 + 4 > $__hbN) __oob($t2);
$l0 = unpack('V', $__hbM, $t2)[1];
$t3 = ($l0 < 20);
if ($t3) { break 1; }
$l0 = (($l0 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t4 = $l3; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = ($l0 < (unpack('V', $__hbM, $t4)[1]));
if ($t5) { break 1; }
$t6 = $l3 + 16; $t7 = $l0; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
break 2;
} while (false);
$t8 = f2853($l2, 4, 20);
$l0 = $t8;
$t9 = $l0;
if ($t9) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t10 = $l1 + 16; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = $l0 + 16; $t12 = unpack('V', $__hbM, $t10)[1]; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l1 + 8; if ($t13 + 8 > $__hbN) __oob($t13);
$t14 = $l0 + 8; $t15 = unpack('P', $__hbM, $t13)[1]; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$t16 = $l1; if ($t16 + 8 > $__hbN) __oob($t16);
$t17 = $l0; $t18 = unpack('P', $__hbM, $t16)[1]; if ($t17 + 8 > $__hbN) __oob($t17);
__st64($__hbM, $t17, $t18);
return $l0;
}

function f426($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
do {
do {
$t0 = $l0 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l2 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = $l3 + 16; if ($t2 + 4 > $__hbN) __oob($t2);
$l0 = unpack('V', $__hbM, $t2)[1];
$t3 = ($l0 < 28);
if ($t3) { break 1; }
$l0 = (($l0 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t4 = $l3; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = ($l0 < (unpack('V', $__hbM, $t4)[1]));
if ($t5) { break 1; }
$t6 = $l3 + 16; $t7 = $l0; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
break 2;
} while (false);
$t8 = f2853($l2, 4, 28);
$l0 = $t8;
$t9 = $l0;
if ($t9) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t10 = $l1 + 24; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = $l0 + 24; $t12 = unpack('V', $__hbM, $t10)[1]; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l1 + 16; if ($t13 + 8 > $__hbN) __oob($t13);
$t14 = $l0 + 16; $t15 = unpack('P', $__hbM, $t13)[1]; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$t16 = $l1 + 8; if ($t16 + 8 > $__hbN) __oob($t16);
$t17 = $l0 + 8; $t18 = unpack('P', $__hbM, $t16)[1]; if ($t17 + 8 > $__hbN) __oob($t17);
__st64($__hbM, $t17, $t18);
$t19 = $l1; if ($t19 + 8 > $__hbN) __oob($t19);
$t20 = $l0; $t21 = unpack('P', $__hbM, $t19)[1]; if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
return $l0;
}

function f427($l0, $l1, $l2) {
$t0 = f2621(($l1 + 16) & 0xFFFFFFFF, $l2);
f428($l0, $l1, $t0, $l2);
}

function f428($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l4 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l4 + 52; $t1 = $l3; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 60; $t3 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$l9 = __mul64(((__shru64($l2, 25)) & 127), 72340172838076673);
$t4 = $l1 + 4; if ($t4 + 4 > $__hbN) __oob($t4);
$l5 = unpack('V', $__hbM, $t4)[1];
$l3 = $l5 & (($l2 & 0xFFFFFFFF));
$t5 = $l4 + 56; $t6 = ($l4 + 52) & 0xFFFFFFFF; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l1; if ($t7 + 4 > $__hbN) __oob($t7);
$l6 = unpack('V', $__hbM, $t7)[1];
$l7 = 0;
while (true) {
$t8 = (($l6 + $l3) & 0xFFFFFFFF); if ($t8 + 8 > $__hbN) __oob($t8);
$l10 = unpack('P', $__hbM, $t8)[1];
$l2 = $l10 ^ $l9;
$l2 = (($l2 ^ -1) & (__add64($l2, -72340172838076673))) & -9187201950435737472;
do {
do {
do {
while (true) {
$t9 = ($l2 === 0);
if ($t9) { break 2; }
do {
$l8 = ((((((__ctz64($l2)) & 0xFFFFFFFF)) >> (3 & 31)) + $l3) & 0xFFFFFFFF) & $l5;
$t10 = f463(($l4 + 56) & 0xFFFFFFFF, $l8);
$t11 = $t10;
if ($t11) { break 1; }
$l2 = (__add64($l2, -1)) & $l2;
continue 2;
} while (false);
break;
}
f464(($l4 + 12) & 0xFFFFFFFF, $l1, ($l6 + (__mul32(((0 - $l8) & 0xFFFFFFFF), 36))) & 0xFFFFFFFF);
__copy($__hbM, $l0, ($l4 + 12) & 0xFFFFFFFF, 36);
break 2;
} while (false);
$t12 = ((($l10 & ($l10 << (1 & 63))) & -9187201950435737472) === 0);
if ($t12) { break 2; }
$t13 = $l0 + 32; $t14 = 255; if ($t13 + 1 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255);
} while (false);
$__hbG0 = ($l4 + 64) & 0xFFFFFFFF;
return;
} while (false);
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$l3 = (($l3 + $l7) & 0xFFFFFFFF) & $l5;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}

function f429($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l3;
f427(($l3 + 12) & 0xFFFFFFFF, $l1, $l2);
do {
do {
$t0 = $l3 + 44; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ((ord($__hbM[$t0])) === 255);
if ($t1) { break 1; }
$t2 = $l3 + 40; if ($t2 + 8 > $__hbN) __oob($t2);
$t3 = $l0 + 24; $t4 = unpack('P', $__hbM, $t2)[1]; if ($t3 + 8 > $__hbN) __oob($t3);
__st64($__hbM, $t3, $t4);
$t5 = $l3 + 32; if ($t5 + 8 > $__hbN) __oob($t5);
$t6 = $l0 + 16; $t7 = unpack('P', $__hbM, $t5)[1]; if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
$t8 = $l3 + 24; if ($t8 + 8 > $__hbN) __oob($t8);
$t9 = $l0 + 8; $t10 = unpack('P', $__hbM, $t8)[1]; if ($t9 + 8 > $__hbN) __oob($t9);
__st64($__hbM, $t9, $t10);
$t11 = $l3 + 16; if ($t11 + 8 > $__hbN) __oob($t11);
$t12 = $l0; $t13 = unpack('P', $__hbM, $t11)[1]; if ($t12 + 8 > $__hbN) __oob($t12);
__st64($__hbM, $t12, $t13);
break 2;
} while (false);
$t14 = $l0 + 28; $t15 = 255; if ($t14 + 1 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255);
} while (false);
$__hbG0 = ($l3 + 48) & 0xFFFFFFFF;
}

function f430($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = f1460();
$t1 = $l1 + 15; $t2 = $t0; if ($t1 + 1 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255);
f431($l0, ($l1 + 15) & 0xFFFFFFFF, 1068372, 2);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
}

