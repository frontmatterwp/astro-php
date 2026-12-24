<?php
namespace AstroValidation;
function f718($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f2604(($l2 + 8) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l2 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
f719($l0, $l4);
$t2 = $l0 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$l5 = unpack('V', $__hbM, $t2)[1];
do {
$l6 = ($l4 << (3 & 31)) & 0xFFFFFFFF;
$t3 = ($l6 === 0);
if ($t3) { break 1; }
$t4 = $l0; if ($t4 + 4 > $__hbN) __oob($t4);
__copy($__hbM, ((unpack('V', $__hbM, $t4)[1]) + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l3, $l6);
} while (false);
$t5 = $l1 + 4; $t6 = 0; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0 + 4; $t8 = ($l5 + $l4) & 0xFFFFFFFF; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f719($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l1 <= (((unpack('V', $__hbM, $t0)[1]) - $l2) & 0xFFFFFFFF));
if ($t2) { break 1; }
f636($l0, $l2, $l1);
} while (false);
}

function f720($l0, $l1, $l2) {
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
$t2 = ($l2 > 76695844);
if ($t2) { break 1; }
$l3 = __mul32($l2, 28);
do {
do {
$t3 = ($l4 === 0);
if ($t3) { break 1; }
$t4 = $l0 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l0; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = f2664(unpack('V', $__hbM, $t4)[1], unpack('V', $__hbM, $t5)[1], 4, __mul32($l4, 28), 4, $l3);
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

function f721($l0, $l1, $l2) {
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
$t2 = ($l2 > 35791394);
if ($t2) { break 1; }
$l3 = __mul32($l2, 60);
do {
do {
$t3 = ($l4 === 0);
if ($t3) { break 1; }
$t4 = $l0 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l0; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = f2664(unpack('V', $__hbM, $t4)[1], unpack('V', $__hbM, $t5)[1], 4, __mul32($l4, 60), 4, $l3);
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

function f722($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
$l4 = 0;
do {
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 >= $l3);
if ($t1) { break 1; }
$t2 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$l4 = ((unpack('V', $__hbM, $t2)[1]) + (__mul32($l2, 24))) & 0xFFFFFFFF;
$t3 = $l4; if ($t3 + 8 > $__hbN) __oob($t3);
$t4 = $l0; $t5 = unpack('P', $__hbM, $t3)[1]; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
$t6 = $l4 + 8; if ($t6 + 8 > $__hbN) __oob($t6);
$t7 = $l0 + 8; $t8 = unpack('P', $__hbM, $t6)[1]; if ($t7 + 8 > $__hbN) __oob($t7);
__st64($__hbM, $t7, $t8);
$t9 = $l4 + 16; if ($t9 + 8 > $__hbN) __oob($t9);
$t10 = $l0 + 16; $t11 = unpack('P', $__hbM, $t9)[1]; if ($t10 + 8 > $__hbN) __oob($t10);
__st64($__hbM, $t10, $t11);
do {
$l2 = __mul32((($l3 + ($l2 ^ 4294967295)) & 0xFFFFFFFF), 24);
$t12 = ($l2 === 0);
if ($t12) { break 1; }
__copy($__hbM, $l4, ($l4 + 24) & 0xFFFFFFFF, $l2);
} while (false);
$t13 = $l1 + 4; $t14 = ($l3 + 4294967295) & 0xFFFFFFFF; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
return;
} while (false);
f2953(1068612, 29, 1068644);
throw new \RuntimeException('wasm trap: unreachable');
}

function f723($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
do {
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l2;
if ($t1) { break 1; }
$l1 = 255;
break 2;
} while (false);
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t2 = $l1 + 4; $t3 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l1; if ($t4 + 4 > $__hbN) __oob($t4);
$l1 = ((unpack('V', $__hbM, $t4)[1]) + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t5 = $l1 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$l2 = unpack('V', $__hbM, $t5)[1];
$t6 = $l1; if ($t6 + 1 > $__hbN) __oob($t6);
$l1 = ord($__hbM[$t6]);
} while (false);
$t7 = $l0 + 4; $t8 = $l2; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0; $t10 = $l1; if ($t9 + 1 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255);
}

function f724($l0) {
global $__hbM, $__hbN;
$l1 = 0;
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1;
if ($t1) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t2 = $l0 + 8; $t3 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0 + 4; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = (((unpack('V', $__hbM, $t4)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t5 + 4 > $__hbN) __oob($t5);
return unpack('V', $__hbM, $t5)[1];
}

function f725($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 288; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$l4 = 0;
do {
do {
$t1 = $l1 + 296; if ($t1 + 8 > $__hbN) __oob($t1);
$t2 = (((unpack('P', $__hbM, $t1)[1]) & 256) !== 0);
if ($t2) { break 1; }
$t3 = $l3;
if ($t3) { break 2; }
} while (false);
$t4 = $l1 + 304; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l1 + 308; if ($t5 + 4 > $__hbN) __oob($t5);
f522(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t4)[1], unpack('V', $__hbM, $t5)[1], $l3, 1071216);
do {
$t6 = $l2 + 8; if ($t6 + 4 > $__hbN) __oob($t6);
$l1 = unpack('V', $__hbM, $t6)[1];
$t7 = $l2 + 12; if ($t7 + 4 > $__hbN) __oob($t7);
$l5 = unpack('V', $__hbM, $t7)[1];
$t8 = f2825($l1, $l5, 1071232, 7);
$t9 = $t8;
if ($t9) { break 1; }
$t10 = f2825($l1, $l5, 1071239, 7);
$t11 = $t10;
if ($t11) { break 1; }
$t12 = f2825($l1, $l5, 1071246, 7);
$t13 = $t12;
if ($t13) { break 1; }
$t14 = f2825($l1, $l5, 1071253, 7);
$t15 = ($t14 === 0);
if ($t15) { break 2; }
} while (false);
$t16 = $l0 + 4; $t17 = $l3; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l0 + 8; $t19 = ($l3 + 7) & 0xFFFFFFFF; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$l4 = 1;
} while (false);
$t20 = $l0; $t21 = $l4; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f726($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__hbG0 - 112) & 0xFFFFFFFF;
$__hbG0 = $l2;
f346(($l2 + 16) & 0xFFFFFFFF, $l1);
$l3 = 0;
do {
do {
while (true) {
f337($l1);
$t0 = $l1 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ((ord($__hbM[$t0])) === 0);
if ($t1) { break 2; }
f725(($l2 + 100) & 0xFFFFFFFF, $l1);
$t2 = $l2 + 100; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = ((unpack('V', $__hbM, $t2)[1]) === 0);
if ($t3) { continue 1; }
$t4 = $l1 + 304; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l1 + 308; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1 + 288; if ($t6 + 4 > $__hbN) __oob($t6);
f522(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t4)[1], unpack('V', $__hbM, $t5)[1], unpack('V', $__hbM, $t6)[1], 1071260);
do {
do {
$t7 = $l2 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
$l4 = unpack('V', $__hbM, $t7)[1];
$t8 = $l2 + 12; if ($t8 + 4 > $__hbN) __oob($t8);
$l5 = unpack('V', $__hbM, $t8)[1];
$t9 = f2825($l4, $l5, 1071239, 7);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
$t11 = ($l3 === 0);
if ($t11) { break 2; }
} while (false);
$t12 = f2825($l4, $l5, 1071246, 7);
$t13 = ($t12 === 0);
if ($t13) { continue 2; }
$t14 = $l0 + 4; $t15 = $l6; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$t16 = $l0; $t17 = $l3; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l2 + 100; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l0 + 12; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$t21 = $l2 + 108; if ($t21 + 4 > $__hbN) __oob($t21);
$t22 = $l0 + 20; $t23 = unpack('V', $__hbM, $t21)[1]; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
f348($l1, ($l2 + 16) & 0xFFFFFFFF);
break 4;
} while (false);
$l3 = 1;
$t24 = $l2 + 104; if ($t24 + 8 > $__hbN) __oob($t24);
$l6 = unpack('P', $__hbM, $t24)[1];
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f348($l1, ($l2 + 16) & 0xFFFFFFFF);
$t25 = $l0 + 12; $t26 = 0; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l0 + 4; $t28 = $l6; if ($t27 + 8 > $__hbN) __oob($t27);
__st64($__hbM, $t27, $t28);
$t29 = $l0; $t30 = $l3; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
} while (false);
$__hbG0 = ($l2 + 112) & 0xFFFFFFFF;
}

function f727($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = f447(1075378, 23);
$l5 = $t0;
f391(($l4 + 8) & 0xFFFFFFFF, $l0, $l1, 1075401, 69);
$t1 = f448($l5, ($l4 + 8) & 0xFFFFFFFF);
$t2 = f2633($t1, 1075470, 584);
$l1 = $t2;
do {
do {
$t3 = $l2; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ((unpack('V', $__hbM, $t3)[1]) !== 1);
if ($t4) { break 1; }
$t5 = $l2 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l2 + 8; if ($t6 + 4 > $__hbN) __oob($t6);
f393(($l4 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t5)[1], unpack('V', $__hbM, $t6)[1], 1076054, 54);
$t7 = f448($l1, ($l4 + 8) & 0xFFFFFFFF);
$l2 = $t7;
break 2;
} while (false);
$t8 = f2633($l1, 1076108, 158);
$l2 = $t8;
} while (false);
do {
$t9 = $l3; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = ((unpack('V', $__hbM, $t9)[1]) !== 1);
if ($t10) { break 1; }
$t11 = $l3 + 4; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = $l3 + 8; if ($t12 + 4 > $__hbN) __oob($t12);
f393(($l4 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t11)[1], unpack('V', $__hbM, $t12)[1], 1076266, 41);
$t13 = f448($l2, ($l4 + 8) & 0xFFFFFFFF);
} while (false);
$__hbG0 = ($l4 + 32) & 0xFFFFFFFF;
return $l2;
}

function f728($l0, $l1) {
$t0 = f447(1073204, 16);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f729($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0 + 540; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = f2791(unpack('V', $__hbM, $t0)[1]);
f306(($l0 + (($t1) ? 332 : 320)) & 0xFFFFFFFF, $l1);
}

function f730($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
$t0 = $l0 + 176; $t1 = 1; if ($t0 + 1 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255);
do {
do {
$t2 = $l0 + 164; if ($t2 + 4 > $__hbN) __oob($t2);
$l3 = unpack('V', $__hbM, $t2)[1];
$t3 = $l0 + 168; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l3 !== (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
$t5 = f292(($l0 + 160) & 0xFFFFFFFF, $l3, 1);
$t6 = (($t5 & 255) !== 2);
if ($t6) { break 2; }
$t7 = $l0 + 164; if ($t7 + 4 > $__hbN) __oob($t7);
$l3 = unpack('V', $__hbM, $t7)[1];
} while (false);
$t8 = $l0 + 164; $t9 = ($l3 + 1) & 0xFFFFFFFF; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0 + 160; if ($t10 + 4 > $__hbN) __oob($t10);
$l0 = ((unpack('V', $__hbM, $t10)[1]) + (($l3 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t11 = $l0 + 4; $t12 = $l2; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0; $t14 = $l1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
return;
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
}

function f731($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
$l4 = 0;
$t0 = $l2; if ($t0 + 8 > $__hbN) __oob($t0);
$l4 = (unpack('P', $__hbM, $t0)[1]) & -9187201950435737472;
$t1 = $l0; $t2 = (int)(($l4 !== 0)); if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l3; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l1 + 4; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l0 + 4; $t6 = ((((((__ctz64($l4)) & 0xFFFFFFFF)) >> (3 & 31)) + (unpack('V', $__hbM, $t3)[1])) & 0xFFFFFFFF) & (unpack('V', $__hbM, $t4)[1]); if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
}

function f732($l0, $l1) {
global $__hbM, $__hbN;
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l0 = unpack('V', $__hbM, $t0)[1];
$t1 = (($l0 + $l1) & 0xFFFFFFFF); if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = (__s32((__s8_32(ord($__hbM[$t1])))) < __s32(0));
if ($t2) { break 1; }
$t3 = $l0; if ($t3 + 8 > $__hbN) __oob($t3);
$l1 = (((__ctz64(((unpack('P', $__hbM, $t3)[1]) & -9187201950435737472))) & 0xFFFFFFFF)) >> (3 & 31);
} while (false);
return $l1;
}

function f733($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
$l4 = 0;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = (($l4 + $l1) & 0xFFFFFFFF); $t2 = $l3; if ($t1 + 1 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255);
$t3 = $l0 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l0 + 8; $t5 = ((unpack('V', $__hbM, $t3)[1]) - ($l2 & 1)) & 0xFFFFFFFF; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0 + 12; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l0 + 12; $t8 = ((unpack('V', $__hbM, $t6)[1]) + 1) & 0xFFFFFFFF; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0 + 4; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = (((($l4 + ((unpack('V', $__hbM, $t9)[1]) & (($l1 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t11 = $l3; if ($t10 + 1 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255);
}

function f734($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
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
$l16 = 0;
$l4 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l4 + 24; $t1 = $l2; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 20; $t3 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$l5 = ($l0 + 60) & 0xFFFFFFFF;
$t4 = f507($l5, ($l4 + 20) & 0xFFFFFFFF);
$l12 = $t4;
$t5 = $l4 + 28; $t6 = ($l4 + 20) & 0xFFFFFFFF; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$l6 = ($l0 + 40) & 0xFFFFFFFF;
$t7 = $l4 + 36; $t8 = $l6; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$l13 = __shru64($l12, 25);
$l14 = __mul64($l13, 72340172838076673);
$t9 = $l0 + 44; if ($t9 + 4 > $__hbN) __oob($t9);
$l7 = unpack('V', $__hbM, $t9)[1];
$l8 = $l7 & (($l12 & 0xFFFFFFFF));
$t10 = $l4 + 32; $t11 = ($l4 + 28) & 0xFFFFFFFF; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0 + 40; if ($t12 + 4 > $__hbN) __oob($t12);
$l9 = unpack('V', $__hbM, $t12)[1];
$l10 = 0;
do {
while (true) {
$t13 = (($l9 + $l8) & 0xFFFFFFFF); if ($t13 + 8 > $__hbN) __oob($t13);
$l15 = unpack('P', $__hbM, $t13)[1];
$l16 = $l15 ^ $l14;
$t14 = $l4 + 40; $t15 = (($l16 ^ -1) & (__add64($l16, -72340172838076673))) & -9187201950435737472; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
do {
while (true) {
f472(($l4 + 8) & 0xFFFFFFFF, ($l4 + 40) & 0xFFFFFFFF);
$t16 = $l4 + 8; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = ((unpack('V', $__hbM, $t16)[1]) !== 1);
if ($t17) { break 2; }
$t18 = $l4 + 12; if ($t18 + 4 > $__hbN) __oob($t18);
$l11 = (((unpack('V', $__hbM, $t18)[1]) + $l8) & 0xFFFFFFFF) & $l7;
$t19 = f695(($l4 + 32) & 0xFFFFFFFF, $l11);
$t20 = ($t19 === 0);
if ($t20) { continue 1; }
break;
}
$l0 = ((($l9 + (__mul32(((0 - $l11) & 0xFFFFFFFF), 24))) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF;
break 3;
} while (false);
do {
$t21 = ((($l15 & ($l15 << (1 & 63))) & -9187201950435737472) !== 0);
if ($t21) { break 1; }
$l10 = ($l10 + 8) & 0xFFFFFFFF;
$l8 = (($l8 + $l10) & 0xFFFFFFFF) & $l7;
continue 2;
} while (false);
break;
}
$t22 = $l0 + 32; if ($t22 + 4 > $__hbN) __oob($t22);
$l7 = unpack('V', $__hbM, $t22)[1];
$t23 = f477($l6, $l12);
$l8 = $t23;
do {
$t24 = $l0 + 48; if ($t24 + 4 > $__hbN) __oob($t24);
$t25 = unpack('V', $__hbM, $t24)[1];
if ($t25) { break 1; }
$t26 = (($l9 + $l8) & 0xFFFFFFFF); if ($t26 + 1 > $__hbN) __oob($t26);
$t27 = (((ord($__hbM[$t26])) & 1) === 0);
if ($t27) { break 1; }
f470($l4, $l6, 1, $l5, 1);
$t28 = f477($l6, $l12);
$l8 = $t28;
$t29 = $l6; if ($t29 + 4 > $__hbN) __oob($t29);
$l9 = unpack('V', $__hbM, $t29)[1];
} while (false);
$t30 = (($l9 + $l8) & 0xFFFFFFFF); if ($t30 + 1 > $__hbN) __oob($t30);
f733($l6, $l8, ord($__hbM[$t30]), ($l13 & 0xFFFFFFFF));
$t31 = $l6; if ($t31 + 4 > $__hbN) __oob($t31);
$l9 = ((unpack('V', $__hbM, $t31)[1]) + (__mul32(((0 - $l8) & 0xFFFFFFFF), 24))) & 0xFFFFFFFF;
$t32 = (($l9 + 4294967292) & 0xFFFFFFFF); $t33 = $l7; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = (($l9 + 4294967288) & 0xFFFFFFFF); $t35 = 0; if ($t34 + 4 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255); $__hbM[$t34 + 2] = chr(($t35 >> 16) & 255); $__hbM[$t34 + 3] = chr(($t35 >> 24) & 255);
$l0 = ($l9 + 4294967280) & 0xFFFFFFFF;
$t36 = $l0; $t37 = 4; if ($t36 + 8 > $__hbN) __oob($t36);
__st64($__hbM, $t36, $t37);
$t38 = (($l9 + 4294967276) & 0xFFFFFFFF); $t39 = $l2; if ($t38 + 4 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255); $__hbM[$t38 + 1] = chr(($t39 >> 8) & 255); $__hbM[$t38 + 2] = chr(($t39 >> 16) & 255); $__hbM[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = (($l9 + 4294967272) & 0xFFFFFFFF); $t41 = $l1; if ($t40 + 4 > $__hbN) __oob($t40);
$__hbM[$t40] = chr($t41 & 255); $__hbM[$t40 + 1] = chr(($t41 >> 8) & 255); $__hbM[$t40 + 2] = chr(($t41 >> 16) & 255); $__hbM[$t40 + 3] = chr(($t41 >> 24) & 255);
} while (false);
do {
do {
$t42 = $l0 + 4; if ($t42 + 4 > $__hbN) __oob($t42);
$l9 = unpack('V', $__hbM, $t42)[1];
$t43 = $l0 + 8; if ($t43 + 4 > $__hbN) __oob($t43);
$t44 = ($l9 !== (unpack('V', $__hbM, $t43)[1]));
if ($t44) { break 1; }
$t45 = f640($l0, $l9, 1);
$t46 = (($t45 & 255) !== 2);
if ($t46) { break 2; }
$t47 = $l0 + 4; if ($t47 + 4 > $__hbN) __oob($t47);
$l9 = unpack('V', $__hbM, $t47)[1];
} while (false);
$t48 = $l0 + 4; $t49 = ($l9 + 1) & 0xFFFFFFFF; if ($t48 + 4 > $__hbN) __oob($t48);
$__hbM[$t48] = chr($t49 & 255); $__hbM[$t48 + 1] = chr(($t49 >> 8) & 255); $__hbM[$t48 + 2] = chr(($t49 >> 16) & 255); $__hbM[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l0; if ($t50 + 4 > $__hbN) __oob($t50);
$l0 = ((unpack('V', $__hbM, $t50)[1]) + (__mul32($l9, 20))) & 0xFFFFFFFF;
$t51 = $l3; if ($t51 + 8 > $__hbN) __oob($t51);
$t52 = $l0; $t53 = unpack('P', $__hbM, $t51)[1]; if ($t52 + 8 > $__hbN) __oob($t52);
__st64($__hbM, $t52, $t53);
$t54 = $l3 + 8; if ($t54 + 8 > $__hbN) __oob($t54);
$t55 = $l0 + 8; $t56 = unpack('P', $__hbM, $t54)[1]; if ($t55 + 8 > $__hbN) __oob($t55);
__st64($__hbM, $t55, $t56);
$t57 = $l3 + 16; if ($t57 + 4 > $__hbN) __oob($t57);
$t58 = $l0 + 16; $t59 = unpack('V', $__hbM, $t57)[1]; if ($t58 + 4 > $__hbN) __oob($t58);
$__hbM[$t58] = chr($t59 & 255); $__hbM[$t58 + 1] = chr(($t59 >> 8) & 255); $__hbM[$t58 + 2] = chr(($t59 >> 16) & 255); $__hbM[$t58 + 3] = chr(($t59 >> 24) & 255);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
return;
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
}

function f735($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
f2577(($l2 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t2 = $l2 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l5 = unpack('V', $__hbM, $t2)[1];
$t3 = $l2 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$l6 = unpack('V', $__hbM, $t3)[1];
do {
do {
$t4 = $l0 + 148; if ($t4 + 4 > $__hbN) __oob($t4);
$l1 = unpack('V', $__hbM, $t4)[1];
$t5 = $l0 + 152; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = ($l1 !== (unpack('V', $__hbM, $t5)[1]));
if ($t6) { break 1; }
$t7 = f642(($l0 + 144) & 0xFFFFFFFF, $l1, 1);
$t8 = (($t7 & 255) !== 2);
if ($t8) { break 2; }
$t9 = $l0 + 148; if ($t9 + 4 > $__hbN) __oob($t9);
$l1 = unpack('V', $__hbM, $t9)[1];
} while (false);
$t10 = $l0 + 148; $t11 = ($l1 + 1) & 0xFFFFFFFF; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0 + 144; if ($t12 + 4 > $__hbN) __oob($t12);
$l0 = ((unpack('V', $__hbM, $t12)[1]) + (($l1 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t13 = $l0 + 12; $t14 = $l5; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0 + 8; $t16 = $l6; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0 + 4; $t18 = $l3; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = $l4; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
}

function f736($l0, $l1) {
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
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l2 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 28; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 24; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
$t2 = $l1 + 36; if ($t2 + 4 > $__hbN) __oob($t2);
$l5 = unpack('V', $__hbM, $t2)[1];
$t3 = $l1 + 32; if ($t3 + 4 > $__hbN) __oob($t3);
$l6 = unpack('V', $__hbM, $t3)[1];
do {
do {
$t4 = $l1 + 8; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = ((unpack('V', $__hbM, $t4)[1]) === 0);
if ($t5) { break 1; }
f2604(($l2 + 16) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$l7 = ($l0 + 60) & 0xFFFFFFFF;
$t6 = $l2 + 20; if ($t6 + 4 > $__hbN) __oob($t6);
$l8 = ((unpack('V', $__hbM, $t6)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t7 = $l2 + 16; if ($t7 + 4 > $__hbN) __oob($t7);
$l9 = unpack('V', $__hbM, $t7)[1];
while (true) {
$t8 = ($l8 === 0);
if ($t8) { break 2; }
$l10 = ($l9 + 4) & 0xFFFFFFFF;
$t9 = $l10; if ($t9 + 4 > $__hbN) __oob($t9);
$l11 = unpack('V', $__hbM, $t9)[1];
do {
do {
do {
do {
$t10 = $l9; if ($t10 + 1 > $__hbN) __oob($t10);
$t11 = ord($__hbM[$t10]);
if ($t11 === 0) { break 1; } elseif ($t11 === 1) { break 2; } elseif ($t11 === 2) { break 3; } else { break 1; }
} while (false);
f2550(($l2 + 8) & 0xFFFFFFFF, ($l11 + 8) & 0xFFFFFFFF);
$t12 = $l2 + 8; if ($t12 + 8 > $__hbN) __oob($t12);
$l21 = unpack('P', $__hbM, $t12)[1];
$t13 = $l10; if ($t13 + 4 > $__hbN) __oob($t13);
f2580($l2, ((unpack('V', $__hbM, $t13)[1]) + 8) & 0xFFFFFFFF);
$t14 = $l10; if ($t14 + 4 > $__hbN) __oob($t14);
$l11 = unpack('V', $__hbM, $t14)[1];
$t15 = $l11 + 48; if ($t15 + 4 > $__hbN) __oob($t15);
$l12 = unpack('V', $__hbM, $t15)[1];
$t16 = $l11 + 44; if ($t16 + 4 > $__hbN) __oob($t16);
$l13 = unpack('V', $__hbM, $t16)[1];
$t17 = $l11 + 56; if ($t17 + 4 > $__hbN) __oob($t17);
$l14 = unpack('V', $__hbM, $t17)[1];
$t18 = $l11 + 52; if ($t18 + 4 > $__hbN) __oob($t18);
$l15 = unpack('V', $__hbM, $t18)[1];
$l10 = 1;
$l16 = 0;
$t19 = $l2 + 4; if ($t19 + 4 > $__hbN) __oob($t19);
$l17 = unpack('V', $__hbM, $t19)[1];
$t20 = $l2; if ($t20 + 4 > $__hbN) __oob($t20);
$l18 = unpack('V', $__hbM, $t20)[1];
$t21 = $l1 + 65; if ($t21 + 1 > $__hbN) __oob($t21);
$t22 = ord($__hbM[$t21]);
if ($t22) { break 3; }
$t23 = $l11 + 76; if ($t23 + 1 > $__hbN) __oob($t23);
$l10 = ord($__hbM[$t23]);
break 3;
} while (false);
$t24 = $l1 + 65; if ($t24 + 1 > $__hbN) __oob($t24);
$l10 = ord($__hbM[$t24]);
$t25 = $l11 + 12; if ($t25 + 4 > $__hbN) __oob($t25);
$l12 = unpack('V', $__hbM, $t25)[1];
$t26 = $l11 + 8; if ($t26 + 4 > $__hbN) __oob($t26);
$l13 = unpack('V', $__hbM, $t26)[1];
$t27 = $l11 + 20; if ($t27 + 4 > $__hbN) __oob($t27);
$l14 = unpack('V', $__hbM, $t27)[1];
$t28 = $l11 + 16; if ($t28 + 4 > $__hbN) __oob($t28);
$l15 = unpack('V', $__hbM, $t28)[1];
$t29 = $l11 + 4; if ($t29 + 4 > $__hbN) __oob($t29);
$l17 = unpack('V', $__hbM, $t29)[1];
$t30 = $l11; if ($t30 + 4 > $__hbN) __oob($t30);
$l18 = unpack('V', $__hbM, $t30)[1];
$l16 = 2;
break 2;
} while (false);
$t31 = $l1 + 65; if ($t31 + 1 > $__hbN) __oob($t31);
$l10 = ord($__hbM[$t31]);
$t32 = $l11 + 12; if ($t32 + 4 > $__hbN) __oob($t32);
$l12 = unpack('V', $__hbM, $t32)[1];
$t33 = $l11 + 8; if ($t33 + 4 > $__hbN) __oob($t33);
$l13 = unpack('V', $__hbM, $t33)[1];
$t34 = $l11 + 20; if ($t34 + 4 > $__hbN) __oob($t34);
$l14 = unpack('V', $__hbM, $t34)[1];
$t35 = $l11 + 16; if ($t35 + 4 > $__hbN) __oob($t35);
$l15 = unpack('V', $__hbM, $t35)[1];
$l16 = 1;
} while (false);
$t36 = $l1 + 4; if ($t36 + 4 > $__hbN) __oob($t36);
$l19 = unpack('V', $__hbM, $t36)[1];
$t37 = $l1; if ($t37 + 4 > $__hbN) __oob($t37);
$l20 = unpack('V', $__hbM, $t37)[1];
do {
$t38 = $l0 + 64; if ($t38 + 4 > $__hbN) __oob($t38);
$l11 = unpack('V', $__hbM, $t38)[1];
$t39 = $l0 + 68; if ($t39 + 4 > $__hbN) __oob($t39);
$t40 = ($l11 !== (unpack('V', $__hbM, $t39)[1]));
if ($t40) { break 1; }
$t41 = f737($l7, $l11, 1);
$t42 = (($t41 & 255) !== 2);
if ($t42) { break 4; }
$t43 = $l0 + 64; if ($t43 + 4 > $__hbN) __oob($t43);
$l11 = unpack('V', $__hbM, $t43)[1];
} while (false);
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$t44 = $l0 + 64; $t45 = ($l11 + 1) & 0xFFFFFFFF; if ($t44 + 4 > $__hbN) __oob($t44);
$__hbM[$t44] = chr($t45 & 255); $__hbM[$t44 + 1] = chr(($t45 >> 8) & 255); $__hbM[$t44 + 2] = chr(($t45 >> 16) & 255); $__hbM[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l0 + 60; if ($t46 + 4 > $__hbN) __oob($t46);
$l11 = ((unpack('V', $__hbM, $t46)[1]) + (($l11 << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t47 = $l11 + 60; $t48 = $l10 & 1; if ($t47 + 1 > $__hbN) __oob($t47);
$__hbM[$t47] = chr($t48 & 255);
$t49 = $l11 + 56; $t50 = $l14; if ($t49 + 4 > $__hbN) __oob($t49);
$__hbM[$t49] = chr($t50 & 255); $__hbM[$t49 + 1] = chr(($t50 >> 8) & 255); $__hbM[$t49 + 2] = chr(($t50 >> 16) & 255); $__hbM[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l11 + 52; $t52 = $l15; if ($t51 + 4 > $__hbN) __oob($t51);
$__hbM[$t51] = chr($t52 & 255); $__hbM[$t51 + 1] = chr(($t52 >> 8) & 255); $__hbM[$t51 + 2] = chr(($t52 >> 16) & 255); $__hbM[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l11 + 48; $t54 = $l12; if ($t53 + 4 > $__hbN) __oob($t53);
$__hbM[$t53] = chr($t54 & 255); $__hbM[$t53 + 1] = chr(($t54 >> 8) & 255); $__hbM[$t53 + 2] = chr(($t54 >> 16) & 255); $__hbM[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l11 + 44; $t56 = $l13; if ($t55 + 4 > $__hbN) __oob($t55);
$__hbM[$t55] = chr($t56 & 255); $__hbM[$t55 + 1] = chr(($t56 >> 8) & 255); $__hbM[$t55 + 2] = chr(($t56 >> 16) & 255); $__hbM[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l11 + 36; $t58 = $l21; if ($t57 + 8 > $__hbN) __oob($t57);
__st64($__hbM, $t57, $t58);
$t59 = $l11 + 32; $t60 = $l17; if ($t59 + 4 > $__hbN) __oob($t59);
$__hbM[$t59] = chr($t60 & 255); $__hbM[$t59 + 1] = chr(($t60 >> 8) & 255); $__hbM[$t59 + 2] = chr(($t60 >> 16) & 255); $__hbM[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l11 + 28; $t62 = $l18; if ($t61 + 4 > $__hbN) __oob($t61);
$__hbM[$t61] = chr($t62 & 255); $__hbM[$t61 + 1] = chr(($t62 >> 8) & 255); $__hbM[$t61 + 2] = chr(($t62 >> 16) & 255); $__hbM[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l11 + 24; $t64 = $l16; if ($t63 + 1 > $__hbN) __oob($t63);
$__hbM[$t63] = chr($t64 & 255);
$t65 = $l11 + 20; $t66 = $l5; if ($t65 + 4 > $__hbN) __oob($t65);
$__hbM[$t65] = chr($t66 & 255); $__hbM[$t65 + 1] = chr(($t66 >> 8) & 255); $__hbM[$t65 + 2] = chr(($t66 >> 16) & 255); $__hbM[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l11 + 16; $t68 = $l6; if ($t67 + 4 > $__hbN) __oob($t67);
$__hbM[$t67] = chr($t68 & 255); $__hbM[$t67 + 1] = chr(($t68 >> 8) & 255); $__hbM[$t67 + 2] = chr(($t68 >> 16) & 255); $__hbM[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l11 + 12; $t70 = $l3; if ($t69 + 4 > $__hbN) __oob($t69);
$__hbM[$t69] = chr($t70 & 255); $__hbM[$t69 + 1] = chr(($t70 >> 8) & 255); $__hbM[$t69 + 2] = chr(($t70 >> 16) & 255); $__hbM[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l11 + 8; $t72 = $l4; if ($t71 + 4 > $__hbN) __oob($t71);
$__hbM[$t71] = chr($t72 & 255); $__hbM[$t71 + 1] = chr(($t72 >> 8) & 255); $__hbM[$t71 + 2] = chr(($t72 >> 16) & 255); $__hbM[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l11 + 4; $t74 = $l19; if ($t73 + 4 > $__hbN) __oob($t73);
$__hbM[$t73] = chr($t74 & 255); $__hbM[$t73 + 1] = chr(($t74 >> 8) & 255); $__hbM[$t73 + 2] = chr(($t74 >> 16) & 255); $__hbM[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l11; $t76 = $l20; if ($t75 + 4 > $__hbN) __oob($t75);
$__hbM[$t75] = chr($t76 & 255); $__hbM[$t75 + 1] = chr(($t76 >> 8) & 255); $__hbM[$t75 + 2] = chr(($t76 >> 16) & 255); $__hbM[$t75 + 3] = chr(($t76 >> 24) & 255);
$l8 = ($l8 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t77 = $l2 + 45; $t78 = 1; if ($t77 + 1 > $__hbN) __oob($t77);
$__hbM[$t77] = chr($t78 & 255);
$t79 = $l2 + 40; $t80 = $l3; if ($t79 + 4 > $__hbN) __oob($t79);
$__hbM[$t79] = chr($t80 & 255); $__hbM[$t79 + 1] = chr(($t80 >> 8) & 255); $__hbM[$t79 + 2] = chr(($t80 >> 16) & 255); $__hbM[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l2 + 36; $t82 = $l4; if ($t81 + 4 > $__hbN) __oob($t81);
$__hbM[$t81] = chr($t82 & 255); $__hbM[$t81 + 1] = chr(($t82 >> 8) & 255); $__hbM[$t81 + 2] = chr(($t82 >> 16) & 255); $__hbM[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l1 + 65; if ($t83 + 1 > $__hbN) __oob($t83);
$t84 = $l2 + 44; $t85 = ord($__hbM[$t83]); if ($t84 + 1 > $__hbN) __oob($t84);
$__hbM[$t84] = chr($t85 & 255);
$t86 = $l1; if ($t86 + 8 > $__hbN) __oob($t86);
$t87 = $l2 + 28; $t88 = unpack('P', $__hbM, $t86)[1]; if ($t87 + 8 > $__hbN) __oob($t87);
__st64($__hbM, $t87, $t88);
f734($l0, $l6, $l5, ($l2 + 28) & 0xFFFFFFFF);
$t89 = $l0 + 176; $t90 = 1; if ($t89 + 1 > $__hbN) __oob($t89);
$__hbM[$t89] = chr($t90 & 255);
$__hbG0 = ($l2 + 48) & 0xFFFFFFFF;
return;
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
}

function f737($l0, $l1, $l2) {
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
$t2 = ($l2 > 33554431);
if ($t2) { break 1; }
$l3 = ($l2 << (6 & 31)) & 0xFFFFFFFF;
do {
do {
$t3 = ($l4 === 0);
if ($t3) { break 1; }
$t4 = $l0 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l0; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = f2664(unpack('V', $__hbM, $t4)[1], unpack('V', $__hbM, $t5)[1], 4, ($l4 << (6 & 31)) & 0xFFFFFFFF, 4, $l3);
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

function f738($l0, $l1) {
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
$l2 = ($__hbG0 - 160) & 0xFFFFFFFF;
$__hbG0 = $l2;
$l3 = ($l1 + 8) & 0xFFFFFFFF;
$t0 = $l1 + 48; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 44; if ($t1 + 4 > $__hbN) __oob($t1);
$l5 = unpack('V', $__hbM, $t1)[1];
$t2 = $l1 + 56; if ($t2 + 4 > $__hbN) __oob($t2);
$l6 = unpack('V', $__hbM, $t2)[1];
$t3 = $l1 + 52; if ($t3 + 4 > $__hbN) __oob($t3);
$l7 = unpack('V', $__hbM, $t3)[1];
$t4 = $l1 + 4; if ($t4 + 4 > $__hbN) __oob($t4);
$l8 = unpack('V', $__hbM, $t4)[1];
$t5 = $l1; if ($t5 + 4 > $__hbN) __oob($t5);
$l9 = unpack('V', $__hbM, $t5)[1];
do {
do {
$t6 = $l1 + 8; if ($t6 + 1 > $__hbN) __oob($t6);
$t7 = ((ord($__hbM[$t6])) !== 255);
if ($t7) { break 1; }
$l10 = 2;
$l11 = 2;
break 2;
} while (false);
f2550(($l2 + 32) & 0xFFFFFFFF, $l3);
$t8 = $l2 + 36; if ($t8 + 4 > $__hbN) __oob($t8);
$l12 = unpack('V', $__hbM, $t8)[1];
$t9 = $l2 + 32; if ($t9 + 4 > $__hbN) __oob($t9);
$l13 = unpack('V', $__hbM, $t9)[1];
f2580(($l2 + 24) & 0xFFFFFFFF, $l3);
$l11 = 0;
$l10 = 1;
$t10 = $l2 + 28; if ($t10 + 4 > $__hbN) __oob($t10);
$l14 = unpack('V', $__hbM, $t10)[1];
$t11 = $l2 + 24; if ($t11 + 4 > $__hbN) __oob($t11);
$l15 = unpack('V', $__hbM, $t11)[1];
} while (false);
$t12 = $l2 + 116; $t13 = 2; if ($t12 + 1 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255);
$t14 = $l2 + 112; $t15 = $l12; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l2 + 108; $t17 = $l13; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l2 + 104; $t19 = $l14; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l2 + 100; $t21 = $l15; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l2 + 96; $t23 = $l11; if ($t22 + 1 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255);
$t24 = $l2 + 76; $t25 = $l10; if ($t24 + 1 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255);
$t26 = $l2 + 72; $t27 = $l6; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l2 + 68; $t29 = $l7; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l2 + 64; $t31 = $l4; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l2 + 60; $t33 = $l5; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l2 + 56; $t35 = $l8; if ($t34 + 4 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255); $__hbM[$t34 + 2] = chr(($t35 >> 16) & 255); $__hbM[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l2 + 52; $t37 = $l9; if ($t36 + 4 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255); $__hbM[$t36 + 1] = chr(($t37 >> 8) & 255); $__hbM[$t36 + 2] = chr(($t37 >> 16) & 255); $__hbM[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l2 + 48; $t39 = $l8; if ($t38 + 4 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255); $__hbM[$t38 + 1] = chr(($t39 >> 8) & 255); $__hbM[$t38 + 2] = chr(($t39 >> 16) & 255); $__hbM[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l2 + 44; $t41 = $l9; if ($t40 + 4 > $__hbN) __oob($t40);
$__hbM[$t40] = chr($t41 & 255); $__hbM[$t40 + 1] = chr(($t41 >> 8) & 255); $__hbM[$t40 + 2] = chr(($t41 >> 16) & 255); $__hbM[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l1 + 84; if ($t42 + 1 > $__hbN) __oob($t42);
$t43 = $l2 + 136; $t44 = ord($__hbM[$t42]); if ($t43 + 1 > $__hbN) __oob($t43);
$__hbM[$t43] = chr($t44 & 255);
f700($l0, ($l2 + 44) & 0xFFFFFFFF);
do {
$t45 = $l1 + 8; if ($t45 + 1 > $__hbN) __oob($t45);
$t46 = ((ord($__hbM[$t45])) === 255);
if ($t46) { break 1; }
f2550(($l2 + 16) & 0xFFFFFFFF, $l3);
$t47 = $l2 + 20; if ($t47 + 4 > $__hbN) __oob($t47);
$l8 = unpack('V', $__hbM, $t47)[1];
$t48 = $l2 + 16; if ($t48 + 4 > $__hbN) __oob($t48);
$l9 = unpack('V', $__hbM, $t48)[1];
f2580(($l2 + 8) & 0xFFFFFFFF, $l3);
$t49 = $l2 + 8; if ($t49 + 4 > $__hbN) __oob($t49);
$t50 = $l2 + 12; if ($t50 + 4 > $__hbN) __oob($t50);
f701($l0, $l9, $l8, unpack('V', $__hbM, $t49)[1], unpack('V', $__hbM, $t50)[1]);
} while (false);
$t51 = $l2 + 157; $t52 = 0; if ($t51 + 1 > $__hbN) __oob($t51);
$__hbM[$t51] = chr($t52 & 255);
$t53 = $l2 + 152; $t54 = $l4; if ($t53 + 4 > $__hbN) __oob($t53);
$__hbM[$t53] = chr($t54 & 255); $__hbM[$t53 + 1] = chr(($t54 >> 8) & 255); $__hbM[$t53 + 2] = chr(($t54 >> 16) & 255); $__hbM[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l2 + 148; $t56 = $l5; if ($t55 + 4 > $__hbN) __oob($t55);
$__hbM[$t55] = chr($t56 & 255); $__hbM[$t55 + 1] = chr(($t56 >> 8) & 255); $__hbM[$t55 + 2] = chr(($t56 >> 16) & 255); $__hbM[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l1 + 84; if ($t57 + 1 > $__hbN) __oob($t57);
$t58 = $l2 + 156; $t59 = ord($__hbM[$t57]); if ($t58 + 1 > $__hbN) __oob($t58);
$__hbM[$t58] = chr($t59 & 255);
$t60 = $l1; if ($t60 + 8 > $__hbN) __oob($t60);
$t61 = $l2 + 140; $t62 = unpack('P', $__hbM, $t60)[1]; if ($t61 + 8 > $__hbN) __oob($t61);
__st64($__hbM, $t61, $t62);
f734($l0, $l7, $l6, ($l2 + 140) & 0xFFFFFFFF);
$t63 = $l0 + 176; $t64 = 1; if ($t63 + 1 > $__hbN) __oob($t63);
$__hbM[$t63] = chr($t64 & 255);
$__hbG0 = ($l2 + 160) & 0xFFFFFFFF;
}

function f739($l0, $l1) {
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
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l2 = ($__hbG0 - 192) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
$t0 = $l1 + 60; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ((ord($__hbM[$t0])) !== 2);
if ($t1) { break 1; }
$t2 = $l2 + 88; $t3 = 0; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
break 2;
} while (false);
$t4 = $l1 + 44; if ($t4 + 4 > $__hbN) __oob($t4);
$l3 = unpack('V', $__hbM, $t4)[1];
$t5 = $l2 + 92; $t6 = $l3; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l1 + 36; if ($t7 + 4 > $__hbN) __oob($t7);
$l4 = unpack('V', $__hbM, $t7)[1];
$t8 = $l2 + 84; $t9 = $l4; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l1 + 32; if ($t10 + 4 > $__hbN) __oob($t10);
$l5 = unpack('V', $__hbM, $t10)[1];
$t11 = $l2 + 80; $t12 = $l5; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l1 + 40; if ($t13 + 4 > $__hbN) __oob($t13);
$l6 = unpack('V', $__hbM, $t13)[1];
$t14 = $l2 + 88; $t15 = $l6; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l2 + 113; $t17 = 0; if ($t16 + 1 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255);
$t18 = $l2 + 108; $t19 = $l4; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l2 + 104; $t21 = $l5; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l1 + 72; if ($t22 + 1 > $__hbN) __oob($t22);
$t23 = $l2 + 112; $t24 = ord($__hbM[$t22]); if ($t23 + 1 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255);
$t25 = $l1; if ($t25 + 8 > $__hbN) __oob($t25);
$t26 = $l2 + 96; $t27 = unpack('P', $__hbM, $t25)[1]; if ($t26 + 8 > $__hbN) __oob($t26);
__st64($__hbM, $t26, $t27);
f734($l0, $l6, $l3, ($l2 + 96) & 0xFFFFFFFF);
} while (false);
do {
$t28 = $l1 + 8; if ($t28 + 1 > $__hbN) __oob($t28);
$l3 = ord($__hbM[$t28]);
$t29 = ($l3 === 31);
if ($t29) { break 1; }
$t30 = $l2 + 108; $t31 = $l0; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$l4 = ($l1 + 8) & 0xFFFFFFFF;
$t32 = $l2 + 100; $t33 = $l4; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l2 + 96; $t35 = $l1; if ($t34 + 4 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255); $__hbM[$t34 + 2] = chr(($t35 >> 16) & 255); $__hbM[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l2 + 104; $t37 = ($l2 + 80) & 0xFFFFFFFF; if ($t36 + 4 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255); $__hbM[$t36 + 1] = chr(($t37 >> 8) & 255); $__hbM[$t36 + 2] = chr(($t37 >> 16) & 255); $__hbM[$t36 + 3] = chr(($t37 >> 24) & 255);
do {
$t38 = ($l3 !== 32);
if ($t38) { break 1; }
$t39 = $l1 + 12; if ($t39 + 4 > $__hbN) __oob($t39);
f686(unpack('V', $__hbM, $t39)[1], ($l2 + 96) & 0xFFFFFFFF);
break 2;
} while (false);
$t40 = f2560($l4);
$l3 = $t40;
$t41 = ($l3 === 0);
if ($t41) { break 1; }
f677(($l2 + 96) & 0xFFFFFFFF, $l3);
} while (false);
f2604(($l2 + 72) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF);
$t42 = $l2 + 76; if ($t42 + 4 > $__hbN) __oob($t42);
$l7 = __mul32((unpack('V', $__hbM, $t42)[1]), 88);
$t43 = $l2 + 72; if ($t43 + 4 > $__hbN) __oob($t43);
$l3 = unpack('V', $__hbM, $t43)[1];
$l5 = ($l3 + 8) & 0xFFFFFFFF;
while (true) {
do {
do {
do {
do {
$t44 = ($l7 === 0);
if ($t44) { break 1; }
$l6 = ($l3 + 44) & 0xFFFFFFFF;
f2550(($l2 + 64) & 0xFFFFFFFF, $l6);
$t45 = $l2 + 68; if ($t45 + 4 > $__hbN) __oob($t45);
$l8 = unpack('V', $__hbM, $t45)[1];
$t46 = $l2 + 64; if ($t46 + 4 > $__hbN) __oob($t46);
$l9 = unpack('V', $__hbM, $t46)[1];
f2580(($l2 + 56) & 0xFFFFFFFF, $l6);
$t47 = $l2 + 60; if ($t47 + 4 > $__hbN) __oob($t47);
$l10 = unpack('V', $__hbM, $t47)[1];
$t48 = $l2 + 56; if ($t48 + 4 > $__hbN) __oob($t48);
$l11 = unpack('V', $__hbM, $t48)[1];
$t49 = $l2 + 88; if ($t49 + 4 > $__hbN) __oob($t49);
$t50 = unpack('V', $__hbM, $t49)[1];
if ($t50) { break 2; }
$l12 = 3;
break 3;
} while (false);
$t51 = $l0 + 176; $t52 = 1; if ($t51 + 1 > $__hbN) __oob($t51);
$__hbM[$t51] = chr($t52 & 255);
$__hbG0 = ($l2 + 192) & 0xFFFFFFFF;
return;
} while (false);
f2550(($l2 + 48) & 0xFFFFFFFF, $l5);
$t53 = $l2 + 52; if ($t53 + 4 > $__hbN) __oob($t53);
$l13 = unpack('V', $__hbM, $t53)[1];
$t54 = $l2 + 48; if ($t54 + 4 > $__hbN) __oob($t54);
$l14 = unpack('V', $__hbM, $t54)[1];
f2580(($l2 + 40) & 0xFFFFFFFF, $l5);
$l15 = 2;
$l12 = 0;
$t55 = $l2 + 44; if ($t55 + 4 > $__hbN) __oob($t55);
$l16 = unpack('V', $__hbM, $t55)[1];
$t56 = $l2 + 40; if ($t56 + 4 > $__hbN) __oob($t56);
$l17 = unpack('V', $__hbM, $t56)[1];
$t57 = $l2 + 88; if ($t57 + 4 > $__hbN) __oob($t57);
$l4 = unpack('V', $__hbM, $t57)[1];
$t58 = $l4;
if ($t58) { break 2; }
} while (false);
f2550(($l2 + 32) & 0xFFFFFFFF, $l5);
$t59 = $l2 + 36; if ($t59 + 4 > $__hbN) __oob($t59);
$l18 = unpack('V', $__hbM, $t59)[1];
$t60 = $l2 + 32; if ($t60 + 4 > $__hbN) __oob($t60);
$l19 = unpack('V', $__hbM, $t60)[1];
f2580(($l2 + 24) & 0xFFFFFFFF, $l5);
$l15 = 0;
$t61 = $l2 + 88; if ($t61 + 4 > $__hbN) __oob($t61);
$l4 = unpack('V', $__hbM, $t61)[1];
$t62 = $l2 + 28; if ($t62 + 4 > $__hbN) __oob($t62);
$l20 = unpack('V', $__hbM, $t62)[1];
$t63 = $l2 + 24; if ($t63 + 4 > $__hbN) __oob($t63);
$l21 = unpack('V', $__hbM, $t63)[1];
} while (false);
$t64 = $l2 + 92; if ($t64 + 4 > $__hbN) __oob($t64);
$l22 = ($l4) ? (unpack('V', $__hbM, $t64)[1]) : $l22;
$t65 = $l2 + 84; if ($t65 + 4 > $__hbN) __oob($t65);
$l23 = ($l4) ? (unpack('V', $__hbM, $t65)[1]) : $l23;
$t66 = $l2 + 80; if ($t66 + 4 > $__hbN) __oob($t66);
$l24 = ($l4) ? (unpack('V', $__hbM, $t66)[1]) : $l24;
$t67 = $l3 + 4; if ($t67 + 4 > $__hbN) __oob($t67);
$l25 = unpack('V', $__hbM, $t67)[1];
$t68 = $l3; if ($t68 + 4 > $__hbN) __oob($t68);
$l26 = unpack('V', $__hbM, $t68)[1];
$t69 = $l1 + 4; if ($t69 + 4 > $__hbN) __oob($t69);
$l27 = unpack('V', $__hbM, $t69)[1];
$t70 = $l1; if ($t70 + 4 > $__hbN) __oob($t70);
$l28 = unpack('V', $__hbM, $t70)[1];
$l29 = 1;
do {
$t71 = $l3 + 84; if ($t71 + 1 > $__hbN) __oob($t71);
$t72 = ord($__hbM[$t71]);
if ($t72) { break 1; }
$t73 = $l1 + 72; if ($t73 + 1 > $__hbN) __oob($t73);
$l29 = ord($__hbM[$t73]);
} while (false);
$l3 = ($l3 + 88) & 0xFFFFFFFF;
$t74 = $l2 + 188; $t75 = $l29; if ($t74 + 1 > $__hbN) __oob($t74);
$__hbM[$t74] = chr($t75 & 255);
$t76 = $l2 + 184; $t77 = $l18; if ($t76 + 4 > $__hbN) __oob($t76);
$__hbM[$t76] = chr($t77 & 255); $__hbM[$t76 + 1] = chr(($t77 >> 8) & 255); $__hbM[$t76 + 2] = chr(($t77 >> 16) & 255); $__hbM[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l2 + 180; $t79 = $l19; if ($t78 + 4 > $__hbN) __oob($t78);
$__hbM[$t78] = chr($t79 & 255); $__hbM[$t78 + 1] = chr(($t79 >> 8) & 255); $__hbM[$t78 + 2] = chr(($t79 >> 16) & 255); $__hbM[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l2 + 176; $t81 = $l20; if ($t80 + 4 > $__hbN) __oob($t80);
$__hbM[$t80] = chr($t81 & 255); $__hbM[$t80 + 1] = chr(($t81 >> 8) & 255); $__hbM[$t80 + 2] = chr(($t81 >> 16) & 255); $__hbM[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l2 + 172; $t83 = $l21; if ($t82 + 4 > $__hbN) __oob($t82);
$__hbM[$t82] = chr($t83 & 255); $__hbM[$t82 + 1] = chr(($t83 >> 8) & 255); $__hbM[$t82 + 2] = chr(($t83 >> 16) & 255); $__hbM[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l2 + 168; $t85 = $l15; if ($t84 + 1 > $__hbN) __oob($t84);
$__hbM[$t84] = chr($t85 & 255);
$t86 = $l2 + 164; $t87 = $l8; if ($t86 + 4 > $__hbN) __oob($t86);
$__hbM[$t86] = chr($t87 & 255); $__hbM[$t86 + 1] = chr(($t87 >> 8) & 255); $__hbM[$t86 + 2] = chr(($t87 >> 16) & 255); $__hbM[$t86 + 3] = chr(($t87 >> 24) & 255);
$t88 = $l2 + 160; $t89 = $l9; if ($t88 + 4 > $__hbN) __oob($t88);
$__hbM[$t88] = chr($t89 & 255); $__hbM[$t88 + 1] = chr(($t89 >> 8) & 255); $__hbM[$t88 + 2] = chr(($t89 >> 16) & 255); $__hbM[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l2 + 156; $t91 = $l10; if ($t90 + 4 > $__hbN) __oob($t90);
$__hbM[$t90] = chr($t91 & 255); $__hbM[$t90 + 1] = chr(($t91 >> 8) & 255); $__hbM[$t90 + 2] = chr(($t91 >> 16) & 255); $__hbM[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l2 + 152; $t93 = $l11; if ($t92 + 4 > $__hbN) __oob($t92);
$__hbM[$t92] = chr($t93 & 255); $__hbM[$t92 + 1] = chr(($t93 >> 8) & 255); $__hbM[$t92 + 2] = chr(($t93 >> 16) & 255); $__hbM[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l2 + 148; $t95 = 0; if ($t94 + 1 > $__hbN) __oob($t94);
$__hbM[$t94] = chr($t95 & 255);
$t96 = $l2 + 144; $t97 = $l13; if ($t96 + 4 > $__hbN) __oob($t96);
$__hbM[$t96] = chr($t97 & 255); $__hbM[$t96 + 1] = chr(($t97 >> 8) & 255); $__hbM[$t96 + 2] = chr(($t97 >> 16) & 255); $__hbM[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l2 + 140; $t99 = $l14; if ($t98 + 4 > $__hbN) __oob($t98);
$__hbM[$t98] = chr($t99 & 255); $__hbM[$t98 + 1] = chr(($t99 >> 8) & 255); $__hbM[$t98 + 2] = chr(($t99 >> 16) & 255); $__hbM[$t98 + 3] = chr(($t99 >> 24) & 255);
$t100 = $l2 + 136; $t101 = $l16; if ($t100 + 4 > $__hbN) __oob($t100);
$__hbM[$t100] = chr($t101 & 255); $__hbM[$t100 + 1] = chr(($t101 >> 8) & 255); $__hbM[$t100 + 2] = chr(($t101 >> 16) & 255); $__hbM[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l2 + 132; $t103 = $l17; if ($t102 + 4 > $__hbN) __oob($t102);
$__hbM[$t102] = chr($t103 & 255); $__hbM[$t102 + 1] = chr(($t103 >> 8) & 255); $__hbM[$t102 + 2] = chr(($t103 >> 16) & 255); $__hbM[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l2 + 128; $t105 = $l12; if ($t104 + 1 > $__hbN) __oob($t104);
$__hbM[$t104] = chr($t105 & 255);
$t106 = $l2 + 124; $t107 = $l22; if ($t106 + 4 > $__hbN) __oob($t106);
$__hbM[$t106] = chr($t107 & 255); $__hbM[$t106 + 1] = chr(($t107 >> 8) & 255); $__hbM[$t106 + 2] = chr(($t107 >> 16) & 255); $__hbM[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = $l2 + 120; $t109 = $l4; if ($t108 + 4 > $__hbN) __oob($t108);
$__hbM[$t108] = chr($t109 & 255); $__hbM[$t108 + 1] = chr(($t109 >> 8) & 255); $__hbM[$t108 + 2] = chr(($t109 >> 16) & 255); $__hbM[$t108 + 3] = chr(($t109 >> 24) & 255);
$t110 = $l2 + 116; $t111 = $l23; if ($t110 + 4 > $__hbN) __oob($t110);
$__hbM[$t110] = chr($t111 & 255); $__hbM[$t110 + 1] = chr(($t111 >> 8) & 255); $__hbM[$t110 + 2] = chr(($t111 >> 16) & 255); $__hbM[$t110 + 3] = chr(($t111 >> 24) & 255);
$t112 = $l2 + 112; $t113 = $l24; if ($t112 + 4 > $__hbN) __oob($t112);
$__hbM[$t112] = chr($t113 & 255); $__hbM[$t112 + 1] = chr(($t113 >> 8) & 255); $__hbM[$t112 + 2] = chr(($t113 >> 16) & 255); $__hbM[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l2 + 108; $t115 = $l27; if ($t114 + 4 > $__hbN) __oob($t114);
$__hbM[$t114] = chr($t115 & 255); $__hbM[$t114 + 1] = chr(($t115 >> 8) & 255); $__hbM[$t114 + 2] = chr(($t115 >> 16) & 255); $__hbM[$t114 + 3] = chr(($t115 >> 24) & 255);
$t116 = $l2 + 104; $t117 = $l28; if ($t116 + 4 > $__hbN) __oob($t116);
$__hbM[$t116] = chr($t117 & 255); $__hbM[$t116 + 1] = chr(($t117 >> 8) & 255); $__hbM[$t116 + 2] = chr(($t117 >> 16) & 255); $__hbM[$t116 + 3] = chr(($t117 >> 24) & 255);
$t118 = $l2 + 100; $t119 = $l25; if ($t118 + 4 > $__hbN) __oob($t118);
$__hbM[$t118] = chr($t119 & 255); $__hbM[$t118 + 1] = chr(($t119 >> 8) & 255); $__hbM[$t118 + 2] = chr(($t119 >> 16) & 255); $__hbM[$t118 + 3] = chr(($t119 >> 24) & 255);
$t120 = $l2 + 96; $t121 = $l26; if ($t120 + 4 > $__hbN) __oob($t120);
$__hbM[$t120] = chr($t121 & 255); $__hbM[$t120 + 1] = chr(($t121 >> 8) & 255); $__hbM[$t120 + 2] = chr(($t121 >> 16) & 255); $__hbM[$t120 + 3] = chr(($t121 >> 24) & 255);
f700($l0, ($l2 + 96) & 0xFFFFFFFF);
f2550(($l2 + 16) & 0xFFFFFFFF, $l6);
$t122 = $l2 + 20; if ($t122 + 4 > $__hbN) __oob($t122);
$l4 = unpack('V', $__hbM, $t122)[1];
$t123 = $l2 + 16; if ($t123 + 4 > $__hbN) __oob($t123);
$l29 = unpack('V', $__hbM, $t123)[1];
f2580(($l2 + 8) & 0xFFFFFFFF, $l6);
$t124 = $l2 + 8; if ($t124 + 4 > $__hbN) __oob($t124);
$t125 = $l2 + 12; if ($t125 + 4 > $__hbN) __oob($t125);
f701($l0, $l29, $l4, unpack('V', $__hbM, $t124)[1], unpack('V', $__hbM, $t125)[1]);
$l7 = ($l7 + 4294967208) & 0xFFFFFFFF;
$l5 = ($l5 + 88) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}

function f740($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l4 = ($__hbG0 - 112) & 0xFFFFFFFF;
$__hbG0 = $l4;
$l5 = ($l1 + 8) & 0xFFFFFFFF;
$l6 = 2;
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1 + 8; if ($t0 + 1 > $__hbN) __oob($t0);
$l7 = ord($__hbM[$t0]);
$t1 = ($l7 + 4294967232) & 0xFFFFFFFF;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 3; } elseif ($t1 === 2) { break 4; } else { break 1; }
} while (false);
$t2 = ($l7 === 7);
if ($t2) { break 4; }
break 5;
} while (false);
$t3 = $l1 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$l8 = unpack('V', $__hbM, $t3)[1];
$t4 = $l8 + 16; if ($t4 + 4 > $__hbN) __oob($t4);
$l7 = unpack('V', $__hbM, $t4)[1];
$t5 = ($l7 === 0);
if ($t5) { break 4; }
$t6 = $l8 + 12; if ($t6 + 4 > $__hbN) __oob($t6);
$l9 = unpack('V', $__hbM, $t6)[1];
$t7 = $l8 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
$l10 = unpack('V', $__hbM, $t7)[1];
$t8 = $l8 + 20; if ($t8 + 4 > $__hbN) __oob($t8);
$l8 = unpack('V', $__hbM, $t8)[1];
$l6 = 0;
break 5;
} while (false);
$t9 = $l1 + 12; if ($t9 + 4 > $__hbN) __oob($t9);
$l8 = unpack('V', $__hbM, $t9)[1];
$t10 = $l8 + 32; if ($t10 + 4 > $__hbN) __oob($t10);
$l7 = unpack('V', $__hbM, $t10)[1];
$t11 = ($l7 === 0);
if ($t11) { break 3; }
$t12 = $l8 + 28; if ($t12 + 4 > $__hbN) __oob($t12);
$l9 = unpack('V', $__hbM, $t12)[1];
$t13 = $l8 + 24; if ($t13 + 4 > $__hbN) __oob($t13);
$l10 = unpack('V', $__hbM, $t13)[1];
$t14 = $l8 + 36; if ($t14 + 4 > $__hbN) __oob($t14);
$l8 = unpack('V', $__hbM, $t14)[1];
$l6 = 0;
break 4;
} while (false);
$t15 = $l1 + 12; if ($t15 + 4 > $__hbN) __oob($t15);
$l6 = unpack('V', $__hbM, $t15)[1];
$t16 = $l6 + 12; if ($t16 + 4 > $__hbN) __oob($t16);
$l9 = unpack('V', $__hbM, $t16)[1];
$t17 = $l6 + 8; if ($t17 + 4 > $__hbN) __oob($t17);
$l10 = unpack('V', $__hbM, $t17)[1];
$t18 = $l6 + 20; if ($t18 + 4 > $__hbN) __oob($t18);
$l8 = unpack('V', $__hbM, $t18)[1];
$t19 = $l6 + 16; if ($t19 + 4 > $__hbN) __oob($t19);
$l7 = unpack('V', $__hbM, $t19)[1];
$l6 = 0;
break 3;
} while (false);
$t20 = $l1 + 12; if ($t20 + 4 > $__hbN) __oob($t20);
$l6 = unpack('V', $__hbM, $t20)[1];
$t21 = $l6 + 4; if ($t21 + 4 > $__hbN) __oob($t21);
$l9 = unpack('V', $__hbM, $t21)[1];
$t22 = $l6; if ($t22 + 4 > $__hbN) __oob($t22);
$l10 = unpack('V', $__hbM, $t22)[1];
$t23 = $l6 + 12; if ($t23 + 4 > $__hbN) __oob($t23);
$l8 = unpack('V', $__hbM, $t23)[1];
$t24 = $l6 + 8; if ($t24 + 4 > $__hbN) __oob($t24);
$l7 = unpack('V', $__hbM, $t24)[1];
$l6 = 1;
break 2;
} while (false);
} while (false);
$t25 = $l1; if ($t25 + 8 > $__hbN) __oob($t25);
$l11 = unpack('P', $__hbM, $t25)[1];
f2577(($l4 + 8) & 0xFFFFFFFF, $l5);
$t26 = $l4 + 8; if ($t26 + 8 > $__hbN) __oob($t26);
$l12 = unpack('P', $__hbM, $t26)[1];
$t27 = f2554($l1);
$t28 = $l4 + 108; $t29 = $t27; if ($t28 + 1 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255);
$t30 = $l4 + 104; $t31 = $l8; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l4 + 100; $t33 = $l7; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l4 + 96; $t35 = $l9; if ($t34 + 4 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255); $__hbM[$t34 + 2] = chr(($t35 >> 16) & 255); $__hbM[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l4 + 92; $t37 = $l10; if ($t36 + 4 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255); $__hbM[$t36 + 1] = chr(($t37 >> 8) & 255); $__hbM[$t36 + 2] = chr(($t37 >> 16) & 255); $__hbM[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l4 + 88; $t39 = $l6; if ($t38 + 1 > $__hbN) __oob($t38);
$__hbM[$t38] = chr($t39 & 255);
$t40 = $l4 + 76; $t41 = $l3; if ($t40 + 4 > $__hbN) __oob($t40);
$__hbM[$t40] = chr($t41 & 255); $__hbM[$t40 + 1] = chr(($t41 >> 8) & 255); $__hbM[$t40 + 2] = chr(($t41 >> 16) & 255); $__hbM[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l4 + 72; $t43 = $l2; if ($t42 + 4 > $__hbN) __oob($t42);
$__hbM[$t42] = chr($t43 & 255); $__hbM[$t42 + 1] = chr(($t43 >> 8) & 255); $__hbM[$t42 + 2] = chr(($t43 >> 16) & 255); $__hbM[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l4 + 68; $t45 = 1; if ($t44 + 1 > $__hbN) __oob($t44);
$__hbM[$t44] = chr($t45 & 255);
$t46 = $l4 + 48; $t47 = 3; if ($t46 + 1 > $__hbN) __oob($t46);
$__hbM[$t46] = chr($t47 & 255);
$t48 = $l4 + 40; $t49 = 0; if ($t48 + 4 > $__hbN) __oob($t48);
$__hbM[$t48] = chr($t49 & 255); $__hbM[$t48 + 1] = chr(($t49 >> 8) & 255); $__hbM[$t48 + 2] = chr(($t49 >> 16) & 255); $__hbM[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l4 + 24; $t51 = $l11; if ($t50 + 8 > $__hbN) __oob($t50);
__st64($__hbM, $t50, $t51);
$t52 = $l4 + 16; $t53 = $l12; if ($t52 + 8 > $__hbN) __oob($t52);
__st64($__hbM, $t52, $t53);
f700($l0, ($l4 + 16) & 0xFFFFFFFF);
$t54 = $l0 + 176; $t55 = 1; if ($t54 + 1 > $__hbN) __oob($t54);
$__hbM[$t54] = chr($t55 & 255);
$__hbG0 = ($l4 + 112) & 0xFFFFFFFF;
}

function f741($l0, $l1, $l2) {
global $__hbM, $__hbN;
f2770(($l0 + 40) & 0xFFFFFFFF, $l1);
$t0 = $l0 + 36; $t1 = $l2; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l0 + 32; $t3 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0 + 28; $t5 = $l1; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0 + 24; $t7 = 0; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0 + 16; $t9 = 4; if ($t8 + 8 > $__hbN) __oob($t8);
__st64($__hbM, $t8, $t9);
$t10 = $l0 + 12; $t11 = $l1; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0 + 8; $t13 = 0; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0; $t15 = 4; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
}

