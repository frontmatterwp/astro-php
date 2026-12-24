<?php
namespace AstroValidation;
function f497($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l4 + 12; $t1 = $l2; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
do {
while (true) {
$t2 = ($l1 === $l2);
if ($t2) { break 2; }
$l5 = ($l1 + 16) & 0xFFFFFFFF;
$t3 = $l4 + 8; $t4 = $l5; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = (($l1 + 13) & 0xFFFFFFFF); if ($t5 + 1 > $__hbN) __oob($t5);
$l6 = ord($__hbM[$t5]);
$t6 = ($l6 === 2);
if ($t6) { break 2; }
$t7 = (($l1 + 14) & 0xFFFFFFFF); if ($t7 + 2 > $__hbN) __oob($t7);
$l7 = (ord($__hbM[$t7]) | (ord($__hbM[$t7 + 1]) << 8));
$t8 = $l1 + 5; if ($t8 + 8 > $__hbN) __oob($t8);
$t9 = $l4 + 21; $t10 = unpack('P', $__hbM, $t8)[1]; if ($t9 + 8 > $__hbN) __oob($t9);
__st64($__hbM, $t9, $t10);
$t11 = $l1; if ($t11 + 8 > $__hbN) __oob($t11);
$t12 = $l4 + 16; $t13 = unpack('P', $__hbM, $t11)[1]; if ($t12 + 8 > $__hbN) __oob($t12);
__st64($__hbM, $t12, $t13);
do {
$t14 = $l0 + 4; if ($t14 + 4 > $__hbN) __oob($t14);
$l1 = unpack('V', $__hbM, $t14)[1];
$t15 = $l0 + 8; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = ($l1 !== (unpack('V', $__hbM, $t15)[1]));
if ($t16) { break 1; }
f498($l0, ($l4 + 8) & 0xFFFFFFFF);
} while (false);
$t17 = $l0 + 4; $t18 = ($l1 + 1) & 0xFFFFFFFF; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; if ($t19 + 4 > $__hbN) __oob($t19);
$l1 = ((unpack('V', $__hbM, $t19)[1]) + (($l1 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t20 = $l4 + 16; if ($t20 + 8 > $__hbN) __oob($t20);
$t21 = $l1; $t22 = unpack('P', $__hbM, $t20)[1]; if ($t21 + 8 > $__hbN) __oob($t21);
__st64($__hbM, $t21, $t22);
$t23 = $l4 + 21; if ($t23 + 8 > $__hbN) __oob($t23);
$t24 = $l1 + 5; $t25 = unpack('P', $__hbM, $t23)[1]; if ($t24 + 8 > $__hbN) __oob($t24);
__st64($__hbM, $t24, $t25);
$t26 = $l1 + 14; $t27 = $l7; if ($t26 + 2 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255);
$t28 = $l1 + 13; $t29 = $l6; if ($t28 + 1 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255);
$l1 = $l5;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l4 + 32) & 0xFFFFFFFF;
}

function f498($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
f671($l0, (((((unpack('V', $__hbM, $t0)[1]) - (unpack('V', $__hbM, $t1)[1])) & 0xFFFFFFFF) >> (4 & 31)) + 1) & 0xFFFFFFFF);
}

function f499($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
f2806($l0, ((unpack('V', $__hbM, $t0)[1]) - (unpack('V', $__hbM, $t1)[1])) & 0xFFFFFFFF);
$t2 = $l0 + 4; if ($t2 + 8 > $__hbN) __oob($t2);
$l3 = unpack('P', $__hbM, $t2)[1];
$t3 = $l2 + 4; $t4 = ($l0 + 8) & 0xFFFFFFFF; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l2 + 8; $t6 = __rotl64($l3, 32); if ($t5 + 8 > $__hbN) __oob($t5);
__st64($__hbM, $t5, $t6);
f500($l1, ($l2 + 4) & 0xFFFFFFFF);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f500($l0, $l1) {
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
$l2 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l2;
__copy($__hbM, ($l2 + 8) & 0xFFFFFFFF, $l0, 56);
$l3 = ($l2 + 16) & 0xFFFFFFFF;
$t0 = $l2 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$l0 = ($l3 + (__mul32($l4, 24))) & 0xFFFFFFFF;
$t1 = $l1 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l1 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$l5 = unpack('V', $__hbM, $t2)[1];
$l6 = ((unpack('V', $__hbM, $t1)[1]) + (__mul32($l5, 24))) & 0xFFFFFFFF;
$t3 = $l1; if ($t3 + 4 > $__hbN) __oob($t3);
$l7 = unpack('V', $__hbM, $t3)[1];
$t4 = $l2 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
$l1 = unpack('V', $__hbM, $t4)[1];
do {
while (true) {
$t5 = ($l1 === $l4);
if ($t5) { break 2; }
$t6 = $l0; if ($t6 + 8 > $__hbN) __oob($t6);
$l8 = unpack('P', $__hbM, $t6)[1];
$t7 = $l0 + 8; if ($t7 + 8 > $__hbN) __oob($t7);
$l9 = unpack('P', $__hbM, $t7)[1];
$t8 = $l0 + 16; if ($t8 + 8 > $__hbN) __oob($t8);
$t9 = $l6 + 16; $t10 = unpack('P', $__hbM, $t8)[1]; if ($t9 + 8 > $__hbN) __oob($t9);
__st64($__hbM, $t9, $t10);
$t11 = $l6 + 8; $t12 = $l9; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
$t13 = $l6; $t14 = $l8; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
$l0 = ($l0 + 24) & 0xFFFFFFFF;
$l6 = ($l6 + 24) & 0xFFFFFFFF;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t15 = $l2 + 8; $t16 = $l1; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l7; $t18 = $l5; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
f685($l3, $l1, $l1);
$__hbG0 = ($l2 + 64) & 0xFFFFFFFF;
}

function f501($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
f2806($l0, ((unpack('V', $__hbM, $t0)[1]) - (unpack('V', $__hbM, $t1)[1])) & 0xFFFFFFFF);
$t2 = $l0 + 4; if ($t2 + 8 > $__hbN) __oob($t2);
$l3 = unpack('P', $__hbM, $t2)[1];
$t3 = $l2 + 4; $t4 = ($l0 + 8) & 0xFFFFFFFF; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l2 + 8; $t6 = __rotl64($l3, 32); if ($t5 + 8 > $__hbN) __oob($t5);
__st64($__hbM, $t5, $t6);
f502($l1, ($l2 + 4) & 0xFFFFFFFF);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f502($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$l4 = ((unpack('V', $__hbM, $t0)[1]) + (__mul32($l3, 24))) & 0xFFFFFFFF;
$t2 = $l0; if ($t2 + 4 > $__hbN) __oob($t2);
$l5 = unpack('V', $__hbM, $t2)[1];
$l6 = ((((($l5 << (3 & 31)) & 0xFFFFFFFF) + $l0) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF;
$t3 = $l0 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$l0 = unpack('V', $__hbM, $t3)[1];
$t4 = $l1; if ($t4 + 4 > $__hbN) __oob($t4);
$l1 = unpack('V', $__hbM, $t4)[1];
do {
while (true) {
$t5 = ($l0 === $l5);
if ($t5) { break 2; }
$t6 = (($l6 + 4294967292) & 0xFFFFFFFF); if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l6; if ($t7 + 4 > $__hbN) __oob($t7);
f2781(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t6)[1], unpack('V', $__hbM, $t7)[1]);
$t8 = $l2 + 24; if ($t8 + 8 > $__hbN) __oob($t8);
$t9 = $l4 + 16; $t10 = unpack('P', $__hbM, $t8)[1]; if ($t9 + 8 > $__hbN) __oob($t9);
__st64($__hbM, $t9, $t10);
$t11 = $l2 + 16; if ($t11 + 8 > $__hbN) __oob($t11);
$t12 = $l4 + 8; $t13 = unpack('P', $__hbM, $t11)[1]; if ($t12 + 8 > $__hbN) __oob($t12);
__st64($__hbM, $t12, $t13);
$t14 = $l2 + 8; if ($t14 + 8 > $__hbN) __oob($t14);
$t15 = $l4; $t16 = unpack('P', $__hbM, $t14)[1]; if ($t15 + 8 > $__hbN) __oob($t15);
__st64($__hbM, $t15, $t16);
$l6 = ($l6 + 8) & 0xFFFFFFFF;
$l4 = ($l4 + 24) & 0xFFFFFFFF;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t17 = $l1; $t18 = $l3; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f503($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
while (true) {
f504(($l2 + 12) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) === 4294967294);
if ($t1) { break 2; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l3 = unpack('V', $__hbM, $t2)[1];
$t3 = $l0; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l3 !== (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f505(($l2 + 36) & 0xFFFFFFFF, $l1);
$t5 = $l2 + 36; if ($t5 + 4 > $__hbN) __oob($t5);
$l4 = ((unpack('V', $__hbM, $t5)[1]) + 1) & 0xFFFFFFFF;
f2806($l0, ($l4) ? $l4 : 4294967295);
} while (false);
$t6 = $l0 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
$l4 = ((unpack('V', $__hbM, $t6)[1]) + (__mul32($l3, 24))) & 0xFFFFFFFF;
$t7 = $l2 + 28; if ($t7 + 8 > $__hbN) __oob($t7);
$t8 = $l4 + 16; $t9 = unpack('P', $__hbM, $t7)[1]; if ($t8 + 8 > $__hbN) __oob($t8);
__st64($__hbM, $t8, $t9);
$t10 = $l2 + 20; if ($t10 + 8 > $__hbN) __oob($t10);
$t11 = $l4 + 8; $t12 = unpack('P', $__hbM, $t10)[1]; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
$t13 = $l2 + 12; if ($t13 + 8 > $__hbN) __oob($t13);
$t14 = $l4; $t15 = unpack('P', $__hbM, $t13)[1]; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$t16 = $l0 + 8; $t17 = ($l3 + 1) & 0xFFFFFFFF; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l2 + 48) & 0xFFFFFFFF;
}

function f504($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
do {
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l3 === 0);
if ($t1) { break 1; }
$t2 = $l1 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$l4 = unpack('V', $__hbM, $t2)[1];
do {
while (true) {
$t3 = ($l3 === $l4);
if ($t3) { break 2; }
$l5 = ($l3 + 96) & 0xFFFFFFFF;
$t4 = $l1; $t5 = $l5; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
f2771(($l2 + 20) & 0xFFFFFFFF, ($l3 + 52) & 0xFFFFFFFF);
$l3 = $l5;
$t6 = $l2 + 20; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = ((unpack('V', $__hbM, $t6)[1]) === 0);
if ($t7) { continue 1; }
break;
}
$t8 = $l2 + 28; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = $l2 + 16; $t10 = unpack('V', $__hbM, $t8)[1]; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l2 + 20; if ($t11 + 8 > $__hbN) __oob($t11);
$l6 = unpack('P', $__hbM, $t11)[1];
$t12 = $l2 + 8; $t13 = $l6; if ($t12 + 8 > $__hbN) __oob($t12);
__st64($__hbM, $t12, $t13);
$t14 = ((($l6 & 0xFFFFFFFF)) === 1);
if ($t14) { break 3; }
break 4;
} while (false);
$t15 = $l1; $t16 = 0; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
} while (false);
$t17 = $l1 + 8; if ($t17 + 4 > $__hbN) __oob($t17);
$l3 = unpack('V', $__hbM, $t17)[1];
$t18 = ($l3 === 0);
if ($t18) { break 2; }
$t19 = $l1 + 12; if ($t19 + 4 > $__hbN) __oob($t19);
$l4 = unpack('V', $__hbM, $t19)[1];
while (true) {
$t20 = ($l3 === $l4);
if ($t20) { break 3; }
$l5 = ($l3 + 96) & 0xFFFFFFFF;
$t21 = $l1 + 8; $t22 = $l5; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
f2771(($l2 + 8) & 0xFFFFFFFF, ($l3 + 52) & 0xFFFFFFFF);
$l3 = $l5;
$t23 = $l2 + 8; if ($t23 + 4 > $__hbN) __oob($t23);
$t24 = ((unpack('V', $__hbM, $t23)[1]) !== 1);
if ($t24) { continue 1; }
break;
}
} while (false);
$t25 = $l2 + 12; if ($t25 + 4 > $__hbN) __oob($t25);
$t26 = $l2 + 16; if ($t26 + 4 > $__hbN) __oob($t26);
f2781($l0, unpack('V', $__hbM, $t25)[1], unpack('V', $__hbM, $t26)[1]);
break 2;
} while (false);
$t27 = $l0; $t28 = 4294967294; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
} while (false);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f505($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
do {
do {
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l3 === 0);
if ($t2) { break 1; }
$t3 = $l1 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$l3 = __divu((((unpack('V', $__hbM, $t3)[1]) - $l3) & 0xFFFFFFFF), 96);
$t4 = ($l2 === 0);
if ($t4) { break 2; }
$t5 = $l1 + 12; if ($t5 + 4 > $__hbN) __oob($t5);
$l3 = ((__divu((((unpack('V', $__hbM, $t5)[1]) - $l2) & 0xFFFFFFFF), 96)) + $l3) & 0xFFFFFFFF;
break 2;
} while (false);
do {
$t6 = $l2;
if ($t6) { break 1; }
$l3 = 0;
break 2;
} while (false);
$t7 = $l1 + 12; if ($t7 + 4 > $__hbN) __oob($t7);
$l3 = __divu((((unpack('V', $__hbM, $t7)[1]) - $l2) & 0xFFFFFFFF), 96);
} while (false);
$t8 = $l0 + 8; $t9 = $l3; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0; $t11 = 4294967296; if ($t10 + 8 > $__hbN) __oob($t10);
__st64($__hbM, $t10, $t11);
}

function f506($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__hbM, $__hbN;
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
$l7 = ($l5 + 4294967295) & 0xFFFFFFFF;
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l8 = unpack('V', $__hbM, $t0)[1];
$l9 = ($l8 + 4294967295) & 0xFFFFFFFF;
$l10 = (0 - $l8) & 0xFFFFFFFF;
$t1 = $l1 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l11 = unpack('V', $__hbM, $t1)[1];
$l12 = ($l5 - $l11) & 0xFFFFFFFF;
$t2 = $l1 + 28; if ($t2 + 4 > $__hbN) __oob($t2);
$l13 = unpack('V', $__hbM, $t2)[1];
$t3 = $l1; if ($t3 + 8 > $__hbN) __oob($t3);
$l21 = unpack('P', $__hbM, $t3)[1];
$t4 = $l1 + 20; if ($t4 + 4 > $__hbN) __oob($t4);
$l14 = unpack('V', $__hbM, $t4)[1];
while (true) {
$l15 = ($l6) ? 0 : $l13;
$l16 = ($l6) ? $l8 : ((($l8 > $l13)) ? $l8 : $l13);
$l17 = (($l16 > $l5)) ? $l16 : $l5;
do {
do {
do {
do {
while (true) {
do {
$l13 = ($l7 + $l14) & 0xFFFFFFFF;
$t5 = ($l13 < $l3);
if ($t5) { break 1; }
$t6 = $l1 + 20; $t7 = $l3; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$l13 = 0;
break 6;
} while (false);
do {
do {
$t8 = (($l2 + $l13) & 0xFFFFFFFF); if ($t8 + 1 > $__hbN) __oob($t8);
$t9 = (((__shru64($l21, (ord($__hbM[$t8])))) & 1) === 0);
if ($t9) { break 1; }
$l18 = ($l2 + $l14) & 0xFFFFFFFF;
$l13 = $l16;
break 2;
} while (false);
$l14 = ($l14 + $l5) & 0xFFFFFFFF;
$t10 = $l1 + 20; $t11 = $l14; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l6;
if ($t12) { continue 2; }
break 4;
} while (false);
do {
do {
while (true) {
$t13 = ($l17 === $l13);
if ($t13) { break 2; }
$l19 = ($l18 + $l13) & 0xFFFFFFFF;
$l20 = ($l4 + $l13) & 0xFFFFFFFF;
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$t14 = $l20; if ($t14 + 1 > $__hbN) __oob($t14);
$t15 = $l19; if ($t15 + 1 > $__hbN) __oob($t15);
$t16 = ((ord($__hbM[$t14])) !== (ord($__hbM[$t15])));
if ($t16) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l13 = $l9;
while (true) {
do {
$t17 = ($l15 < (($l13 + 1) & 0xFFFFFFFF));
if ($t17) { break 1; }
$l13 = ($l14 + $l5) & 0xFFFFFFFF;
$t18 = $l1 + 20; $t19 = $l13; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
do {
$t20 = $l6;
if ($t20) { break 1; }
$t21 = $l1 + 28; $t22 = 0; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
} while (false);
$t23 = $l0 + 8; $t24 = $l13; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l0 + 4; $t26 = $l14; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$l13 = 1;
break 8;
} while (false);
$t27 = ($l13 >= $l5);
if ($t27) { break 4; }
$l19 = ($l18 + $l13) & 0xFFFFFFFF;
$l20 = ($l4 + $l13) & 0xFFFFFFFF;
$l13 = ($l13 + 4294967295) & 0xFFFFFFFF;
$t28 = $l20; if ($t28 + 1 > $__hbN) __oob($t28);
$t29 = $l19; if ($t29 + 1 > $__hbN) __oob($t29);
$t30 = ((ord($__hbM[$t28])) === (ord($__hbM[$t29])));
if ($t30) { continue 1; }
break;
}
$l14 = ($l11 + $l14) & 0xFFFFFFFF;
$t31 = $l1 + 20; $t32 = $l14; if ($t31 + 4 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255); $__hbM[$t31 + 1] = chr(($t32 >> 8) & 255); $__hbM[$t31 + 2] = chr(($t32 >> 16) & 255); $__hbM[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l6;
if ($t33) { continue 2; }
$l13 = $l12;
break 5;
} while (false);
$l19 = ($l10 + $l14) & 0xFFFFFFFF;
$l14 = ($l19 + $l13) & 0xFFFFFFFF;
$t34 = $l1 + 20; $t35 = $l14; if ($t34 + 4 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255); $__hbM[$t34 + 2] = chr(($t35 >> 16) & 255); $__hbM[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l6;
if ($t36) { continue 1; }
break;
}
$l14 = ($l19 + $l13) & 0xFFFFFFFF;
break 2;
} while (false);
f2967($l13, $l5, 1067704);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l13 = 0;
} while (false);
$t37 = $l1 + 28; $t38 = $l13; if ($t37 + 4 > $__hbN) __oob($t37);
$__hbM[$t37] = chr($t38 & 255); $__hbM[$t37 + 1] = chr(($t38 >> 8) & 255); $__hbM[$t37 + 2] = chr(($t38 >> 16) & 255); $__hbM[$t37 + 3] = chr(($t38 >> 24) & 255);
continue 2;
} while (false);
break;
}
$t39 = $l0; $t40 = $l13; if ($t39 + 4 > $__hbN) __oob($t39);
$__hbM[$t39] = chr($t40 & 255); $__hbM[$t39 + 1] = chr(($t40 >> 8) & 255); $__hbM[$t39 + 2] = chr(($t40 >> 16) & 255); $__hbM[$t39 + 3] = chr(($t40 >> 24) & 255);
}

function f507($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = f2872($l0);
$t1 = $l2 + 12; $t2 = $t0; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l1; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l1 + 4; if ($t4 + 4 > $__hbN) __oob($t4);
f508(unpack('V', $__hbM, $t3)[1], unpack('V', $__hbM, $t4)[1], ($l2 + 12) & 0xFFFFFFFF);
$t5 = $l2 + 12; if ($t5 + 4 > $__hbN) __oob($t5);
$l1 = unpack('V', $__hbM, $t5)[1];
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return ($l1 ^ (__rotl32($l1, 15)));
}

function f508($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
do {
do {
do {
do {
do {
$t0 = ($l1 < 17);
if ($t0) { break 1; }
$l4 = (($l1 + 4294967295) & 0xFFFFFFFF) & 2147483632;
$l7 = 2611923443488327891;
$l8 = 1376283091369227076;
$l5 = 0;
do {
while (true) {
$l9 = $l8;
$t1 = ($l4 === $l5);
if ($t1) { break 2; }
$l6 = ($l0 + $l5) & 0xFFFFFFFF;
$t2 = (($l6 + 8) & 0xFFFFFFFF); if ($t2 + 8 > $__hbN) __oob($t2);
$l8 = (unpack('P', $__hbM, $t2)[1]) ^ -6626703657320631856;
$t3 = $l6; if ($t3 + 8 > $__hbN) __oob($t3);
$l7 = (unpack('P', $__hbM, $t3)[1]) ^ $l7;
$l8 = (__rotl64((__mul64(($l8 & 4294967295), (__shru64($l7, 32)))), 32)) ^ (__mul64((__shru64($l8, 32)), ($l7 & 4294967295)));
$l5 = ($l5 + 16) & 0xFFFFFFFF;
$l7 = $l9;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f678(($l3 + 16) & 0xFFFFFFFF, ($l1 + 4294967280) & 0xFFFFFFFF, $l0, $l1, 1068452);
$t4 = $l3 + 20; if ($t4 + 4 > $__hbN) __oob($t4);
$l5 = unpack('V', $__hbM, $t4)[1];
$t5 = ($l5 <= 7);
if ($t5) { break 3; }
$t6 = ($l5 <= 15);
if ($t6) { break 4; }
$t7 = $l3 + 16; if ($t7 + 4 > $__hbN) __oob($t7);
$l5 = unpack('V', $__hbM, $t7)[1];
$t8 = $l5 + 8; if ($t8 + 8 > $__hbN) __oob($t8);
$l8 = (unpack('P', $__hbM, $t8)[1]) ^ $l9;
$t9 = $l5; if ($t9 + 8 > $__hbN) __oob($t9);
$l7 = (unpack('P', $__hbM, $t9)[1]) ^ $l7;
break 2;
} while (false);
do {
do {
do {
$t10 = ($l1 > 7);
if ($t10) { break 1; }
$t11 = ($l1 > 3);
if ($t11) { break 2; }
$t12 = $l1;
if ($t12) { break 3; }
$l7 = 2611923443488327891;
$l8 = 1376283091369227076;
break 4;
} while (false);
$t13 = $l0; if ($t13 + 8 > $__hbN) __oob($t13);
$l8 = unpack('P', $__hbM, $t13)[1];
f678($l3, ($l1 + 4294967288) & 0xFFFFFFFF, $l0, $l1, 1068532);
$t14 = $l3 + 4; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = ((unpack('V', $__hbM, $t14)[1]) !== 8);
if ($t15) { break 6; }
$l7 = $l8 ^ 2611923443488327891;
$t16 = $l3; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = (unpack('V', $__hbM, $t16)[1]); if ($t17 + 8 > $__hbN) __oob($t17);
$l8 = (unpack('P', $__hbM, $t17)[1]) ^ 1376283091369227076;
break 3;
} while (false);
$t18 = $l0; if ($t18 + 4 > $__hbN) __oob($t18);
$l8 = unpack('V', $__hbM, $t18)[1];
f678(($l3 + 8) & 0xFFFFFFFF, ($l1 + 4294967292) & 0xFFFFFFFF, $l0, $l1, 1068500);
$t19 = $l3 + 12; if ($t19 + 4 > $__hbN) __oob($t19);
$t20 = ((unpack('V', $__hbM, $t19)[1]) !== 4);
if ($t20) { break 6; }
$l7 = $l8 ^ 2611923443488327891;
$t21 = $l3 + 8; if ($t21 + 4 > $__hbN) __oob($t21);
$t22 = (unpack('V', $__hbM, $t21)[1]); if ($t22 + 4 > $__hbN) __oob($t22);
$l8 = (unpack('V', $__hbM, $t22)[1]) ^ 1376283091369227076;
break 2;
} while (false);
$t23 = (((($l0 + $l1) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF); if ($t23 + 1 > $__hbN) __oob($t23);
$t24 = (($l0 + ($l1 >> (1 & 31))) & 0xFFFFFFFF); if ($t24 + 1 > $__hbN) __oob($t24);
$l8 = (((ord($__hbM[$t23])) << (8 & 63)) | (ord($__hbM[$t24]))) ^ 1376283091369227076;
$t25 = $l0; if ($t25 + 1 > $__hbN) __oob($t25);
$l7 = (ord($__hbM[$t25])) ^ 2611923443488327891;
} while (false);
$t26 = $l2; if ($t26 + 4 > $__hbN) __oob($t26);
$l8 = ((__mul64(($l7 & 4294967295), (__shru64($l8, 32)))) ^ $l1) ^ (__rotl64((__mul64((__shru64($l7, 32)), ($l8 & 4294967295))), 32));
$t27 = $l2; $t28 = ((__mul32((((__mul32((((unpack('V', $__hbM, $t26)[1]) + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF), 2480367069)) + (((__shru64($l8, 32)) & 0xFFFFFFFF))) & 0xFFFFFFFF), 264118473)) + 1133410083) & 0xFFFFFFFF; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$__hbG0 = ($l3 + 32) & 0xFFFFFFFF;
return;
} while (false);
f2958(0, 8, $l5, 1068468);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2958(8, 16, $l5, 1068484);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2990(1068856, 43, ($l3 + 31) & 0xFFFFFFFF, 1068840, 1068548);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2990(1068856, 43, ($l3 + 31) & 0xFFFFFFFF, 1068840, 1068516);
throw new \RuntimeException('wasm trap: unreachable');
}

function f509($l0, $l1, $l2, $l3) {
$t0 = f447($l2, $l3);
$t1 = f446($t0, $l0, $l1);
return $t1;
}

function f510($l0, $l1) {
$t0 = f2632($l1);
$t1 = f446($t0, $l0, 4);
return $t1;
}

function f511($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l2 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = $l2 + 8; $t3 = ($l3 + 1) & 0xFFFFFFFF; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l2 + 8; $t5 = ($l3 + 2) & 0xFFFFFFFF; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l3 + 1; if ($t6 + 1 > $__hbN) __oob($t6);
$l4 = ord($__hbM[$t6]);
$t7 = $l2 + 8; $t8 = ($l3 + 3) & 0xFFFFFFFF; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
do {
$t9 = $l0 + 4; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = (unpack('V', $__hbM, $t9)[1]) + 11; if ($t10 + 1 > $__hbN) __oob($t10);
$t11 = ((ord($__hbM[$t10])) !== 1);
if ($t11) { break 1; }
$t12 = $l3 + 2; if ($t12 + 1 > $__hbN) __oob($t12);
$t13 = (((((ord($__hbM[$t12])) << (8 & 31)) & 0xFFFFFFFF) | $l4) !== 48575);
if ($t13) { break 1; }
$t14 = $l0 + 8; if ($t14 + 4 > $__hbN) __oob($t14);
$l4 = unpack('V', $__hbM, $t14)[1];
$t15 = $l4; if ($t15 + 4 > $__hbN) __oob($t15);
f512(($l1 + 8) & 0xFFFFFFFF, $l2, unpack('V', $__hbM, $t15)[1]);
$t16 = $l1 + 8; if ($t16 + 4 > $__hbN) __oob($t16);
$l5 = unpack('V', $__hbM, $t16)[1];
do {
$t17 = $l0 + 12; if ($t17 + 4 > $__hbN) __oob($t17);
$l3 = unpack('V', $__hbM, $t17)[1];
$t18 = $l3 + 8; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = $l3 + 4; if ($t19 + 4 > $__hbN) __oob($t19);
$l6 = unpack('V', $__hbM, $t19)[1];
$t20 = $l1 + 12; if ($t20 + 4 > $__hbN) __oob($t20);
$l0 = unpack('V', $__hbM, $t20)[1];
$t21 = ((((unpack('V', $__hbM, $t18)[1]) - $l6) & 0xFFFFFFFF) >= $l0);
if ($t21) { break 1; }
f2851($l3, $l0);
$t22 = $l3 + 4; if ($t22 + 4 > $__hbN) __oob($t22);
$l6 = unpack('V', $__hbM, $t22)[1];
} while (false);
do {
$t23 = ($l0 === 0);
if ($t23) { break 1; }
__copy($__hbM, $l6, $l5, $l0);
} while (false);
$t24 = $l3 + 4; if ($t24 + 4 > $__hbN) __oob($t24);
$l0 = ((unpack('V', $__hbM, $t24)[1]) + $l0) & 0xFFFFFFFF;
$t25 = $l3 + 4; $t26 = $l0; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
do {
$t27 = $l3 + 8; if ($t27 + 4 > $__hbN) __oob($t27);
$t28 = ((((unpack('V', $__hbM, $t27)[1]) - $l0) & 0xFFFFFFFF) > 3);
if ($t28) { break 1; }
f2851($l3, 4);
$t29 = $l3 + 4; if ($t29 + 4 > $__hbN) __oob($t29);
$l0 = unpack('V', $__hbM, $t29)[1];
} while (false);
$t30 = $l0; $t31 = 1684432486; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l3 + 4; if ($t32 + 4 > $__hbN) __oob($t32);
$t33 = $l3 + 4; $t34 = ((unpack('V', $__hbM, $t32)[1]) + 4) & 0xFFFFFFFF; if ($t33 + 4 > $__hbN) __oob($t33);
$__hbM[$t33] = chr($t34 & 255); $__hbM[$t33 + 1] = chr(($t34 >> 8) & 255); $__hbM[$t33 + 2] = chr(($t34 >> 16) & 255); $__hbM[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l2 + 8; if ($t35 + 4 > $__hbN) __oob($t35);
$t36 = $l4; $t37 = unpack('V', $__hbM, $t35)[1]; if ($t36 + 4 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255); $__hbM[$t36 + 1] = chr(($t37 >> 8) & 255); $__hbM[$t36 + 2] = chr(($t37 >> 16) & 255); $__hbM[$t36 + 3] = chr(($t37 >> 24) & 255);
} while (false);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
}

function f512($l0, $l1, $l2) {
global $__hbM, $__hbN;
do {
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$t1 = (__s32((($l2 - $l1) & 0xFFFFFFFF)) < __s32(1));
if ($t1) { break 1; }
f2953(1070452, 40, 1070492);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = $l0; $t3 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0 + 4; $t5 = ($l1 - $l2) & 0xFFFFFFFF; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
}

function f513($l0, $l1) {
global $__hbM, $__hbN;
$t0 = f514($l1);
$t1 = $l1 + 64; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l1 + 56; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l1 + 48; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = f515(unpack('V', $__hbM, $t1)[1], ((unpack('V', $__hbM, $t2)[1]) - (unpack('V', $__hbM, $t3)[1])) & 0xFFFFFFFF);
f306(($l1 + 152) & 0xFFFFFFFF, $t4);
return 1;
}

function f514($l0) {
do {
$t0 = f758(($l0 + 48) & 0xFFFFFFFF);
$l0 = $t0;
$t1 = ($l0 !== 4294967295);
if ($t1) { break 1; }
f2988(1068808);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l0;
}

function f515($l0, $l1) {
$t0 = f447(1074397, 19);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f516($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l0 + 56; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 48; if ($t1 + 4 > $__hbN) __oob($t1);
f2786(($l1 + 8) & 0xFFFFFFFF, ((unpack('V', $__hbM, $t0)[1]) - (unpack('V', $__hbM, $t1)[1])) & 0xFFFFFFFF);
$t2 = $l1 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l1 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = f517(unpack('V', $__hbM, $t2)[1], unpack('V', $__hbM, $t3)[1]);
f306(($l0 + 152) & 0xFFFFFFFF, $t4);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
return 1;
}

function f517($l0, $l1) {
$t0 = f447(1072369, 22);
$t1 = f2628($t0, $l0, $l1);
return $t1;
}

function f518($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f519(($l2 + 8) & 0xFFFFFFFF, $l1, ((unpack('V', $__hbM, $t0)[1]) + 4294967295) & 0xFFFFFFFF, 0);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return 166;
}

function f519($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l4;
f512(($l4 + 8) & 0xFFFFFFFF, ($l1 + 48) & 0xFFFFFFFF, $l2);
$t0 = $l4 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
$t1 = $l4 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$l6 = ($l2 << (1 & 31)) & 0xFFFFFFFF;
$t2 = $l1 + 216; if ($t2 + 4 > $__hbN) __oob($t2);
f531(($l4 + 16) & 0xFFFFFFFF, (($l6 > 16)) ? $l6 : 16, unpack('V', $__hbM, $t2)[1]);
do {
$t3 = $l4 + 24; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l4 + 20; if ($t4 + 4 > $__hbN) __oob($t4);
$l6 = unpack('V', $__hbM, $t4)[1];
$t5 = ((((unpack('V', $__hbM, $t3)[1]) - $l6) & 0xFFFFFFFF) >= $l2);
if ($t5) { break 1; }
f2851(($l4 + 16) & 0xFFFFFFFF, $l2);
$t6 = $l4 + 20; if ($t6 + 4 > $__hbN) __oob($t6);
$l6 = unpack('V', $__hbM, $t6)[1];
} while (false);
do {
$t7 = ($l2 === 0);
if ($t7) { break 1; }
__copy($__hbM, $l6, $l5, $l2);
} while (false);
$t8 = $l4 + 20; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = $l4 + 20; $t10 = ((unpack('V', $__hbM, $t8)[1]) + $l2) & 0xFFFFFFFF; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l4 + 24; if ($t11 + 8 > $__hbN) __oob($t11);
$t12 = $l4 + 40; $t13 = unpack('P', $__hbM, $t11)[1]; if ($t12 + 8 > $__hbN) __oob($t12);
__st64($__hbM, $t12, $t13);
$t14 = $l4 + 16; if ($t14 + 8 > $__hbN) __oob($t14);
$t15 = $l4 + 32; $t16 = unpack('P', $__hbM, $t14)[1]; if ($t15 + 8 > $__hbN) __oob($t15);
__st64($__hbM, $t15, $t16);
f1243($l4, $l1, ($l4 + 32) & 0xFFFFFFFF, $l3);
$t17 = $l4; if ($t17 + 8 > $__hbN) __oob($t17);
$t18 = $l0; $t19 = unpack('P', $__hbM, $t17)[1]; if ($t18 + 8 > $__hbN) __oob($t18);
__st64($__hbM, $t18, $t19);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f520($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
$l4 = ($l1 + 48) & 0xFFFFFFFF;
$t0 = f529($l4);
$l5 = $t0;
$t1 = ($l5 === 4294967295);
if ($t1) { break 1; }
do {
do {
$t2 = f1245($l5);
$t3 = $t2;
if ($t3) { break 1; }
f512(($l3 + 8) & 0xFFFFFFFF, $l4, $l2);
$t4 = $l3 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
$l1 = unpack('V', $__hbM, $t4)[1];
$t5 = $l3 + 8; if ($t5 + 4 > $__hbN) __oob($t5);
$l2 = unpack('V', $__hbM, $t5)[1];
break 2;
} while (false);
$t6 = f514($l1);
f1246($l3, $l1, $l2);
$t7 = $l3 + 4; if ($t7 + 4 > $__hbN) __oob($t7);
$l1 = unpack('V', $__hbM, $t7)[1];
$t8 = $l3; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
} while (false);
$t9 = $l0; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0 + 4; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
return;
} while (false);
f2988(1069628);
throw new \RuntimeException('wasm trap: unreachable');
}

function f521($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
f520(($l3 + 8) & 0xFFFFFFFF, $l2, ((unpack('V', $__hbM, $t0)[1]) + 4294967295) & 0xFFFFFFFF);
$t1 = $l3 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l3 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
f522($l3, unpack('V', $__hbM, $t1)[1], unpack('V', $__hbM, $t2)[1], 1, 1068332);
$t3 = $l3 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$l1 = unpack('V', $__hbM, $t3)[1];
$t4 = $l3; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l0; $t6 = unpack('V', $__hbM, $t4)[1]; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0 + 4; $t8 = $l1; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f522($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l6 = 0;
$l5 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l5;
f746(($l5 + 8) & 0xFFFFFFFF, $l3, $l1, $l2);
do {
$t0 = $l5 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l6 = unpack('V', $__hbM, $t0)[1];
$t1 = $l6;
if ($t1) { break 1; }
f2984($l1, $l2, $l3, $l2, $l4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = $l5 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = unpack('V', $__hbM, $t2)[1];
$t3 = $l0; $t4 = $l6; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 4; $t6 = $l2; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$__hbG0 = ($l5 + 16) & 0xFFFFFFFF;
}

function f523($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
f519(($l3 + 8) & 0xFFFFFFFF, $l2, ((unpack('V', $__hbM, $t0)[1]) + 4294967295) & 0xFFFFFFFF, 0);
$t1 = $l3 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l3 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
f522($l3, unpack('V', $__hbM, $t1)[1], unpack('V', $__hbM, $t2)[1], 1, 1068348);
$t3 = $l3 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$l1 = unpack('V', $__hbM, $t3)[1];
$t4 = $l3; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l0; $t6 = unpack('V', $__hbM, $t4)[1]; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0 + 4; $t8 = $l1; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f524($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l2; if ($t0 + 4 > $__hbN) __oob($t0);
f519(($l3 + 8) & 0xFFFFFFFF, $l1, unpack('V', $__hbM, $t0)[1], 0);
$t1 = $l3 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$t2 = $l3 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l0; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 4; $t6 = $l2; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f525($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l1 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l0 + 216; if ($t0 + 4 > $__hbN) __oob($t0);
f531(($l1 + 16) & 0xFFFFFFFF, 16, unpack('V', $__hbM, $t0)[1]);
f1243(($l1 + 8) & 0xFFFFFFFF, $l0, ($l1 + 16) & 0xFFFFFFFF, 1);
$t1 = $l1 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l1 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = f1078(unpack('V', $__hbM, $t1)[1], unpack('V', $__hbM, $t2)[1]);
$l0 = $t3;
$__hbG0 = ($l1 + 32) & 0xFFFFFFFF;
return $l0 & 255;
}

function f526($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l0 + 56; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 48; if ($t1 + 4 > $__hbN) __oob($t1);
f2786(($l2 + 8) & 0xFFFFFFFF, ((unpack('V', $__hbM, $t0)[1]) - (unpack('V', $__hbM, $t1)[1])) & 0xFFFFFFFF);
$t2 = $l2 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l2 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l1; if ($t4 + 1 > $__hbN) __oob($t4);
$t5 = ($l0 + 152) & 0xFFFFFFFF;
$l0 = ord($__hbM[$t4]);
$t6 = $l0;
$l0 = (int)(($l0 === 125));
$t7 = f527(unpack('V', $__hbM, $t2)[1], unpack('V', $__hbM, $t3)[1], $t6, ($l0) ? 1068364 : 1068370, ($l0) ? 6 : 2);
f306($t5, $t7);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return 0;
}

function f527($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l5 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l5;
$t0 = $l5 + 16; $t1 = $l4; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l5 + 12; $t3 = $l3; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l5 + 8; $t5 = $l2; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l5 + 44; $t7 = 14; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l5 + 36; $t9 = 20; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l5 + 40; $t11 = ($l5 + 12) & 0xFFFFFFFF; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l5 + 32; $t13 = ($l5 + 8) & 0xFFFFFFFF; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
f743(($l5 + 20) & 0xFFFFFFFF, 1062865, ($l5 + 32) & 0xFFFFFFFF);
$t14 = f2632(($l5 + 20) & 0xFFFFFFFF);
$t15 = f2628($t14, $l0, $l1);
$l4 = $t15;
$__hbG0 = ($l5 + 48) & 0xFFFFFFFF;
return $l4;
}

function f528($l0) {
$l1 = 0;
$l2 = 0;
$l1 = ($l0 + 48) & 0xFFFFFFFF;
while (true) {
do {
$t0 = f529($l1);
$l2 = $t0;
$t1 = ($l2 === 45);
if ($t1) { break 1; }
do {
$t2 = ($l2 === 4294967295);
if ($t2) { break 1; }
$t3 = f403($l2);
$t4 = $t3;
if ($t4) { break 2; }
} while (false);
return;
} while (false);
$t5 = f514($l0);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}

function f529($l0) {
global $__hbM, $__hbN;
$l1 = 0;
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l1 !== (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
$s0 = 4294967295;
return $s0;
} while (false);
do {
$t3 = $l1; if ($t3 + 1 > $__hbN) __oob($t3);
$l1 = __s8_32(ord($__hbM[$t3]));
$t4 = (__s32($l1) > __s32(4294967295));
if ($t4) { break 1; }
$t5 = f1266($l0);
$l1 = $t5;
} while (false);
return $l1;
}

function f530($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l2;
$l3 = ($l0 + 48) & 0xFFFFFFFF;
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
f512(($l2 + 16) & 0xFFFFFFFF, $l3, unpack('V', $__hbM, $t0)[1]);
$t1 = $l2 + 16; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = unpack('V', $__hbM, $t1)[1];
$t2 = $l2 + 20; if ($t2 + 4 > $__hbN) __oob($t2);
$l1 = unpack('V', $__hbM, $t2)[1];
$l5 = ($l1 << (1 & 31)) & 0xFFFFFFFF;
$t3 = $l0 + 216; if ($t3 + 4 > $__hbN) __oob($t3);
f531(($l2 + 24) & 0xFFFFFFFF, (($l5 > 16)) ? $l5 : 16, unpack('V', $__hbM, $t3)[1]);
do {
$t4 = $l2 + 32; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l2 + 28; if ($t5 + 4 > $__hbN) __oob($t5);
$l5 = unpack('V', $__hbM, $t5)[1];
$t6 = ((((unpack('V', $__hbM, $t4)[1]) - $l5) & 0xFFFFFFFF) >= $l1);
if ($t6) { break 1; }
f2851(($l2 + 24) & 0xFFFFFFFF, $l1);
$t7 = $l2 + 28; if ($t7 + 4 > $__hbN) __oob($t7);
$l5 = unpack('V', $__hbM, $t7)[1];
} while (false);
do {
$t8 = ($l1 === 0);
if ($t8) { break 1; }
__copy($__hbM, $l5, $l4, $l1);
} while (false);
$t9 = $l2 + 28; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = $l2 + 28; $t11 = ((unpack('V', $__hbM, $t9)[1]) + $l1) & 0xFFFFFFFF; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$l6 = ($l0 + 64) & 0xFFFFFFFF;
$l7 = ($l0 + 152) & 0xFFFFFFFF;
do {
do {
while (true) {
$t12 = $l0 + 48; if ($t12 + 4 > $__hbN) __oob($t12);
$l1 = unpack('V', $__hbM, $t12)[1];
$t13 = $l0 + 56; if ($t13 + 4 > $__hbN) __oob($t13);
$l5 = unpack('V', $__hbM, $t13)[1];
$t14 = f514($l0);
$t15 = $l2 + 43; $t16 = 1; if ($t15 + 1 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255);
f532($l0, ($l2 + 24) & 0xFFFFFFFF, 0, ($l2 + 43) & 0xFFFFFFFF);
do {
$t17 = $l2 + 43; if ($t17 + 1 > $__hbN) __oob($t17);
$t18 = ord($__hbM[$t17]);
if ($t18) { break 1; }
$t19 = $l0 + 56; if ($t19 + 4 > $__hbN) __oob($t19);
$t20 = $l0 + 48; if ($t20 + 4 > $__hbN) __oob($t20);
$t21 = f533(($l5 - $l1) & 0xFFFFFFFF, ((unpack('V', $__hbM, $t19)[1]) - (unpack('V', $__hbM, $t20)[1])) & 0xFFFFFFFF);
f306($l7, $t21);
} while (false);
$t22 = $l0 + 56; if ($t22 + 4 > $__hbN) __oob($t22);
$l1 = unpack('V', $__hbM, $t22)[1];
$t23 = $l2 + 44; $t24 = $l1; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
do {
while (true) {
$t25 = $l0 + 52; if ($t25 + 4 > $__hbN) __oob($t25);
$t26 = ($l1 === (unpack('V', $__hbM, $t25)[1]));
if ($t26) { break 2; }
do {
$t27 = $l1; if ($t27 + 1 > $__hbN) __oob($t27);
$l5 = ord($__hbM[$t27]);
$t28 = $l5 + 1085824; if ($t28 + 1 > $__hbN) __oob($t28);
$t29 = ord($__hbM[$t28]);
if ($t29) { break 1; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t30 = $l0 + 56; $t31 = $l1; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
continue 2;
} while (false);
do {
do {
do {
$t32 = ($l5 === 34);
if ($t32) { break 1; }
$t33 = ($l5 === 92);
if ($t33) { break 2; }
$t34 = ($l5 === 239);
if ($t34) { break 3; }
$t35 = f513($l2, $l0);
break 7;
} while (false);
$t36 = $l2 + 44; if ($t36 + 4 > $__hbN) __oob($t36);
f512($l2, $l3, unpack('V', $__hbM, $t36)[1]);
$t37 = $l2; if ($t37 + 4 > $__hbN) __oob($t37);
$l3 = unpack('V', $__hbM, $t37)[1];
do {
$t38 = $l2 + 32; if ($t38 + 4 > $__hbN) __oob($t38);
$t39 = $l2 + 28; if ($t39 + 4 > $__hbN) __oob($t39);
$l5 = unpack('V', $__hbM, $t39)[1];
$t40 = $l2 + 4; if ($t40 + 4 > $__hbN) __oob($t40);
$l1 = unpack('V', $__hbM, $t40)[1];
$t41 = ((((unpack('V', $__hbM, $t38)[1]) - $l5) & 0xFFFFFFFF) >= $l1);
if ($t41) { break 1; }
f2851(($l2 + 24) & 0xFFFFFFFF, $l1);
$t42 = $l2 + 28; if ($t42 + 4 > $__hbN) __oob($t42);
$l5 = unpack('V', $__hbM, $t42)[1];
} while (false);
do {
$t43 = ($l1 === 0);
if ($t43) { break 1; }
__copy($__hbM, $l5, $l3, $l1);
} while (false);
$t44 = $l0 + 56; if ($t44 + 4 > $__hbN) __oob($t44);
$t45 = $l0 + 56; $t46 = ((unpack('V', $__hbM, $t44)[1]) + 1) & 0xFFFFFFFF; if ($t45 + 4 > $__hbN) __oob($t45);
$__hbM[$t45] = chr($t46 & 255); $__hbM[$t45 + 1] = chr(($t46 >> 8) & 255); $__hbM[$t45 + 2] = chr(($t46 >> 16) & 255); $__hbM[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l2 + 28; if ($t47 + 4 > $__hbN) __oob($t47);
$l1 = ((unpack('V', $__hbM, $t47)[1]) + $l1) & 0xFFFFFFFF;
$t48 = $l2 + 28; $t49 = $l1; if ($t48 + 4 > $__hbN) __oob($t48);
$__hbM[$t48] = chr($t49 & 255); $__hbM[$t48 + 1] = chr(($t49 >> 8) & 255); $__hbM[$t48 + 2] = chr(($t49 >> 16) & 255); $__hbM[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l2 + 24; if ($t50 + 4 > $__hbN) __oob($t50);
$l5 = unpack('V', $__hbM, $t50)[1];
f534($l0, $l5, ($l1 - $l5) & 0xFFFFFFFF);
$l0 = 160;
break 7;
} while (false);
$t51 = $l2 + 44; if ($t51 + 4 > $__hbN) __oob($t51);
f512(($l2 + 8) & 0xFFFFFFFF, $l3, unpack('V', $__hbM, $t51)[1]);
$t52 = $l2 + 8; if ($t52 + 4 > $__hbN) __oob($t52);
$l4 = unpack('V', $__hbM, $t52)[1];
do {
$t53 = $l2 + 32; if ($t53 + 4 > $__hbN) __oob($t53);
$t54 = $l2 + 28; if ($t54 + 4 > $__hbN) __oob($t54);
$l5 = unpack('V', $__hbM, $t54)[1];
$t55 = $l2 + 12; if ($t55 + 4 > $__hbN) __oob($t55);
$l1 = unpack('V', $__hbM, $t55)[1];
$t56 = ((((unpack('V', $__hbM, $t53)[1]) - $l5) & 0xFFFFFFFF) >= $l1);
if ($t56) { break 1; }
f2851(($l2 + 24) & 0xFFFFFFFF, $l1);
$t57 = $l2 + 28; if ($t57 + 4 > $__hbN) __oob($t57);
$l5 = unpack('V', $__hbM, $t57)[1];
} while (false);
do {
$t58 = ($l1 === 0);
if ($t58) { break 1; }
__copy($__hbM, $l5, $l4, $l1);
} while (false);
$t59 = $l2 + 28; if ($t59 + 4 > $__hbN) __oob($t59);
$t60 = $l2 + 28; $t61 = ((unpack('V', $__hbM, $t59)[1]) + $l1) & 0xFFFFFFFF; if ($t60 + 4 > $__hbN) __oob($t60);
$__hbM[$t60] = chr($t61 & 255); $__hbM[$t60 + 1] = chr(($t61 >> 8) & 255); $__hbM[$t60 + 2] = chr(($t61 >> 16) & 255); $__hbM[$t60 + 3] = chr(($t61 >> 24) & 255);
continue 4;
} while (false);
$t62 = $l2 + 52; $t63 = $l6; if ($t62 + 4 > $__hbN) __oob($t62);
$__hbM[$t62] = chr($t63 & 255); $__hbM[$t62 + 1] = chr(($t63 >> 8) & 255); $__hbM[$t62 + 2] = chr(($t63 >> 16) & 255); $__hbM[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l2 + 48; $t65 = $l3; if ($t64 + 4 > $__hbN) __oob($t64);
$__hbM[$t64] = chr($t65 & 255); $__hbM[$t64 + 1] = chr(($t65 >> 8) & 255); $__hbM[$t64 + 2] = chr(($t65 >> 16) & 255); $__hbM[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l2 + 60; $t67 = ($l2 + 24) & 0xFFFFFFFF; if ($t66 + 4 > $__hbN) __oob($t66);
$__hbM[$t66] = chr($t67 & 255); $__hbM[$t66 + 1] = chr(($t67 >> 8) & 255); $__hbM[$t66 + 2] = chr(($t67 >> 16) & 255); $__hbM[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l2 + 56; $t69 = ($l2 + 44) & 0xFFFFFFFF; if ($t68 + 4 > $__hbN) __oob($t68);
$__hbM[$t68] = chr($t69 & 255); $__hbM[$t68 + 1] = chr(($t69 >> 8) & 255); $__hbM[$t68 + 2] = chr(($t69 >> 16) & 255); $__hbM[$t68 + 3] = chr(($t69 >> 24) & 255);
f511(($l2 + 48) & 0xFFFFFFFF);
$t70 = $l0 + 56; if ($t70 + 4 > $__hbN) __oob($t70);
$l1 = unpack('V', $__hbM, $t70)[1];
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
break;
}
$t71 = $l6; if ($t71 + 4 > $__hbN) __oob($t71);
$t72 = $l3; if ($t72 + 4 > $__hbN) __oob($t72);
$t73 = f515(unpack('V', $__hbM, $t71)[1], ($l1 - (unpack('V', $__hbM, $t72)[1])) & 0xFFFFFFFF);
f306($l7, $t73);
} while (false);
$l0 = 1;
} while (false);
$__hbG0 = ($l2 + 64) & 0xFFFFFFFF;
return $l0;
}

function f531($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
do {
do {
do {
$t0 = $l1;
if ($t0) { break 1; }
$l4 = 1;
$l1 = 1;
break 2;
} while (false);
$t1 = (__s32($l1) <= __s32(4294967295));
if ($t1) { break 2; }
do {
do {
$t2 = $l2 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l5 = unpack('V', $__hbM, $t2)[1];
$t3 = $l5 + 16; if ($t3 + 4 > $__hbN) __oob($t3);
$l4 = unpack('V', $__hbM, $t3)[1];
$t4 = ($l1 > $l4);
if ($t4) { break 1; }
$l4 = ($l4 - $l1) & 0xFFFFFFFF;
$t5 = $l5; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = ($l4 < (unpack('V', $__hbM, $t5)[1]));
if ($t6) { break 1; }
$t7 = $l5 + 16; $t8 = $l4; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
break 2;
} while (false);
$t9 = f2853($l2, 1, $l1);
$l4 = $t9;
$t10 = ($l4 === 0);
if ($t10) { break 4; }
} while (false);
$l1 = ($l4 + $l1) & 0xFFFFFFFF;
} while (false);
$t11 = $l0 + 12; $t12 = $l2; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0 + 8; $t14 = $l1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0 + 4; $t16 = $l4; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0; $t18 = $l4; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
return;
} while (false);
f2990(1068564, 30, ($l3 + 15) & 0xFFFFFFFF, 1068916, 1068596);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
}

