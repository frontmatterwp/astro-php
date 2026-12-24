<?php
namespace AstroValidation;
function f92($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0.0;
$l2 = ($__hbG0 - 80) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
do {
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = unpack('V', $__hbM, $t0)[1];
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } else { break 1; }
} while (false);
$t2 = $l0 + 8; if ($t2 + 8 > $__hbN) __oob($t2);
f151(($l2 + 8) & 0xFFFFFFFF, ($l2 + 32) & 0xFFFFFFFF, unpack('P', $__hbM, $t2)[1]);
$t3 = $l1; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l2 + 8; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l2 + 12; if ($t5 + 4 > $__hbN) __oob($t5);
f199(unpack('V', $__hbM, $t3)[1], unpack('V', $__hbM, $t4)[1], unpack('V', $__hbM, $t5)[1]);
$t6 = $l2 + 72; $t7 = 255; if ($t6 + 1 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255);
$t8 = f0(($l2 + 72) & 0xFFFFFFFF);
$l0 = $t8;
break 3;
} while (false);
$t9 = $l0 + 8; if ($t9 + 8 > $__hbN) __oob($t9);
f150(($l2 + 16) & 0xFFFFFFFF, ($l2 + 32) & 0xFFFFFFFF, unpack('P', $__hbM, $t9)[1]);
$t10 = $l1; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = $l2 + 16; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = $l2 + 20; if ($t12 + 4 > $__hbN) __oob($t12);
f199(unpack('V', $__hbM, $t10)[1], unpack('V', $__hbM, $t11)[1], unpack('V', $__hbM, $t12)[1]);
$t13 = $l2 + 72; $t14 = 255; if ($t13 + 1 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255);
$t15 = f0(($l2 + 72) & 0xFFFFFFFF);
$l0 = $t15;
break 2;
} while (false);
do {
$t16 = $l0 + 8; if ($t16 + 8 > $__hbN) __oob($t16);
$l3 = unpack('e', $__hbM, $t16)[1];
$t17 = __ltu64(-9007199254740993, ((unpack('q', pack('e', $l3))[1]) << (1 & 63)));
if ($t17) { break 1; }
f154(($l2 + 24) & 0xFFFFFFFF, ($l2 + 32) & 0xFFFFFFFF, $l3);
$t18 = $l1; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = $l2 + 24; if ($t19 + 4 > $__hbN) __oob($t19);
$t20 = $l2 + 28; if ($t20 + 4 > $__hbN) __oob($t20);
f199(unpack('V', $__hbM, $t18)[1], unpack('V', $__hbM, $t19)[1], unpack('V', $__hbM, $t20)[1]);
$t21 = $l2 + 72; $t22 = 255; if ($t21 + 1 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255);
$t23 = f0(($l2 + 72) & 0xFFFFFFFF);
$l0 = $t23;
break 2;
} while (false);
f97(($l2 + 32) & 0xFFFFFFFF, $l1);
$t24 = f0(($l2 + 32) & 0xFFFFFFFF);
$l0 = $t24;
} while (false);
$__hbG0 = ($l2 + 80) & 0xFFFFFFFF;
return $l0;
}

function f93($l0, $l1, $l2) {
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
f15(($l3 + 8) & 0xFFFFFFFF, $l0, ($l0 + 4) & 0xFFFFFFFF, $l1, $l2);
$t0 = f0(($l3 + 8) & 0xFFFFFFFF);
$l0 = $t0;
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
return $l0;
}

function f94($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l2 + 16; $t2 = $l3; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l1 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$l4 = unpack('V', $__hbM, $t3)[1];
$l5 = ($l3 + (__mul32($l4, 24))) & 0xFFFFFFFF;
$t4 = $l2 + 20; $t5 = $l5; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
f182(($l2 + 8) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF);
$t6 = $l2 + 12; if ($t6 + 4 > $__hbN) __oob($t6);
$l6 = unpack('V', $__hbM, $t6)[1];
$t7 = $l2 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
$l7 = unpack('V', $__hbM, $t7)[1];
$t8 = $l0; if ($t8 + 4 > $__hbN) __oob($t8);
f199(unpack('V', $__hbM, $t8)[1], 1064687, 1);
$t9 = $l2 + 24; $t10 = 255; if ($t9 + 1 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255);
do {
$t11 = f0(($l2 + 24) & 0xFFFFFFFF);
$l1 = $t11;
$t12 = $l1;
if ($t12) { break 1; }
do {
$l8 = $l7 & ((int)(($l6 === 0)));
$t13 = ($l8 !== 1);
if ($t13) { break 1; }
f123(($l2 + 24) & 0xFFFFFFFF, $l0);
$t14 = f0(($l2 + 24) & 0xFFFFFFFF);
$l1 = $t14;
$t15 = $l1;
if ($t15) { break 2; }
} while (false);
$l6 = __mul32($l4, 24);
$l7 = $l8 ^ 1;
do {
while (true) {
$t16 = ($l6 === 0);
if ($t16) { break 2; }
do {
$t17 = $l7 & 1;
if ($t17) { break 1; }
$t18 = $l0; if ($t18 + 4 > $__hbN) __oob($t18);
f199(unpack('V', $__hbM, $t18)[1], 1064689, 1);
} while (false);
$t19 = $l2 + 24; $t20 = 255; if ($t19 + 1 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255);
$t21 = f0(($l2 + 24) & 0xFFFFFFFF);
$l1 = $t21;
$t22 = $l1;
if ($t22) { break 3; }
$t23 = f91($l3, $l0);
$l1 = $t23;
$t24 = $l1;
if ($t24) { break 3; }
$l3 = ($l3 + 24) & 0xFFFFFFFF;
$t25 = $l2 + 24; $t26 = 255; if ($t25 + 1 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255);
$l6 = ($l6 + 4294967272) & 0xFFFFFFFF;
$l7 = 0;
$l8 = 0;
$t27 = f0(($l2 + 24) & 0xFFFFFFFF);
$l1 = $t27;
$t28 = ($l1 === 0);
if ($t28) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t29 = $l2 + 16; $t30 = $l5; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
$l1 = 0;
$t31 = $l8 & 1;
if ($t31) { break 1; }
f123(($l2 + 24) & 0xFFFFFFFF, $l0);
$t32 = f0(($l2 + 24) & 0xFFFFFFFF);
$l1 = $t32;
} while (false);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
return $l1;
}

function f95($l0, $l1) {
f16($l0, $l1, 1064677, 1);
}

function f96($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
do {
$t1 = $l0 + 4; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ((ord($__hbM[$t1])) === 1);
if ($t2) { break 1; }
$t3 = $l4; if ($t3 + 4 > $__hbN) __oob($t3);
f199(unpack('V', $__hbM, $t3)[1], 1064689, 1);
} while (false);
$t4 = $l3 + 8; $t5 = 255; if ($t4 + 1 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255);
do {
$t6 = f0(($l3 + 8) & 0xFFFFFFFF);
$l5 = $t6;
$t7 = $l5;
if ($t7) { break 1; }
$t8 = $l0 + 4; $t9 = 2; if ($t8 + 1 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255);
$t10 = $l1 + 4; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = $l1 + 8; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = f93($l4, unpack('V', $__hbM, $t10)[1], unpack('V', $__hbM, $t11)[1]);
$l5 = $t12;
$t13 = $l5;
if ($t13) { break 1; }
$t14 = $l3 + 8; $t15 = 255; if ($t14 + 1 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255);
$t16 = f0(($l3 + 8) & 0xFFFFFFFF);
$l5 = $t16;
$t17 = $l5;
if ($t17) { break 1; }
$t18 = $l4; if ($t18 + 4 > $__hbN) __oob($t18);
f199(unpack('V', $__hbM, $t18)[1], 1064690, 1);
$t19 = $l3 + 8; $t20 = 255; if ($t19 + 1 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255);
$t21 = f0(($l3 + 8) & 0xFFFFFFFF);
$l5 = $t21;
$t22 = $l5;
if ($t22) { break 1; }
$t23 = f91($l2, $l4);
$l5 = $t23;
$t24 = $l5;
if ($t24) { break 1; }
$t25 = $l3 + 8; $t26 = 255; if ($t25 + 1 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255);
$t27 = f0(($l3 + 8) & 0xFFFFFFFF);
$l5 = $t27;
} while (false);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
return $l5;
}

function f97($l0, $l1) {
f16($l0, $l1, 1064563, 4);
}

function f98($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1776($l2, $l1);
$t0 = $l2 + 4; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = $l2 + 12; $t2 = ord($__hbM[$t0]); if ($t1 + 1 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255);
$t3 = $l2; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l2 + 8; $t5 = unpack('V', $__hbM, $t3)[1]; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
f1793(($l2 + 8) & 0xFFFFFFFF, 1064516, 4, 1064532);
$t6 = $l0; if ($t6 + 4 > $__hbN) __oob($t6);
$l1 = unpack('V', $__hbM, $t6)[1];
f99(($l2 + 8) & 0xFFFFFFFF, 1064540, 11, ($l1 + 8) & 0xFFFFFFFF);
f2197(($l2 + 8) & 0xFFFFFFFF, 1064551, 4, ($l1 + 12) & 0xFFFFFFFF);
f100(($l2 + 8) & 0xFFFFFFFF, 1064555, 8, ($l0 + 4) & 0xFFFFFFFF);
$t7 = $l1; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
f1786(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t7)[1], unpack('V', $__hbM, $t8)[1]);
$t9 = $l2 + 8; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = $l2 + 12; if ($t10 + 1 > $__hbN) __oob($t10);
f2608(unpack('V', $__hbM, $t9)[1], ord($__hbM[$t10]));
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f99($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
do {
do {
$t1 = $l0 + 4; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ((ord($__hbM[$t1])) === 0);
if ($t2) { break 1; }
f121($l5);
break 2;
} while (false);
$t3 = $l0 + 4; $t4 = 1; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
} while (false);
$t5 = $l4 + 20; $t6 = 2; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 16; $t8 = 1064675; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l4 + 12; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l4 + 8; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l4 + 4; $t14 = 1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4; $t16 = 1064674; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = f112($l4, ($l4 + 24) & 0xFFFFFFFF);
$l0 = $t17;
$t18 = $l4 + 16; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l4 + 40; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$t21 = $l4 + 8; if ($t21 + 8 > $__hbN) __oob($t21);
$t22 = $l4 + 32; $t23 = unpack('P', $__hbM, $t21)[1]; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
$t24 = $l4; if ($t24 + 8 > $__hbN) __oob($t24);
$t25 = $l4 + 24; $t26 = unpack('P', $__hbM, $t24)[1]; if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
f1780($l5, ($l4 + 24) & 0xFFFFFFFF, $l0);
f102($l3, $l5);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f100($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
do {
do {
$t1 = $l0 + 4; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ((ord($__hbM[$t1])) === 0);
if ($t2) { break 1; }
f121($l5);
break 2;
} while (false);
$t3 = $l0 + 4; $t4 = 1; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
} while (false);
$t5 = $l4 + 20; $t6 = 2; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 16; $t8 = 1064675; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l4 + 12; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l4 + 8; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l4 + 4; $t14 = 1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4; $t16 = 1064674; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = f112($l4, ($l4 + 24) & 0xFFFFFFFF);
$l0 = $t17;
$t18 = $l4 + 16; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l4 + 40; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$t21 = $l4 + 8; if ($t21 + 8 > $__hbN) __oob($t21);
$t22 = $l4 + 32; $t23 = unpack('P', $__hbM, $t21)[1]; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
$t24 = $l4; if ($t24 + 8 > $__hbN) __oob($t24);
$t25 = $l4 + 24; $t26 = unpack('P', $__hbM, $t24)[1]; if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
f1780($l5, ($l4 + 24) & 0xFFFFFFFF, $l0);
f104($l3, $l5);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f101($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
f22(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
do {
$t0 = $l2 + 8; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ((ord($__hbM[$t0])) !== 255);
if ($t1) { break 1; }
$t2 = $l2 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l0 = unpack('V', $__hbM, $t2)[1];
break 2;
} while (false);
do {
$t3 = $l0 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$l1 = unpack('V', $__hbM, $t3)[1];
$t4 = $l0; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = ($l1 !== (unpack('V', $__hbM, $t4)[1]));
if ($t5) { break 1; }
f196($l0);
} while (false);
$t6 = $l0 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
$l3 = ((unpack('V', $__hbM, $t6)[1]) + (__mul32($l1, 24))) & 0xFFFFFFFF;
$t7 = $l2 + 24; if ($t7 + 8 > $__hbN) __oob($t7);
$t8 = $l3 + 16; $t9 = unpack('P', $__hbM, $t7)[1]; if ($t8 + 8 > $__hbN) __oob($t8);
__st64($__hbM, $t8, $t9);
$t10 = $l2 + 16; if ($t10 + 8 > $__hbN) __oob($t10);
$t11 = $l3 + 8; $t12 = unpack('P', $__hbM, $t10)[1]; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
$t13 = $l2 + 8; if ($t13 + 8 > $__hbN) __oob($t13);
$t14 = $l3; $t15 = unpack('P', $__hbM, $t13)[1]; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$t16 = $l0 + 8; $t17 = ($l1 + 1) & 0xFFFFFFFF; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$l0 = 0;
} while (false);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
return $l0;
}

function f102($l0, $l1) {
global $__hbM, $__hbN;
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) === 0);
if ($t1) { break 1; }
f103($l0, $l1);
return;
} while (false);
f199($l1, 1064563, 4);
}

function f103($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f113(unpack('V', $__hbM, $t0)[1], $l1);
}

function f104($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1881($l2, $l1);
$t0 = $l2; if ($t0 + 8 > $__hbN) __oob($t0);
$t1 = $l2 + 8; $t2 = unpack('P', $__hbM, $t0)[1]; if ($t1 + 8 > $__hbN) __oob($t1);
__st64($__hbM, $t1, $t2);
$t3 = $l0 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$l1 = __mul32((unpack('V', $__hbM, $t3)[1]), 20);
$t4 = $l0; if ($t4 + 4 > $__hbN) __oob($t4);
$l0 = unpack('V', $__hbM, $t4)[1];
do {
while (true) {
$t5 = ($l1 === 0);
if ($t5) { break 2; }
$l1 = ($l1 + 4294967276) & 0xFFFFFFFF;
f105(($l2 + 8) & 0xFFFFFFFF, $l0);
$l0 = ($l0 + 20) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t6 = $l2 + 8; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l2 + 12; if ($t7 + 4 > $__hbN) __oob($t7);
f2609(unpack('V', $__hbM, $t6)[1], unpack('V', $__hbM, $t7)[1]);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f105($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
do {
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l3 === 0);
if ($t2) { break 1; }
f121($l2);
} while (false);
f119($l1, $l2);
$t3 = $l0 + 4; $t4 = ($l3 + 1) & 0xFFFFFFFF; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
}

function f106($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
f108($l0, unpack('V', $__hbM, $t0)[1], unpack('V', $__hbM, $t1)[1]);
}

function f107($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
f122(($l2 + 8) & 0xFFFFFFFF, __divu((((unpack('V', $__hbM, $t0)[1]) - (unpack('V', $__hbM, $t1)[1])) & 0xFFFFFFFF), 24), 4, 28);
$t2 = $l2 + 28; $t3 = 0; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l2 + 8; if ($t4 + 8 > $__hbN) __oob($t4);
$t5 = $l2 + 20; $t6 = unpack('P', $__hbM, $t4)[1]; if ($t5 + 8 > $__hbN) __oob($t5);
__st64($__hbM, $t5, $t6);
f5(($l2 + 20) & 0xFFFFFFFF, $l1);
$t7 = $l2 + 28; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = $l0 + 8; $t9 = unpack('V', $__hbM, $t7)[1]; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l2 + 20; if ($t10 + 8 > $__hbN) __oob($t10);
$t11 = $l0; $t12 = unpack('P', $__hbM, $t10)[1]; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f108($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
f122(($l3 + 8) & 0xFFFFFFFF, $l2, 1, 1);
$t0 = $l3 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = $l3 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$l5 = unpack('V', $__hbM, $t1)[1];
$t2 = $l0 + 8; $t3 = 0; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0 + 4; $t5 = $l5; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0; $t7 = $l4; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
do {
$t8 = ($l2 === 0);
if ($t8) { break 1; }
do {
$t9 = ($l2 === 0);
if ($t9) { break 1; }
__copy($__hbM, $l5, $l1, $l2);
} while (false);
$t10 = $l0 + 8; $t11 = $l2; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
} while (false);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f109($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l4;
f2542(($l4 + 8) & 0xFFFFFFFF, $l1);
do {
$t0 = $l4 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
$t1 = $l4 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l6 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l5 < $l6);
if ($t2) { break 1; }
$t3 = ($l5 > $l3);
if ($t3) { break 1; }
$t4 = $l1 + 12; if ($t4 + 1 > $__hbN) __oob($t4);
$l7 = ord($__hbM[$t4]);
do {
$t5 = ($l6 === $l3);
if ($t5) { break 1; }
do {
$t6 = ($l6 === 0);
if ($t6) { break 1; }
$t7 = (($l2 + $l6) & 0xFFFFFFFF); if ($t7 + 1 > $__hbN) __oob($t7);
$t8 = (__s32((__s8_32(ord($__hbM[$t7])))) <= __s32(4294967231));
if ($t8) { break 3; }
} while (false);
$t9 = ($l5 === $l3);
if ($t9) { break 1; }
$t10 = (($l2 + $l5) & 0xFFFFFFFF); if ($t10 + 1 > $__hbN) __oob($t10);
$t11 = (__s32((__s8_32(ord($__hbM[$t10])))) <= __s32(4294967231));
if ($t11) { break 2; }
} while (false);
$t12 = $l0 + 16; $t13 = $l7; if ($t12 + 1 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255);
$t14 = $l1; if ($t14 + 8 > $__hbN) __oob($t14);
$t15 = $l0 + 8; $t16 = unpack('P', $__hbM, $t14)[1]; if ($t15 + 8 > $__hbN) __oob($t15);
__st64($__hbM, $t15, $t16);
$t17 = $l0 + 4; $t18 = ($l5 - $l6) & 0xFFFFFFFF; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = ($l2 + $l6) & 0xFFFFFFFF; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$__hbG0 = ($l4 + 16) & 0xFFFFFFFF;
return;
} while (false);
f2984($l2, $l3, $l6, $l5, 1064992);
throw new \RuntimeException('wasm trap: unreachable');
}

function f110($l0, $l1) {
global $__hbM, $__hbN;
do {
do {
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = unpack('V', $__hbM, $t0)[1];
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } else { break 1; }
} while (false);
$t2 = $l0 + 8; $t3 = 0; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
$t4 = $l0; $t5 = 2; if ($t4 + 1 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255);
$t6 = $l1 + 8; if ($t6 + 8 > $__hbN) __oob($t6);
$t7 = $l0 + 16; $t8 = unpack('P', $__hbM, $t6)[1]; if ($t7 + 8 > $__hbN) __oob($t7);
__st64($__hbM, $t7, $t8);
return;
} while (false);
$t9 = $l1 + 8; if ($t9 + 8 > $__hbN) __oob($t9);
f226($l0, unpack('P', $__hbM, $t9)[1]);
return;
} while (false);
$t10 = $l1 + 8; if ($t10 + 8 > $__hbN) __oob($t10);
f229($l0, unpack('e', $__hbM, $t10)[1]);
}

function f111($l0, $l1, $l2) {
do {
$t0 = f114($l0, $l1);
$l1 = $t0;
$t1 = $l1;
if ($t1) { break 1; }
$t2 = f115($l0, $l2);
$l1 = $t2;
} while (false);
return $l1;
}

function f112($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
do {
$t0 = ($l0 !== $l1);
if ($t0) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$l2 = ($l0 + 4) & 0xFFFFFFFF;
$l1 = (($l1 - $l0) & 0xFFFFFFFF) >> (3 & 31);
$l0 = 0;
do {
while (true) {
$t1 = $l2; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$l0 = ($l3 + $l0) & 0xFFFFFFFF;
$t2 = ($l0 < $l3);
if ($t2) { break 2; }
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t3 = $l1;
if ($t3) { continue 1; }
break;
}
$s0 = $l0;
return $s0;
} while (false);
f2988(1064692);
throw new \RuntimeException('wasm trap: unreachable');
}

function f113($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1776($l2, $l1);
$t0 = $l2 + 4; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = $l2 + 12; $t2 = ord($__hbM[$t0]); if ($t1 + 1 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255);
$t3 = $l2; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l2 + 8; $t5 = unpack('V', $__hbM, $t3)[1]; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
f1793(($l2 + 8) & 0xFFFFFFFF, 1064516, 4, 1064584);
f2338(($l2 + 8) & 0xFFFFFFFF, 1064592, 7, ($l0 + 8) & 0xFFFFFFFF);
$t6 = $l0; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l0 + 4; if ($t7 + 4 > $__hbN) __oob($t7);
f1786(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t6)[1], unpack('V', $__hbM, $t7)[1]);
$t8 = $l2 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = $l2 + 12; if ($t9 + 1 > $__hbN) __oob($t9);
f2608(unpack('V', $__hbM, $t8)[1], ord($__hbM[$t9]));
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f114($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
f108(($l2 + 4) & 0xFFFFFFFF, unpack('V', $__hbM, $t0)[1], unpack('V', $__hbM, $t1)[1]);
do {
do {
$t2 = $l2 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = ((unpack('V', $__hbM, $t2)[1]) !== 4294967295);
if ($t3) { break 1; }
$t4 = $l2 + 8; if ($t4 + 4 > $__hbN) __oob($t4);
$l1 = unpack('V', $__hbM, $t4)[1];
break 2;
} while (false);
f28($l0);
$t5 = $l2 + 12; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l0 + 8; $t7 = unpack('V', $__hbM, $t5)[1]; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l2 + 4; if ($t8 + 8 > $__hbN) __oob($t8);
$t9 = $l0; $t10 = unpack('P', $__hbM, $t8)[1]; if ($t9 + 8 > $__hbN) __oob($t9);
__st64($__hbM, $t9, $t10);
$l1 = 0;
} while (false);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l1;
}

function f115($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 96) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0; $t2 = 4294967295; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
do {
$t3 = ($l3 === 4294967295);
if ($t3) { break 1; }
$t4 = $l0 + 4; if ($t4 + 8 > $__hbN) __oob($t4);
$t5 = $l2 + 40; $t6 = unpack('P', $__hbM, $t4)[1]; if ($t5 + 8 > $__hbN) __oob($t5);
__st64($__hbM, $t5, $t6);
$t7 = $l2 + 36; $t8 = $l3; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
f21(($l2 + 48) & 0xFFFFFFFF, $l1);
do {
do {
$t9 = $l2 + 48; if ($t9 + 1 > $__hbN) __oob($t9);
$t10 = ((ord($__hbM[$t9])) !== 255);
if ($t10) { break 1; }
$t11 = $l2 + 52; if ($t11 + 4 > $__hbN) __oob($t11);
$l0 = unpack('V', $__hbM, $t11)[1];
f26(($l2 + 36) & 0xFFFFFFFF);
break 2;
} while (false);
$t12 = $l2 + 64; if ($t12 + 8 > $__hbN) __oob($t12);
$t13 = $l2 + 88; $t14 = unpack('P', $__hbM, $t12)[1]; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
$t15 = $l2 + 56; if ($t15 + 8 > $__hbN) __oob($t15);
$t16 = $l2 + 80; $t17 = unpack('P', $__hbM, $t15)[1]; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$t18 = $l2 + 48; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l2 + 72; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
f195(($l2 + 8) & 0xFFFFFFFF, ($l0 + 12) & 0xFFFFFFFF, ($l2 + 36) & 0xFFFFFFFF, ($l2 + 72) & 0xFFFFFFFF);
f25(($l2 + 8) & 0xFFFFFFFF);
$l0 = 0;
} while (false);
$__hbG0 = ($l2 + 96) & 0xFFFFFFFF;
$s0 = $l0;
return $s0;
} while (false);
f2989(1064599, 43, 1064644);
throw new \RuntimeException('wasm trap: unreachable');
}

function f116($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
f122(($l2 + 8) & 0xFFFFFFFF, __divu((((unpack('V', $__hbM, $t0)[1]) - (unpack('V', $__hbM, $t1)[1])) & 0xFFFFFFFF), 28), 8, 24);
$t2 = $l2 + 28; $t3 = 0; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l2 + 8; if ($t4 + 8 > $__hbN) __oob($t4);
$t5 = $l2 + 20; $t6 = unpack('P', $__hbM, $t4)[1]; if ($t5 + 8 > $__hbN) __oob($t5);
__st64($__hbM, $t5, $t6);
f13(($l2 + 20) & 0xFFFFFFFF, $l1);
$t7 = $l2 + 28; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = $l0 + 8; $t9 = unpack('V', $__hbM, $t7)[1]; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l2 + 20; if ($t10 + 8 > $__hbN) __oob($t10);
$t11 = $l0; $t12 = unpack('P', $__hbM, $t10)[1]; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f117($l0) {
f1536($l0, 4, 40);
}

function f118($l0) {
f1536($l0, 4, 28);
}

function f119($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1776(($l2 + 8) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 12; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = $l2 + 20; $t2 = ord($__hbM[$t0]); if ($t1 + 1 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255);
$t3 = $l2 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l2 + 16; $t5 = unpack('V', $__hbM, $t3)[1]; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0 + 16; if ($t6 + 1 > $__hbN) __oob($t6);
$l1 = ord($__hbM[$t6]);
$t7 = $l2 + 28; $t8 = ($l1) ? 5 : 4; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l2 + 24; $t10 = ($l1) ? 1064664 : 1064660; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
f1793(($l2 + 16) & 0xFFFFFFFF, 1064516, 4, ($l2 + 24) & 0xFFFFFFFF);
f120(($l2 + 16) & 0xFFFFFFFF, 1064669, 5, $l0);
$t11 = $l0 + 8; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = $l0 + 12; if ($t12 + 4 > $__hbN) __oob($t12);
f1786(($l2 + 16) & 0xFFFFFFFF, unpack('V', $__hbM, $t11)[1], unpack('V', $__hbM, $t12)[1]);
$t13 = $l2 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l2 + 20; if ($t14 + 1 > $__hbN) __oob($t14);
f2608(unpack('V', $__hbM, $t13)[1], ord($__hbM[$t14]));
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f120($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
do {
do {
$t1 = $l0 + 4; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ((ord($__hbM[$t1])) === 0);
if ($t2) { break 1; }
f121($l5);
break 2;
} while (false);
$t3 = $l0 + 4; $t4 = 1; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
} while (false);
$t5 = $l4 + 20; $t6 = 2; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 16; $t8 = 1064675; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l4 + 12; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l4 + 8; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l4 + 4; $t14 = 1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4; $t16 = 1064674; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = f112($l4, ($l4 + 24) & 0xFFFFFFFF);
$l0 = $t17;
$t18 = $l4 + 16; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l4 + 40; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$t21 = $l4 + 8; if ($t21 + 8 > $__hbN) __oob($t21);
$t22 = $l4 + 32; $t23 = unpack('P', $__hbM, $t21)[1]; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
$t24 = $l4; if ($t24 + 8 > $__hbN) __oob($t24);
$t25 = $l4 + 24; $t26 = unpack('P', $__hbM, $t24)[1]; if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
f1780($l5, ($l4 + 24) & 0xFFFFFFFF, $l0);
$t27 = $l3; if ($t27 + 4 > $__hbN) __oob($t27);
$t28 = $l3 + 4; if ($t28 + 4 > $__hbN) __oob($t28);
f1880(unpack('V', $__hbM, $t27)[1], unpack('V', $__hbM, $t28)[1], $l5);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f121($l0) {
global $__hbM, $__hbN;
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ((unpack('V', $__hbM, $t0)[1]) !== (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
f2884($l0, 44);
return;
} while (false);
f133($l0, 44);
}

function f122($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l4 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l4;
f1485(($l4 + 4) & 0xFFFFFFFF, $l1, 0, $l2, $l3);
$t0 = $l4 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
do {
$t1 = $l4 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ((unpack('V', $__hbM, $t1)[1]) !== 1);
if ($t2) { break 1; }
$t3 = $l4 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
f2937($l3, unpack('V', $__hbM, $t3)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t4 = $l4 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l0 + 4; $t6 = unpack('V', $__hbM, $t4)[1]; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0; $t8 = $l3; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$__hbG0 = ($l4 + 16) & 0xFFFFFFFF;
}

function f123($l0, $l1) {
f16($l0, $l1, 1064691, 1);
}

function f124($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__hbG0 - 288) & 0xFFFFFFFF;
$__hbG0 = $l3;
f2867(($l3 + 20) & 0xFFFFFFFF);
f1344(($l3 + 88) & 0xFFFFFFFF, ($l3 + 20) & 0xFFFFFFFF, $l1, $l2, 134349057);
$t0 = $l3 + 88; $t1 = 65536; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
f125(($l3 + 32) & 0xFFFFFFFF, ($l3 + 88) & 0xFFFFFFFF);
$t2 = $l3 + 40; if ($t2 + 4 > $__hbN) __oob($t2);
$l4 = unpack('V', $__hbM, $t2)[1];
$t3 = $l3 + 36; if ($t3 + 4 > $__hbN) __oob($t3);
$l5 = unpack('V', $__hbM, $t3)[1];
$t4 = $l3 + 212; $t5 = $l2; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l3 + 208; $t7 = $l1; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l3 + 200; $t9 = $l5; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l3 + 204; $t11 = ($l5 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
f126(($l3 + 108) & 0xFFFFFFFF, ($l3 + 200) & 0xFFFFFFFF);
$t12 = $l3 + 48; if ($t12 + 4 > $__hbN) __oob($t12);
$l5 = unpack('V', $__hbM, $t12)[1];
$t13 = $l3 + 52; if ($t13 + 4 > $__hbN) __oob($t13);
$l4 = unpack('V', $__hbM, $t13)[1];
$t14 = $l3 + 216; $t15 = $l2; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l3 + 212; $t17 = $l1; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l3 + 208; $t19 = 0; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l3 + 200; $t21 = 17179869184; if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
do {
$t22 = $l3 + 64; if ($t22 + 4 > $__hbN) __oob($t22);
$l6 = unpack('V', $__hbM, $t22)[1];
$t23 = ($l6 === 0);
if ($t23) { break 1; }
f54(($l3 + 200) & 0xFFFFFFFF, ($l6 + 8) & 0xFFFFFFFF);
} while (false);
f52(($l3 + 200) & 0xFFFFFFFF, ($l3 + 68) & 0xFFFFFFFF);
$t24 = $l3 + 208; if ($t24 + 4 > $__hbN) __oob($t24);
$t25 = $l3 + 280; $t26 = unpack('V', $__hbM, $t24)[1]; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l3 + 200; if ($t27 + 8 > $__hbN) __oob($t27);
$t28 = $l3 + 272; $t29 = unpack('P', $__hbM, $t27)[1]; if ($t28 + 8 > $__hbN) __oob($t28);
__st64($__hbM, $t28, $t29);
$t30 = $l3 + 144; $t31 = $l2; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l3 + 140; $t33 = $l1; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l3 + 132; $t35 = $l5; if ($t34 + 4 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255); $__hbM[$t34 + 2] = chr(($t35 >> 16) & 255); $__hbM[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l3 + 136; $t37 = ($l5 + (($l4 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t36 + 4 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255); $__hbM[$t36 + 1] = chr(($t37 >> 8) & 255); $__hbM[$t36 + 2] = chr(($t37 >> 16) & 255); $__hbM[$t36 + 3] = chr(($t37 >> 24) & 255);
f8(($l3 + 272) & 0xFFFFFFFF, ($l3 + 132) & 0xFFFFFFFF);
$t38 = $l3 + 280; if ($t38 + 4 > $__hbN) __oob($t38);
$l5 = unpack('V', $__hbM, $t38)[1];
$t39 = $l3 + 276; if ($t39 + 4 > $__hbN) __oob($t39);
$l4 = unpack('V', $__hbM, $t39)[1];
$t40 = $l3 + 132; $t41 = ($l3 + 287) & 0xFFFFFFFF; if ($t40 + 4 > $__hbN) __oob($t40);
$__hbM[$t40] = chr($t41 & 255); $__hbM[$t40 + 1] = chr(($t41 >> 8) & 255); $__hbM[$t40 + 2] = chr(($t41 >> 16) & 255); $__hbM[$t40 + 3] = chr(($t41 >> 24) & 255);
do {
$t42 = ($l5 < 2);
if ($t42) { break 1; }
do {
$t43 = ($l5 < 21);
if ($t43) { break 1; }
f74($l4, $l5, ($l3 + 132) & 0xFFFFFFFF);
break 2;
} while (false);
f83($l4, $l5, 1, $l3);
} while (false);
$l5 = ($l3 + 56) & 0xFFFFFFFF;
f1(($l3 + 272) & 0xFFFFFFFF, $l3);
$t44 = $l3 + 280; if ($t44 + 4 > $__hbN) __oob($t44);
$t45 = $l3 + 128; $t46 = unpack('V', $__hbM, $t44)[1]; if ($t45 + 4 > $__hbN) __oob($t45);
$__hbM[$t45] = chr($t46 & 255); $__hbM[$t45 + 1] = chr(($t46 >> 8) & 255); $__hbM[$t45 + 2] = chr(($t46 >> 16) & 255); $__hbM[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l3 + 272; if ($t47 + 8 > $__hbN) __oob($t47);
$t48 = $l3 + 120; $t49 = unpack('P', $__hbM, $t47)[1]; if ($t48 + 8 > $__hbN) __oob($t48);
__st64($__hbM, $t48, $t49);
f1708(($l3 + 272) & 0xFFFFFFFF, $l1, $l2);
f1709(($l3 + 132) & 0xFFFFFFFF, ($l3 + 272) & 0xFFFFFFFF);
do {
do {
$t50 = $l3 + 132; if ($t50 + 4 > $__hbN) __oob($t50);
$t51 = ((unpack('V', $__hbM, $t50)[1]) === 0);
if ($t51) { break 1; }
$t52 = $l3 + 148; if ($t52 + 8 > $__hbN) __oob($t52);
$t53 = $l3 + 216; $t54 = unpack('P', $__hbM, $t52)[1]; if ($t53 + 8 > $__hbN) __oob($t53);
__st64($__hbM, $t53, $t54);
$t55 = $l3 + 140; if ($t55 + 8 > $__hbN) __oob($t55);
$t56 = $l3 + 208; $t57 = unpack('P', $__hbM, $t55)[1]; if ($t56 + 8 > $__hbN) __oob($t56);
__st64($__hbM, $t56, $t57);
$t58 = $l3 + 132; if ($t58 + 8 > $__hbN) __oob($t58);
$t59 = $l3 + 200; $t60 = unpack('P', $__hbM, $t58)[1]; if ($t59 + 8 > $__hbN) __oob($t59);
__st64($__hbM, $t59, $t60);
f1721(($l3 + 200) & 0xFFFFFFFF, $l5);
$t61 = $l3 + 128; if ($t61 + 4 > $__hbN) __oob($t61);
$l4 = unpack('V', $__hbM, $t61)[1];
$l2 = __mul32($l4, 20);
$t62 = $l3 + 124; if ($t62 + 4 > $__hbN) __oob($t62);
$l6 = unpack('V', $__hbM, $t62)[1];
$l1 = $l6;
do {
while (true) {
$t63 = ($l2 === 0);
if ($t63) { break 2; }
f1615(($l3 + 200) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$l2 = ($l2 + 4294967276) & 0xFFFFFFFF;
$l1 = ($l1 + 20) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f127(($l3 + 272) & 0xFFFFFFFF);
break 2;
} while (false);
f127(($l3 + 272) & 0xFFFFFFFF);
$t64 = $l3 + 128; if ($t64 + 4 > $__hbN) __oob($t64);
$l4 = unpack('V', $__hbM, $t64)[1];
$t65 = $l3 + 124; if ($t65 + 4 > $__hbN) __oob($t65);
$l6 = unpack('V', $__hbM, $t65)[1];
} while (false);
f128(($l3 + 132) & 0xFFFFFFFF, 0);
$t66 = $l3 + 208; $t67 = $l4; if ($t66 + 4 > $__hbN) __oob($t66);
$__hbM[$t66] = chr($t67 & 255); $__hbM[$t66 + 1] = chr(($t67 >> 8) & 255); $__hbM[$t66 + 2] = chr(($t67 >> 16) & 255); $__hbM[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l3 + 204; $t69 = $l6; if ($t68 + 4 > $__hbN) __oob($t68);
$__hbM[$t68] = chr($t69 & 255); $__hbM[$t68 + 1] = chr(($t69 >> 8) & 255); $__hbM[$t68 + 2] = chr(($t69 >> 16) & 255); $__hbM[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l3 + 200; $t71 = $l5; if ($t70 + 4 > $__hbN) __oob($t70);
$__hbM[$t70] = chr($t71 & 255); $__hbM[$t70 + 1] = chr(($t71 >> 8) & 255); $__hbM[$t70 + 2] = chr(($t71 >> 16) & 255); $__hbM[$t70 + 3] = chr(($t71 >> 24) & 255);
f98(($l3 + 200) & 0xFFFFFFFF, ($l3 + 132) & 0xFFFFFFFF);
__copy($__hbM, ($l3 + 200) & 0xFFFFFFFF, ($l3 + 132) & 0xFFFFFFFF, 56);
f2539(($l3 + 188) & 0xFFFFFFFF, ($l3 + 200) & 0xFFFFFFFF);
$t72 = $l3 + 112; if ($t72 + 4 > $__hbN) __oob($t72);
$l2 = unpack('V', $__hbM, $t72)[1];
$t73 = $l3 + 116; if ($t73 + 4 > $__hbN) __oob($t73);
$t74 = $l3 + 212; $t75 = ($l2 + (__mul32((unpack('V', $__hbM, $t73)[1]), 40))) & 0xFFFFFFFF; if ($t74 + 4 > $__hbN) __oob($t74);
$__hbM[$t74] = chr($t75 & 255); $__hbM[$t74 + 1] = chr(($t75 >> 8) & 255); $__hbM[$t74 + 2] = chr(($t75 >> 16) & 255); $__hbM[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l3 + 108; if ($t76 + 4 > $__hbN) __oob($t76);
$t77 = $l3 + 208; $t78 = unpack('V', $__hbM, $t76)[1]; if ($t77 + 4 > $__hbN) __oob($t77);
$__hbM[$t77] = chr($t78 & 255); $__hbM[$t77 + 1] = chr(($t78 >> 8) & 255); $__hbM[$t77 + 2] = chr(($t78 >> 16) & 255); $__hbM[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = $l3 + 204; $t80 = $l2; if ($t79 + 4 > $__hbN) __oob($t79);
$__hbM[$t79] = chr($t80 & 255); $__hbM[$t79 + 1] = chr(($t80 >> 8) & 255); $__hbM[$t79 + 2] = chr(($t80 >> 16) & 255); $__hbM[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l3 + 200; $t82 = $l2; if ($t81 + 4 > $__hbN) __oob($t81);
$__hbM[$t81] = chr($t82 & 255); $__hbM[$t81 + 1] = chr(($t82 >> 8) & 255); $__hbM[$t81 + 2] = chr(($t82 >> 16) & 255); $__hbM[$t81 + 3] = chr(($t82 >> 24) & 255);
f129(($l3 + 260) & 0xFFFFFFFF, ($l3 + 200) & 0xFFFFFFFF);
f122(($l3 + 8) & 0xFFFFFFFF, 128, 1, 1);
$t83 = $l3 + 208; $t84 = 0; if ($t83 + 4 > $__hbN) __oob($t83);
$__hbM[$t83] = chr($t84 & 255); $__hbM[$t83 + 1] = chr(($t84 >> 8) & 255); $__hbM[$t83 + 2] = chr(($t84 >> 16) & 255); $__hbM[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l3 + 8; if ($t85 + 8 > $__hbN) __oob($t85);
$t86 = $l3 + 200; $t87 = unpack('P', $__hbM, $t85)[1]; if ($t86 + 8 > $__hbN) __oob($t86);
__st64($__hbM, $t86, $t87);
$t88 = $l3 + 272; $t89 = ($l3 + 200) & 0xFFFFFFFF; if ($t88 + 4 > $__hbN) __oob($t88);
$__hbM[$t88] = chr($t89 & 255); $__hbM[$t88 + 1] = chr(($t89 >> 8) & 255); $__hbM[$t88 + 2] = chr(($t89 >> 16) & 255); $__hbM[$t88 + 3] = chr(($t89 >> 24) & 255);
do {
do {
$t90 = f94(($l3 + 272) & 0xFFFFFFFF, ($l3 + 260) & 0xFFFFFFFF);
$l2 = $t90;
$t91 = ($l2 === 0);
if ($t91) { break 1; }
f26(($l3 + 200) & 0xFFFFFFFF);
break 2;
} while (false);
$t92 = $l3 + 204; if ($t92 + 4 > $__hbN) __oob($t92);
$l2 = unpack('V', $__hbM, $t92)[1];
$t93 = $l3 + 200; if ($t93 + 4 > $__hbN) __oob($t93);
$l1 = unpack('V', $__hbM, $t93)[1];
$t94 = ($l1 === 4294967295);
if ($t94) { break 1; }
$t95 = $l3 + 208; if ($t95 + 4 > $__hbN) __oob($t95);
$t96 = $l3 + 280; $t97 = unpack('V', $__hbM, $t95)[1]; if ($t96 + 4 > $__hbN) __oob($t96);
$__hbM[$t96] = chr($t97 & 255); $__hbM[$t96 + 1] = chr(($t97 >> 8) & 255); $__hbM[$t96 + 2] = chr(($t97 >> 16) & 255); $__hbM[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l3 + 276; $t99 = $l2; if ($t98 + 4 > $__hbN) __oob($t98);
$__hbM[$t98] = chr($t99 & 255); $__hbM[$t98 + 1] = chr(($t99 >> 8) & 255); $__hbM[$t98 + 2] = chr(($t99 >> 16) & 255); $__hbM[$t98 + 3] = chr(($t99 >> 24) & 255);
$t100 = $l3 + 272; $t101 = $l1; if ($t100 + 4 > $__hbN) __oob($t100);
$__hbM[$t100] = chr($t101 & 255); $__hbM[$t100 + 1] = chr(($t101 >> 8) & 255); $__hbM[$t100 + 2] = chr(($t101 >> 16) & 255); $__hbM[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l3 + 212; $t103 = 1; if ($t102 + 4 > $__hbN) __oob($t102);
$__hbM[$t102] = chr($t103 & 255); $__hbM[$t102 + 1] = chr(($t103 >> 8) & 255); $__hbM[$t102 + 2] = chr(($t103 >> 16) & 255); $__hbM[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l3 + 204; $t105 = 1; if ($t104 + 4 > $__hbN) __oob($t104);
$__hbM[$t104] = chr($t105 & 255); $__hbM[$t104 + 1] = chr(($t105 >> 8) & 255); $__hbM[$t104 + 2] = chr(($t105 >> 16) & 255); $__hbM[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l3 + 208; $t107 = ($l3 + 272) & 0xFFFFFFFF; if ($t106 + 4 > $__hbN) __oob($t106);
$__hbM[$t106] = chr($t107 & 255); $__hbM[$t106 + 1] = chr(($t107 >> 8) & 255); $__hbM[$t106 + 2] = chr(($t107 >> 16) & 255); $__hbM[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = $l3 + 200; $t109 = ($l3 + 188) & 0xFFFFFFFF; if ($t108 + 4 > $__hbN) __oob($t108);
$__hbM[$t108] = chr($t109 & 255); $__hbM[$t108 + 1] = chr(($t109 >> 8) & 255); $__hbM[$t108 + 2] = chr(($t109 >> 16) & 255); $__hbM[$t108 + 3] = chr(($t109 >> 24) & 255);
f2944($l0, 1049607, ($l3 + 200) & 0xFFFFFFFF);
f26(($l3 + 272) & 0xFFFFFFFF);
f27(($l3 + 260) & 0xFFFFFFFF);
f26(($l3 + 188) & 0xFFFFFFFF);
f131(($l3 + 120) & 0xFFFFFFFF);
f546(($l3 + 32) & 0xFFFFFFFF);
f547(($l3 + 32) & 0xFFFFFFFF);
$l2 = ($l3 + 44) & 0xFFFFFFFF;
f1451($l2);
f1324($l2);
f2868(($l3 + 20) & 0xFFFFFFFF);
$__hbG0 = ($l3 + 288) & 0xFFFFFFFF;
return;
} while (false);
$t110 = $l3 + 200; $t111 = $l2; if ($t110 + 4 > $__hbN) __oob($t110);
$__hbM[$t110] = chr($t111 & 255); $__hbM[$t110 + 1] = chr(($t111 >> 8) & 255); $__hbM[$t110 + 2] = chr(($t111 >> 16) & 255); $__hbM[$t110 + 3] = chr(($t111 >> 24) & 255);
f2990(1064852, 43, ($l3 + 200) & 0xFFFFFFFF, 1064836, 1064808);
throw new \RuntimeException('wasm trap: unreachable');
}

function f125($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l1 + 16; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l1 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l1; if ($t4 + 4 > $__hbN) __oob($t4);
f1415($l0, unpack('V', $__hbM, $t0)[1], unpack('V', $__hbM, $t1)[1], unpack('V', $__hbM, $t2)[1], unpack('V', $__hbM, $t3)[1], unpack('V', $__hbM, $t4)[1]);
}

function f126($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
f122(($l2 + 8) & 0xFFFFFFFF, (((unpack('V', $__hbM, $t0)[1]) - (unpack('V', $__hbM, $t1)[1])) & 0xFFFFFFFF) >> (2 & 31), 4, 40);
$t2 = $l2 + 28; $t3 = 0; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l2 + 8; if ($t4 + 8 > $__hbN) __oob($t4);
$t5 = $l2 + 20; $t6 = unpack('P', $__hbM, $t4)[1]; if ($t5 + 8 > $__hbN) __oob($t5);
__st64($__hbM, $t5, $t6);
f2(($l2 + 20) & 0xFFFFFFFF, $l1);
$t7 = $l2 + 28; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = $l0 + 8; $t9 = unpack('V', $__hbM, $t7)[1]; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l2 + 20; if ($t10 + 8 > $__hbN) __oob($t10);
$t11 = $l0; $t12 = unpack('P', $__hbM, $t10)[1]; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f127($l0) {
f1536($l0, 8, 8);
}

function f128($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
f142();
do {
$t0 = f138(32, 4);
$l2 = $t0;
$t1 = $l2;
if ($t1) { break 1; }
f2941(4, 32);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = $l0 + 44; $t3 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0 + 40; $t5 = $l2; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0 + 16; $t7 = 32; if ($t6 + 1 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255);
$t8 = $l0 + 8; $t9 = 8589934592; if ($t8 + 8 > $__hbN) __oob($t8);
__st64($__hbM, $t8, $t9);
$t10 = $l0; $t11 = 4294967296; if ($t10 + 8 > $__hbN) __oob($t10);
__st64($__hbM, $t10, $t11);
$t12 = $l2; $t13 = 0; if ($t12 + 8 > $__hbN) __oob($t12);
__st64($__hbM, $t12, $t13);
$t14 = $l0 + 52; $t15 = $l1; if ($t14 + 1 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255);
$t16 = $l0 + 36; $t17 = 9; if ($t16 + 1 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255);
$t18 = $l0 + 28; $t19 = 4294967296; if ($t18 + 8 > $__hbN) __oob($t18);
__st64($__hbM, $t18, $t19);
$t20 = $l0 + 20; $t21 = 4294967296; if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
$t22 = $l0 + 48; $t23 = ($l2 + 32) & 0xFFFFFFFF; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
}

function f129($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1 + 12; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
f122(($l2 + 8) & 0xFFFFFFFF, __divu((((unpack('V', $__hbM, $t0)[1]) - (unpack('V', $__hbM, $t1)[1])) & 0xFFFFFFFF), 40), 8, 24);
$t2 = $l2 + 28; $t3 = 0; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l2 + 8; if ($t4 + 8 > $__hbN) __oob($t4);
$t5 = $l2 + 20; $t6 = unpack('P', $__hbM, $t4)[1]; if ($t5 + 8 > $__hbN) __oob($t5);
__st64($__hbM, $t5, $t6);
f11(($l2 + 20) & 0xFFFFFFFF, $l1);
$t7 = $l2 + 28; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = $l0 + 8; $t9 = unpack('V', $__hbM, $t7)[1]; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l2 + 20; if ($t10 + 8 > $__hbN) __oob($t10);
$t11 = $l0; $t12 = unpack('P', $__hbM, $t10)[1]; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f130($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = f3018(unpack('V', $__hbM, $t0)[1], unpack('V', $__hbM, $t1)[1], $l1);
return $t2;
}

function f131($l0) {
f1536($l0, 4, 20);
}

function f132($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2836(($l1 + 8) & 0xFFFFFFFF, $l0, unpack('V', $__hbM, $t0)[1], 1, 4, 20);
do {
$t1 = $l1 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l0 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l0 === 4294967295);
if ($t2) { break 1; }
$t3 = $l1 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
f2937($l0, unpack('V', $__hbM, $t3)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
}

function f133($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l2 !== (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
f2942($l0);
} while (false);
$t3 = $l0 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = (((unpack('V', $__hbM, $t3)[1]) + $l2) & 0xFFFFFFFF); $t5 = $l1; if ($t4 + 1 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255);
$t6 = $l0 + 8; $t7 = ($l2 + 1) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
}

function f134($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l2 + 12; $t1 = ($l0 + 4) & 0xFFFFFFFF; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = f2978($l1, 1065040, 9, 1065049, 11, $l0, 1065008, 1065060, 9, ($l2 + 12) & 0xFFFFFFFF, 1065024);
$l0 = $t2;
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
}

function f135($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l2 & 33554432;
if ($t1) { break 1; }
do {
$t2 = $l2 & 67108864;
if ($t2) { break 1; }
$t3 = f2983($l0, $l1);
$s0 = $t3;
return $s0;
} while (false);
$t4 = f3016($l0, $l1);
$s0 = $t4;
return $s0;
} while (false);
$t5 = f2993($l0, $l1);
return $t5;
}

function f136($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l1 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l1;
f2843(($l1 + 20) & 0xFFFFFFFF, 0, $l0);
f209(($l1 + 8) & 0xFFFFFFFF, ($l1 + 20) & 0xFFFFFFFF);
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l0 = unpack('V', $__hbM, $t0)[1];
$__hbG0 = ($l1 + 32) & 0xFFFFFFFF;
return $l0;
}

function f137($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l2;
f2959(($l2 + 32) & 0xFFFFFFFF, $l0, $l1);
do {
$t0 = $l2 + 32; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) !== 1);
if ($t1) { break 1; }
$t2 = $l2 + 36; if ($t2 + 8 > $__hbN) __oob($t2);
$t3 = $l2 + 16; $t4 = unpack('P', $__hbM, $t2)[1]; if ($t3 + 8 > $__hbN) __oob($t3);
__st64($__hbM, $t3, $t4);
f2990(1064852, 43, ($l2 + 16) & 0xFFFFFFFF, 1064896, 1065072);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t5 = $l2 + 36; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l2 + 40; if ($t6 + 4 > $__hbN) __oob($t6);
f124(($l2 + 16) & 0xFFFFFFFF, unpack('V', $__hbM, $t5)[1], unpack('V', $__hbM, $t6)[1]);
f133(($l2 + 16) & 0xFFFFFFFF, 0);
$t7 = $l2 + 24; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = $l2 + 40; $t9 = unpack('V', $__hbM, $t7)[1]; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l2 + 16; if ($t10 + 8 > $__hbN) __oob($t10);
$t11 = $l2 + 32; $t12 = unpack('P', $__hbM, $t10)[1]; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
f209(($l2 + 8) & 0xFFFFFFFF, ($l2 + 32) & 0xFFFFFFFF);
$t13 = $l2 + 8; if ($t13 + 4 > $__hbN) __oob($t13);
$l1 = unpack('V', $__hbM, $t13)[1];
$__hbG0 = ($l2 + 48) & 0xFFFFFFFF;
return $l1;
}

function f138($l0, $l1) {
$t0 = f2903($l0, $l1);
$s0 = $t0;
return $s0;
}

function f139($l0, $l1, $l2) {
f2907($l0, $l1, $l2);
return;
}

function f140($l0, $l1, $l2, $l3) {
$t0 = f2909($l0, $l1, $l2, $l3);
$s0 = $t0;
return $s0;
}

function f141($l0, $l1) {
$t0 = f2913($l0, $l1);
$s0 = $t0;
return $s0;
}

function f142() {

}

function f143($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l4 === 0);
if ($t1) { break 1; }
$t2 = $l1 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
f172($l3, $l4, unpack('V', $__hbM, $t2)[1], $l2);
$l4 = ($l3 + 4) & 0xFFFFFFFF;
do {
$t3 = $l3; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ((unpack('V', $__hbM, $t3)[1]) === 0);
if ($t4) { break 1; }
$t5 = $l0 + 12; $t6 = $l1; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = $l0 + 24; $t9 = unpack('V', $__hbM, $t7)[1]; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l4; if ($t10 + 8 > $__hbN) __oob($t10);
$t11 = $l0 + 16; $t12 = unpack('P', $__hbM, $t10)[1]; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
$t13 = $l2; if ($t13 + 8 > $__hbN) __oob($t13);
$t14 = $l0; $t15 = unpack('P', $__hbM, $t13)[1]; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$t16 = $l2 + 8; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = $l0 + 8; $t18 = unpack('V', $__hbM, $t16)[1]; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
break 3;
} while (false);
$t19 = $l0 + 16; $t20 = $l1; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0; $t22 = 4294967295; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l4 + 8; if ($t23 + 4 > $__hbN) __oob($t23);
$t24 = $l0 + 12; $t25 = unpack('V', $__hbM, $t23)[1]; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l4; if ($t26 + 8 > $__hbN) __oob($t26);
$t27 = $l0 + 4; $t28 = unpack('P', $__hbM, $t26)[1]; if ($t27 + 8 > $__hbN) __oob($t27);
__st64($__hbM, $t27, $t28);
f184($l2);
break 2;
} while (false);
$t29 = $l0 + 16; $t30 = 0; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l0 + 12; $t32 = $l1; if ($t31 + 4 > $__hbN) __oob($t31);
$__hbM[$t31] = chr($t32 & 255); $__hbM[$t31 + 1] = chr(($t32 >> 8) & 255); $__hbM[$t31 + 2] = chr(($t32 >> 16) & 255); $__hbM[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l2 + 8; if ($t33 + 4 > $__hbN) __oob($t33);
$t34 = $l0 + 8; $t35 = unpack('V', $__hbM, $t33)[1]; if ($t34 + 4 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255); $__hbM[$t34 + 2] = chr(($t35 >> 16) & 255); $__hbM[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l2; if ($t36 + 8 > $__hbN) __oob($t36);
$t37 = $l0; $t38 = unpack('P', $__hbM, $t36)[1]; if ($t37 + 8 > $__hbN) __oob($t37);
__st64($__hbM, $t37, $t38);
} while (false);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f144($l0, $l1, $l2) {
global $__hbM, $__hbN;
do {
$t0 = $l1; if ($t0 + 8 > $__hbN) __oob($t0);
$t1 = ((unpack('P', $__hbM, $t0)[1]) === -1);
if ($t1) { break 1; }
$t2 = $l0; $t3 = 2; if ($t2 + 1 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255);
$t4 = $l1 + 8; if ($t4 + 8 > $__hbN) __oob($t4);
$t5 = $l0 + 16; $t6 = unpack('P', $__hbM, $t4)[1]; if ($t5 + 8 > $__hbN) __oob($t5);
__st64($__hbM, $t5, $t6);
$t7 = $l1; if ($t7 + 8 > $__hbN) __oob($t7);
$t8 = $l0 + 8; $t9 = unpack('P', $__hbM, $t7)[1]; if ($t8 + 8 > $__hbN) __oob($t8);
__st64($__hbM, $t8, $t9);
f145($l2);
return;
} while (false);
$t10 = $l2 + 16; if ($t10 + 8 > $__hbN) __oob($t10);
$t11 = $l0 + 16; $t12 = unpack('P', $__hbM, $t10)[1]; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
$t13 = $l2 + 8; if ($t13 + 8 > $__hbN) __oob($t13);
$t14 = $l0 + 8; $t15 = unpack('P', $__hbM, $t13)[1]; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$t16 = $l2; if ($t16 + 8 > $__hbN) __oob($t16);
$t17 = $l0; $t18 = unpack('P', $__hbM, $t16)[1]; if ($t17 + 8 > $__hbN) __oob($t17);
__st64($__hbM, $t17, $t18);
}

function f145($l0) {
global $__hbM, $__hbN;
do {
do {
do {
do {
$t0 = $l0; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ord($__hbM[$t0]);
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 2; } elseif ($t1 === 3) { break 3; } elseif ($t1 === 4) { break 4; } else { break 1; }
} while (false);
f183(($l0 + 4) & 0xFFFFFFFF);
} while (false);
return;
} while (false);
f184(($l0 + 4) & 0xFFFFFFFF);
return;
} while (false);
f27(($l0 + 4) & 0xFFFFFFFF);
}

function f146($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$t0 = $l0; if ($t0 + 8 > $__hbN) __oob($t0);
$l1 = unpack('P', $__hbM, $t0)[1];
$t1 = f147(20);
$l0 = $t1;
$t2 = $l0 + 12; $t3 = 0; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
$t4 = $l0 + 4; $t5 = $l1; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
$t6 = $l0; $t7 = 1; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
return $l0;
}

function f147($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
f198(($l1 + 8) & 0xFFFFFFFF, 4, $l0, 0);
do {
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l2;
if ($t1) { break 1; }
f2941(4, $l0);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
return $l2;
}

function f148($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = $l4 + 402; if ($t1 + 2 > $__hbN) __oob($t1);
$l5 = (ord($__hbM[$t1]) | (ord($__hbM[$t1 + 1]) << 8));
$l6 = __mul32($l3, 12);
$l1 = ((__mul32($l5, 12)) - $l6) & 0xFFFFFFFF;
$l7 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l3 = ((($l4 + $l6) & 0xFFFFFFFF) + 268) & 0xFFFFFFFF;
$l6 = 1;
do {
while (true) {
do {
$t2 = $l1;
if ($t2) { break 1; }
$l7 = $l5;
break 3;
} while (false);
$l1 = ($l1 + 4294967284) & 0xFFFFFFFF;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t3 = f149($l2, $l3);
$l4 = $t3;
$l3 = ($l3 + 12) & 0xFFFFFFFF;
do {
$t4 = $l4 & 255;
if ($t4 === 0) { break 1; } elseif ($t4 === 1) { continue 2; } else { break 3; }
} while (false);
break;
}
$l6 = 0;
} while (false);
$t5 = $l0 + 4; $t6 = $l7; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0; $t8 = $l6; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
}

function f149($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$t0 = $l0 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l0 = unpack('V', $__hbM, $t2)[1];
$t3 = $l1 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$l1 = unpack('V', $__hbM, $t3)[1];
$t4 = f3023(unpack('V', $__hbM, $t0)[1], unpack('V', $__hbM, $t1)[1], (($l0 < $l1)) ? $l0 : $l1);
$l2 = $t4;
$l1 = ($l2) ? $l2 : (($l0 - $l1) & 0xFFFFFFFF);
return (((int)((__s32($l1) > __s32(0)))) - ((int)((__s32($l1) < __s32(0))))) & 0xFFFFFFFF;
}

