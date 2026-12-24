<?php
namespace AstroValidation;
function f202($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = $l4 + 402; if ($t1 + 2 > $__hbN) __oob($t1);
$l5 = (ord($__hbM[$t1]) | (ord($__hbM[$t1 + 1]) << 8));
$t2 = ($l5 < 11);
if ($t2) { break 1; }
f2953(1065620, 32, 1065652);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t3 = $l4 + 402; $t4 = ($l5 + 1) & 0xFFFFFFFF; if ($t3 + 2 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255);
$l6 = ($l4 + (__mul32($l5, 12))) & 0xFFFFFFFF;
$t5 = $l2 + 8; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l6 + 276; $t7 = unpack('V', $__hbM, $t5)[1]; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l2; if ($t8 + 8 > $__hbN) __oob($t8);
$t9 = $l6 + 268; $t10 = unpack('P', $__hbM, $t8)[1]; if ($t9 + 8 > $__hbN) __oob($t9);
__st64($__hbM, $t9, $t10);
$t11 = $l0 + 8; $t12 = $l5; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0; $t14 = $l4; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l1 + 4; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = $l0 + 4; $t17 = unpack('V', $__hbM, $t15)[1]; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$l4 = ($l4 + (__mul32($l5, 24))) & 0xFFFFFFFF;
$t18 = $l3; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l4; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$t21 = $l3 + 8; if ($t21 + 8 > $__hbN) __oob($t21);
$t22 = $l4 + 8; $t23 = unpack('P', $__hbM, $t21)[1]; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
$t24 = $l3 + 16; if ($t24 + 8 > $__hbN) __oob($t24);
$t25 = $l4 + 16; $t26 = unpack('P', $__hbM, $t24)[1]; if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
}

function f203($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f201($l2, $l0, $l1);
$t0 = $l2 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$t1 = $l2; if ($t1 + 4 > $__hbN) __oob($t1);
$l0 = unpack('V', $__hbM, $t1)[1];
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return ($l0 + (__mul32($l1, 24))) & 0xFFFFFFFF;
}

function f204($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = 0;
$l5 = 4;
do {
$t0 = ($l3 === 0);
if ($t0) { break 1; }
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
$l6 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l6 === 0);
if ($t2) { break 1; }
$t3 = $l0 + 4; $t4 = $l2; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l1 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l0; $t7 = unpack('V', $__hbM, $t5)[1]; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$l4 = __mul32($l6, $l3);
$l5 = 8;
} while (false);
$t8 = (($l0 + $l5) & 0xFFFFFFFF); $t9 = $l4; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
}

function f205($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l5;
f204(($l5 + 4) & 0xFFFFFFFF, $l1, $l3, $l4);
do {
do {
$t0 = $l5 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l6 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l6 === 0);
if ($t1) { break 1; }
$t2 = $l5 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l7 = unpack('V', $__hbM, $t2)[1];
$t3 = $l5 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$l8 = unpack('V', $__hbM, $t3)[1];
do {
do {
$t4 = $l2;
if ($t4) { break 1; }
f174($l8, $l6, $l7);
$t5 = $l1 + 4; $t6 = $l3; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$l3 = __mul32($l4, $l2);
do {
do {
do {
$t7 = $l4;
if ($t7) { break 1; }
$t8 = ($l7 === 0);
if ($t8) { break 2; }
f139($l8, $l7, $l6);
break 2;
} while (false);
$t9 = f140($l8, $l7, $l6, $l3);
$l4 = $t9;
break 2;
} while (false);
$l4 = $l6;
} while (false);
$t10 = ($l4 === 0);
if ($t10) { break 3; }
$t11 = $l1 + 4; $t12 = $l4; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
} while (false);
$t13 = $l1; $t14 = $l2; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
} while (false);
$l6 = 4294967295;
} while (false);
$t15 = $l0 + 4; $t16 = $l3; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0; $t18 = $l6; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$__hbG0 = ($l5 + 16) & 0xFFFFFFFF;
}

function f206($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
f204(($l3 + 4) & 0xFFFFFFFF, $l0, $l1, $l2);
do {
$t0 = $l3 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
$t2 = $l3 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l3 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
f174(unpack('V', $__hbM, $t2)[1], $l2, unpack('V', $__hbM, $t3)[1]);
} while (false);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f207($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l5;
$l6 = 1;
$l7 = 4;
do {
do {
$l8 = __mul64($l4, $l2);
$t0 = ((__shru64($l8, 32)) & 0xFFFFFFFF);
if ($t0) { break 1; }
$l2 = ($l8 & 0xFFFFFFFF);
$t1 = ($l2 > ((2147483648 - $l3) & 0xFFFFFFFF));
if ($t1) { break 1; }
f204(($l5 + 20) & 0xFFFFFFFF, $l1, $l3, $l4);
do {
do {
$t2 = $l5 + 24; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = ((unpack('V', $__hbM, $t2)[1]) === 0);
if ($t3) { break 1; }
do {
$t4 = $l5 + 28; if ($t4 + 4 > $__hbN) __oob($t4);
$l4 = unpack('V', $__hbM, $t4)[1];
$t5 = $l4;
if ($t5) { break 1; }
f198(($l5 + 8) & 0xFFFFFFFF, $l3, $l2, 0);
$t6 = $l5 + 12; if ($t6 + 4 > $__hbN) __oob($t6);
$l1 = unpack('V', $__hbM, $t6)[1];
$t7 = $l5 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
$l4 = unpack('V', $__hbM, $t7)[1];
break 3;
} while (false);
$t8 = $l5 + 20; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = f140(unpack('V', $__hbM, $t8)[1], $l4, $l3, $l2);
$l4 = $t9;
$l1 = $l2;
break 2;
} while (false);
f198($l5, $l3, $l2, 0);
$t10 = $l5 + 4; if ($t10 + 4 > $__hbN) __oob($t10);
$l1 = unpack('V', $__hbM, $t10)[1];
$t11 = $l5; if ($t11 + 4 > $__hbN) __oob($t11);
$l4 = unpack('V', $__hbM, $t11)[1];
} while (false);
do {
$t12 = $l4;
if ($t12) { break 1; }
$t13 = $l0 + 4; $t14 = $l3; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$l7 = 8;
break 3;
} while (false);
$t15 = $l0 + 4; $t16 = $l4; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$l6 = 0;
$l7 = 8;
$l2 = $l1;
break 2;
} while (false);
$l2 = 0;
} while (false);
$t17 = (($l0 + $l7) & 0xFFFFFFFF); $t18 = $l2; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = $l6; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$__hbG0 = ($l5 + 32) & 0xFFFFFFFF;
}

function f208($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l6 = 0;
$l5 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l5;
do {
do {
do {
do {
$l6 = __mul64($l4, $l1);
$t0 = ((__shru64($l6, 32)) & 0xFFFFFFFF);
if ($t0) { break 1; }
$l4 = ($l6 & 0xFFFFFFFF);
$t1 = ($l4 > ((2147483648 - $l3) & 0xFFFFFFFF));
if ($t1) { break 1; }
$t2 = $l4;
if ($t2) { break 2; }
$t3 = $l0 + 8; $t4 = $l3; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$l3 = 0;
$t5 = $l0 + 4; $t6 = 0; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
break 4;
} while (false);
$t7 = $l0 + 4; $t8 = 0; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
break 2;
} while (false);
f198(($l5 + 8) & 0xFFFFFFFF, $l3, $l4, $l2);
do {
$t9 = $l5 + 8; if ($t9 + 4 > $__hbN) __oob($t9);
$l2 = unpack('V', $__hbM, $t9)[1];
$t10 = ($l2 === 0);
if ($t10) { break 1; }
$t11 = $l0 + 8; $t12 = $l2; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0 + 4; $t14 = $l1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$l3 = 0;
break 3;
} while (false);
$t15 = $l0 + 8; $t16 = $l4; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0 + 4; $t18 = $l3; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
} while (false);
$l3 = 1;
} while (false);
$t19 = $l0; $t20 = $l3; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$__hbG0 = ($l5 + 16) & 0xFFFFFFFF;
}

function f209($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = ((unpack('V', $__hbM, $t0)[1]) <= $l3);
if ($t2) { break 1; }
f205(($l2 + 8) & 0xFFFFFFFF, $l1, $l3, 1, 1);
$t3 = $l2 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$l3 = unpack('V', $__hbM, $t3)[1];
$t4 = ($l3 !== 4294967295);
if ($t4) { break 2; }
$t5 = $l1 + 8; if ($t5 + 4 > $__hbN) __oob($t5);
$l3 = unpack('V', $__hbM, $t5)[1];
} while (false);
$t6 = $l0 + 4; $t7 = $l3; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = $l0; $t10 = unpack('V', $__hbM, $t8)[1]; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
$t11 = $l2 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
f2937($l3, unpack('V', $__hbM, $t11)[1]);
throw new \RuntimeException('wasm trap: unreachable');
}

function f210() {
global $__hbM, $__hbN;
global $__hbG0;
$l0 = 0;
$l1 = 0;
$l0 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l0;
f198(($l0 + 8) & 0xFFFFFFFF, 8, 456, 0);
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$__hbG0 = ($l0 + 16) & 0xFFFFFFFF;
return $l1;
}

function f211() {
global $__hbM, $__hbN;
global $__hbG0;
$l0 = 0;
$l1 = 0;
$l0 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l0;
f198(($l0 + 8) & 0xFFFFFFFF, 8, 408, 0);
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$__hbG0 = ($l0 + 16) & 0xFFFFFFFF;
return $l1;
}

function f212($l0, $l1, $l2) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = f2956(unpack('V', $__hbM, $t0)[1], unpack('V', $__hbM, $t1)[1], $l1, $l2);
return $t2;
}

function f213($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1; $t2 = 0; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
do {
do {
$t3 = ($l2 !== 1);
if ($t3) { break 1; }
$t4 = $l1 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
$l2 = unpack('V', $__hbM, $t4)[1];
$t5 = $l1 + 8; if ($t5 + 4 > $__hbN) __oob($t5);
$l3 = unpack('V', $__hbM, $t5)[1];
$t6 = $l1 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
$l1 = unpack('V', $__hbM, $t6)[1];
$t7 = ($l1 === 0);
if ($t7) { break 2; }
$t8 = $l0 + 8; $t9 = $l2; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0 + 4; $t11 = $l3; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0; $t13 = $l1; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
return;
} while (false);
$t14 = $l0; $t15 = 0; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
return;
} while (false);
while (true) {
do {
$t16 = $l2;
if ($t16) { break 1; }
$t17 = $l0 + 4; $t18 = 0; if ($t17 + 8 > $__hbN) __oob($t17);
__st64($__hbM, $t17, $t18);
$t19 = $l0; $t20 = $l3; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
return;
} while (false);
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t21 = $l3 + 408; if ($t21 + 4 > $__hbN) __oob($t21);
$l3 = unpack('V', $__hbM, $t21)[1];
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}

function f214($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l1 !== 1);
if ($t1) { break 1; }
$t2 = $l0 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = unpack('V', $__hbM, $t2)[1];
if ($t3) { break 1; }
$l2 = ($l0 + 8) & 0xFFFFFFFF;
$t4 = $l0 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
$l3 = unpack('V', $__hbM, $t4)[1];
while (true) {
$t5 = $l2; if ($t5 + 4 > $__hbN) __oob($t5);
$l2 = unpack('V', $__hbM, $t5)[1];
do {
$t6 = $l3;
if ($t6) { break 1; }
$t7 = $l0 + 8; $t8 = 0; if ($t7 + 8 > $__hbN) __oob($t7);
__st64($__hbM, $t7, $t8);
$t9 = $l0 + 4; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0; $t12 = 1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
break 3;
} while (false);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l2 = ($l2 + 408) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return ($l1) ? (($l0 + 4) & 0xFFFFFFFF) : 0;
}

function f215($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = $l1 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$l1 = unpack('V', $__hbM, $t2)[1];
do {
while (true) {
$t3 = $l3 + 402; if ($t3 + 2 > $__hbN) __oob($t3);
$t4 = ($l2 < ((ord($__hbM[$t3]) | (ord($__hbM[$t3 + 1]) << 8))));
if ($t4) { break 2; }
do {
$t5 = $l3 + 264; if ($t5 + 4 > $__hbN) __oob($t5);
$l4 = unpack('V', $__hbM, $t5)[1];
$t6 = $l4;
if ($t6) { break 1; }
$t7 = $l0 + 8; $t8 = $l1; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0 + 4; $t10 = $l3; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0; $t12 = 0; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
return;
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t13 = $l3 + 400; if ($t13 + 2 > $__hbN) __oob($t13);
$l2 = (ord($__hbM[$t13]) | (ord($__hbM[$t13 + 1]) << 8));
$l3 = $l4;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t14 = $l0 + 8; $t15 = $l2; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l0 + 4; $t17 = $l1; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l0; $t19 = $l3; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
}

function f216($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
$t0 = $l1 + 32; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l3;
if ($t1) { break 1; }
f213(($l2 + 20) & 0xFFFFFFFF, $l1);
do {
$t2 = $l2 + 20; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = ((unpack('V', $__hbM, $t2)[1]) === 0);
if ($t3) { break 1; }
f175(($l2 + 20) & 0xFFFFFFFF);
} while (false);
$t4 = $l0; $t5 = 0; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
break 2;
} while (false);
$t6 = $l1 + 32; $t7 = ($l3 + 4294967295) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
do {
$t8 = f214($l1);
$l1 = $t8;
$t9 = ($l1 === 0);
if ($t9) { break 1; }
f180(($l2 + 8) & 0xFFFFFFFF, $l1);
$t10 = $l2 + 16; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = $l0 + 8; $t12 = unpack('V', $__hbM, $t10)[1]; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l2 + 8; if ($t13 + 8 > $__hbN) __oob($t13);
$t14 = $l0; $t15 = unpack('P', $__hbM, $t13)[1]; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
break 2;
} while (false);
f2988(1065748);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f217($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
$t0 = ($l0 < 128);
if ($t0) { break 1; }
$l2 = ($l0 & 63) | 4294967168;
$l3 = $l0 >> (6 & 31);
do {
$t1 = ($l0 >= 2048);
if ($t1) { break 1; }
$t2 = $l1 + 1; $t3 = $l2; if ($t2 + 1 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255);
$t4 = $l1; $t5 = $l3 | 192; if ($t4 + 1 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255);
return;
} while (false);
$l4 = $l0 >> (12 & 31);
$l3 = ($l3 & 63) | 4294967168;
do {
$t6 = ($l0 > 65535);
if ($t6) { break 1; }
$t7 = $l1 + 2; $t8 = $l2; if ($t7 + 1 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255);
$t9 = $l1 + 1; $t10 = $l3; if ($t9 + 1 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255);
$t11 = $l1; $t12 = $l4 | 224; if ($t11 + 1 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255);
return;
} while (false);
$t13 = $l1 + 3; $t14 = $l2; if ($t13 + 1 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255);
$t15 = $l1 + 2; $t16 = $l3; if ($t15 + 1 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255);
$t17 = $l1 + 1; $t18 = ($l4 & 63) | 4294967168; if ($t17 + 1 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255);
$t19 = $l1; $t20 = ($l0 >> (18 & 31)) | 4294967280; if ($t19 + 1 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255);
return;
} while (false);
$t21 = $l1; $t22 = $l0; if ($t21 + 1 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255);
}

function f218($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
do {
while (true) {
f216(($l1 + 4) & 0xFFFFFFFF, $l0);
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 2; }
$t2 = $l1 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$l3 = unpack('V', $__hbM, $t2)[1];
f184(((($l2 + (__mul32($l3, 12))) & 0xFFFFFFFF) + 268) & 0xFFFFFFFF);
f145(($l2 + (__mul32($l3, 24))) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
}

function f219($l0, $l1) {
global $__hbM, $__hbN;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = unpack('V', $__hbM, $t0)[1];
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } elseif ($t1 === 4) { break 5; } elseif ($t1 === 5) { break 6; } elseif ($t1 === 6) { break 7; } elseif ($t1 === 7) { break 8; } elseif ($t1 === 8) { break 9; } elseif ($t1 === 9) { break 10; } elseif ($t1 === 10) { break 11; } elseif ($t1 === 11) { break 12; } elseif ($t1 === 12) { break 13; } elseif ($t1 === 13) { break 14; } elseif ($t1 === 14) { break 15; } elseif ($t1 === 15) { break 16; } elseif ($t1 === 16) { break 17; } elseif ($t1 === 17) { break 18; } elseif ($t1 === 18) { break 19; } elseif ($t1 === 19) { break 20; } elseif ($t1 === 20) { break 21; } elseif ($t1 === 21) { break 22; } elseif ($t1 === 22) { break 23; } elseif ($t1 === 23) { break 24; } elseif ($t1 === 24) { break 25; } else { break 1; }
} while (false);
$t2 = $l0 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l0 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = f2980($l1, unpack('V', $__hbM, $t2)[1], unpack('V', $__hbM, $t3)[1]);
$s0 = $t4;
return $s0;
} while (false);
$t5 = f3013(($l0 + 4) & 0xFFFFFFFF, $l1);
$s0 = $t5;
return $s0;
} while (false);
$t6 = f2980($l1, 1065764, 24);
$s0 = $t6;
return $s0;
} while (false);
$t7 = f2980($l1, 1065788, 27);
$s0 = $t7;
return $s0;
} while (false);
$t8 = f2980($l1, 1065815, 26);
$s0 = $t8;
return $s0;
} while (false);
$t9 = f2980($l1, 1065841, 25);
$s0 = $t9;
return $s0;
} while (false);
$t10 = f2980($l1, 1065866, 12);
$s0 = $t10;
return $s0;
} while (false);
$t11 = f2980($l1, 1065878, 19);
$s0 = $t11;
return $s0;
} while (false);
$t12 = f2980($l1, 1065897, 19);
$s0 = $t12;
return $s0;
} while (false);
$t13 = f2980($l1, 1065916, 14);
$s0 = $t13;
return $s0;
} while (false);
$t14 = f2980($l1, 1065930, 14);
$s0 = $t14;
return $s0;
} while (false);
$t15 = f2980($l1, 1065944, 12);
$s0 = $t15;
return $s0;
} while (false);
$t16 = f2980($l1, 1065956, 14);
$s0 = $t16;
return $s0;
} while (false);
$t17 = f2980($l1, 1065970, 14);
$s0 = $t17;
return $s0;
} while (false);
$t18 = f2980($l1, 1065984, 19);
$s0 = $t18;
return $s0;
} while (false);
$t19 = f2980($l1, 1066003, 26);
$s0 = $t19;
return $s0;
} while (false);
$t20 = f2980($l1, 1066029, 62);
$s0 = $t20;
return $s0;
} while (false);
$t21 = f2980($l1, 1066091, 20);
$s0 = $t21;
return $s0;
} while (false);
$t22 = f2980($l1, 1066111, 52);
$s0 = $t22;
return $s0;
} while (false);
$t23 = f2980($l1, 1066163, 44);
$s0 = $t23;
return $s0;
} while (false);
$t24 = f2980($l1, 1066207, 36);
$s0 = $t24;
return $s0;
} while (false);
$t25 = f2980($l1, 1066243, 14);
$s0 = $t25;
return $s0;
} while (false);
$t26 = f2980($l1, 1066257, 19);
$s0 = $t26;
return $s0;
} while (false);
$t27 = f2980($l1, 1066276, 28);
$s0 = $t27;
return $s0;
} while (false);
$t28 = f2980($l1, 1066304, 24);
return $t28;
}

function f220($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = f3011(unpack('V', $__hbM, $t0)[1], unpack('V', $__hbM, $t1)[1], $l1);
return $t2;
}

function f221($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l0; $t1 = 5; if ($t0 + 1 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255);
$t2 = $l1 + 12; if ($t2 + 8 > $__hbN) __oob($t2);
$t3 = $l2 + 4; $t4 = unpack('P', $__hbM, $t2)[1]; if ($t3 + 8 > $__hbN) __oob($t3);
__st64($__hbM, $t3, $t4);
$t5 = $l2 + 1; if ($t5 + 8 > $__hbN) __oob($t5);
$t6 = $l0 + 1; $t7 = unpack('P', $__hbM, $t5)[1]; if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
$t8 = $l1 + 20; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = $l2 + 12; $t10 = unpack('V', $__hbM, $t8)[1]; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l2 + 8; if ($t11 + 8 > $__hbN) __oob($t11);
$t12 = $l0 + 8; $t13 = unpack('P', $__hbM, $t11)[1]; if ($t12 + 8 > $__hbN) __oob($t12);
__st64($__hbM, $t12, $t13);
do {
$t14 = $l1; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = ((unpack('V', $__hbM, $t14)[1]) === 4294967295);
if ($t15) { break 1; }
f184($l1);
} while (false);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f222($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l0 = unpack('V', $__hbM, $t0)[1];
$t1 = $l2 + 56; $t2 = 0; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l2 + 48; $t4 = 4294967296; if ($t3 + 8 > $__hbN) __oob($t3);
__st64($__hbM, $t3, $t4);
$t5 = $l2 + 28; $t6 = 1066328; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l2 + 32; $t8 = 1610612768; if ($t7 + 8 > $__hbN) __oob($t7);
__st64($__hbM, $t7, $t8);
$t9 = $l2 + 24; $t10 = ($l2 + 48) & 0xFFFFFFFF; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
do {
$t11 = f219($l0, ($l2 + 24) & 0xFFFFFFFF);
$t12 = ($t11 === 0);
if ($t12) { break 1; }
f2990(1066368, 55, ($l2 + 63) & 0xFFFFFFFF, 1066352, 1066424);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t13 = $l2 + 56; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l2 + 16; $t15 = unpack('V', $__hbM, $t13)[1]; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l2 + 48; if ($t16 + 8 > $__hbN) __oob($t16);
$t17 = $l2 + 8; $t18 = unpack('P', $__hbM, $t16)[1]; if ($t17 + 8 > $__hbN) __oob($t17);
__st64($__hbM, $t17, $t18);
$t19 = $l2 + 44; $t20 = 7; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l2 + 40; $t22 = ($l0 + 16) & 0xFFFFFFFF; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l2 + 36; $t24 = 7; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l2 + 32; $t26 = ($l0 + 12) & 0xFFFFFFFF; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l2 + 28; $t28 = 8; if ($t27 + 4 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255); $__hbM[$t27 + 1] = chr(($t28 >> 8) & 255); $__hbM[$t27 + 2] = chr(($t28 >> 16) & 255); $__hbM[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l2 + 24; $t30 = ($l2 + 8) & 0xFFFFFFFF; if ($t29 + 4 > $__hbN) __oob($t29);
$__hbM[$t29] = chr($t30 & 255); $__hbM[$t29 + 1] = chr(($t30 >> 8) & 255); $__hbM[$t29 + 2] = chr(($t30 >> 16) & 255); $__hbM[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = f212($l1, 1064291, ($l2 + 24) & 0xFFFFFFFF);
$l0 = $t31;
f184(($l2 + 8) & 0xFFFFFFFF);
$__hbG0 = ($l2 + 64) & 0xFFFFFFFF;
return $l0;
}

function f223($l0, $l1) {
$t0 = f2980($l1, 1066440, 5);
return $t0;
}

function f224($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
do {
do {
$t1 = ($l1 >= 128);
if ($t1) { break 1; }
$l3 = 1;
break 2;
} while (false);
do {
$t2 = ($l1 >= 2048);
if ($t2) { break 1; }
$l3 = 2;
break 2;
} while (false);
$l3 = (($l1 < 65536)) ? 3 : 4;
} while (false);
f179($l0, $l3);
$t3 = $l0 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
f217($l1, ((unpack('V', $__hbM, $t3)[1]) + $l2) & 0xFFFFFFFF);
$t4 = $l0 + 8; $t5 = ($l3 + $l2) & 0xFFFFFFFF; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
return 0;
}

function f225($l0, $l1, $l2) {
f153($l0, $l1, $l2);
return 0;
}

function f226($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0 + 16; $t1 = $l1; if ($t0 + 8 > $__hbN) __oob($t0);
__st64($__hbM, $t0, $t1);
$t2 = $l0; $t3 = 2; if ($t2 + 1 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255);
$t4 = $l0 + 8; $t5 = __shru64($l1, 63); if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
}

function f227($l0, $l1, $l2) {
global $__hbM, $__hbN;
$t0 = $l0 + 20; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l0 + 12; $t3 = 0; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0; $t5 = 4294967295; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
}

function f228($l0, $l1, $l2) {
f197($l0, ($l1 & 1) ? $l2 : 0);
}

function f229($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l2;
$l3 = -1;
do {
$t0 = __ltu64(-9007199254740993, ((unpack('q', pack('e', $l1))[1]) << (1 & 63)));
if ($t0) { break 1; }
$t1 = $l2 + 16; $t2 = $l1; if ($t1 + 8 > $__hbN) __oob($t1);
__stb($__hbM, $t1, pack('e', $t2));
$l3 = 2;
} while (false);
$t3 = $l2 + 8; $t4 = $l3; if ($t3 + 8 > $__hbN) __oob($t3);
__st64($__hbM, $t3, $t4);
$t5 = $l2 + 24; $t6 = 0; if ($t5 + 1 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255);
f144($l0, ($l2 + 8) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF);
$__hbG0 = ($l2 + 48) & 0xFFFFFFFF;
}

function f230($l0, $l1, $l2) {
$t0 = f2956($l0, 1066328, $l1, $l2);
return $t0;
}

function f231($l0, $l1, $l2, $l3) {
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
$l5 = ((($l2 & 0xFFFFFFFF)) + 4294966221) & 0xFFFFFFFF;
$l6 = __mul32($l5, 315653);
do {
do {
$t0 = $l3;
if ($t0) { break 1; }
$l3 = (__s32((($l6 + 4294836224) & 0xFFFFFFFF)) >> (20 & 31)) & 0xFFFFFFFF;
f232(($l4 + 48) & 0xFFFFFFFF, $l3 ^ 4294967295);
$t1 = $l4 + 48; if ($t1 + 8 > $__hbN) __oob($t1);
$l2 = unpack('P', $__hbM, $t1)[1];
$t2 = $l4 + 56; if ($t2 + 8 > $__hbN) __oob($t2);
$l5 = (((((__mul32($l3, 16559509)) + 16559509) & 0xFFFFFFFF) >> (16 & 31)) + $l5) & 0xFFFFFFFF;
f233(($l4 + 48) & 0xFFFFFFFF, $l2, unpack('P', $__hbM, $t2)[1], $l1 << (((($l5 + 7) & 0xFFFFFFFF)) & 63));
$t3 = $l4 + 48; if ($t3 + 8 > $__hbN) __oob($t3);
$l9 = unpack('P', $__hbM, $t3)[1];
$t4 = $l4 + 56; if ($t4 + 8 > $__hbN) __oob($t4);
$l1 = ($l9 << (58 & 63)) | (__shru64((unpack('P', $__hbM, $t4)[1]), 6));
f3028(($l4 + 32) & 0xFFFFFFFF, $l1, 0, 10, 0);
$l2 = __shru64($l2, (((0 - $l5) & 0xFFFFFFFF)));
$l10 = __shru64($l2, 1);
f3028(($l4 + 16) & 0xFFFFFFFF, __sub64($l1, $l10), 0, 10, 0);
$l7 = (int)(__ltu64(($l1 ^ -1), $l2));
$l5 = $l7 | ((int)(__ltu64($l1, $l10)));
$t5 = $l4 + 40; if ($t5 + 8 > $__hbN) __oob($t5);
$t6 = $l4 + 32; if ($t6 + 8 > $__hbN) __oob($t6);
$l1 = unpack('P', $__hbM, $t6)[1];
$l6 = (((__add64((unpack('P', $__hbM, $t5)[1]), (((int)(__ltu64((__add64($l1, 9223372036854775806)), $l1)))))) & 0xFFFFFFFF)) & 255;
$t7 = $l4 + 24; if ($t7 + 8 > $__hbN) __oob($t7);
$t8 = $l4 + 16; if ($t8 + 8 > $__hbN) __oob($t8);
$l1 = unpack('P', $__hbM, $t8)[1];
$l8 = (((__add64((unpack('P', $__hbM, $t7)[1]), (((int)(__ltu64((__add64($l1, -2)), $l1)))))) & 0xFFFFFFFF)) & 255;
$l6 = (($l6 > $l8)) ? $l6 : $l8;
$l1 = __add64((__shru64($l9, 6)), $l7);
break 2;
} while (false);
$l3 = (__s32($l6) >> (20 & 31)) & 0xFFFFFFFF;
f232(($l4 + 48) & 0xFFFFFFFF, $l3 ^ 4294967295);
$t9 = $l4 + 48; if ($t9 + 8 > $__hbN) __oob($t9);
$l9 = unpack('P', $__hbM, $t9)[1];
$t10 = $l4 + 56; if ($t10 + 8 > $__hbN) __oob($t10);
$l5 = (((((__mul32($l3, 16559509)) + 16559509) & 0xFFFFFFFF) >> (16 & 31)) + $l5) & 0xFFFFFFFF;
f233(($l4 + 48) & 0xFFFFFFFF, $l9, unpack('P', $__hbM, $t10)[1], $l1 << (((($l5 + 7) & 0xFFFFFFFF)) & 63));
$t11 = $l4 + 48; if ($t11 + 8 > $__hbN) __oob($t11);
$l10 = unpack('P', $__hbM, $t11)[1];
$t12 = $l4 + 56; if ($t12 + 8 > $__hbN) __oob($t12);
$l2 = ($l10 << (58 & 63)) | (__shru64((unpack('P', $__hbM, $t12)[1]), 6));
f3028($l4, $l2, 0, 10, 0);
$l1 = __add64((__shru64($l9, (((0 - $l5) & 0xFFFFFFFF)))), (($l1 ^ -1) & 1));
$l6 = (int)(__ltu64(($l2 ^ -1), $l1));
$l5 = $l6 | ((int)(__ltu64($l2, $l1)));
$l1 = __add64((__shru64($l10, 6)), $l6);
$t13 = $l4 + 8; if ($t13 + 8 > $__hbN) __oob($t13);
$t14 = $l4; if ($t14 + 8 > $__hbN) __oob($t14);
$l9 = unpack('P', $__hbM, $t14)[1];
$l6 = (($l2 === 4611686018427387904)) ? 2 : (((__add64((unpack('P', $__hbM, $t13)[1]), (((int)(__ltu64((__add64($l9, -9223372036854775802)), $l9)))))) & 0xFFFFFFFF));
} while (false);
$t15 = $l0 + 12; $t16 = $l6; if ($t15 + 1 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255);
$t17 = $l0 + 8; $t18 = $l3; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = $l1; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$t21 = $l0 + 13; $t22 = $l5 ^ 1; if ($t21 + 1 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255);
$__hbG0 = ($l4 + 64) & 0xFFFFFFFF;
}

function f232($l0, $l1) {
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
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$l3 = ($l1 + 303) & 0xFFFFFFFF;
$l4 = __divu($l3, 28);
$l5 = ($l4 << (4 & 31)) & 0xFFFFFFFF;
$t0 = $l5 + 1066896; if ($t0 + 8 > $__hbN) __oob($t0);
$l6 = unpack('P', $__hbM, $t0)[1];
$t1 = (((($l3 - (__mul32($l4, 28))) & 0xFFFFFFFF) << (3 & 31)) & 0xFFFFFFFF) + 1066664; if ($t1 + 8 > $__hbN) __oob($t1);
$l7 = unpack('P', $__hbM, $t1)[1];
f3028($l2, $l6, 0, $l7, 0);
$t2 = $l5 + 1066888; if ($t2 + 8 > $__hbN) __oob($t2);
$l8 = unpack('P', $__hbM, $t2)[1];
f3028(($l2 + 16) & 0xFFFFFFFF, $l8, 0, $l7, 0);
do {
$l9 = __mul64($l8, $l7);
$t3 = $l2 + 8; if ($t3 + 8 > $__hbN) __oob($t3);
$l8 = __add64($l9, (unpack('P', $__hbM, $t3)[1]));
$t4 = $l2 + 24; if ($t4 + 8 > $__hbN) __oob($t4);
$l9 = __add64((((int)(__ltu64($l8, $l9)))), (unpack('P', $__hbM, $t4)[1]));
$t5 = ($l9 < 0);
if ($t5) { break 1; }
$l9 = ($l9 << (1 & 63)) | (__shru64($l8, 63));
$l8 = ($l8 << (1 & 63)) | (__shru64((__mul64($l6, $l7)), 63));
} while (false);
$t6 = $l0; $t7 = $l9; if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
$l1 = ($l1 + 293) & 0xFFFFFFFF;
$t8 = (($l1 >> (3 & 31)) & 536870908) + 1067256; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = $l0 + 8; $t10 = __sub64($l8, ((((unpack('V', $__hbM, $t8)[1]) >> ($l1 & 31)) & 1))); if ($t9 + 8 > $__hbN) __oob($t9);
__st64($__hbM, $t9, $t10);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f233($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l4 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l4;
f3028($l4, $l3, 0, $l1, 0);
f3028(($l4 + 16) & 0xFFFFFFFF, $l3, 0, $l2, 0);
$t0 = $l4 + 24; if ($t0 + 8 > $__hbN) __oob($t0);
$l3 = unpack('P', $__hbM, $t0)[1];
$t1 = $l4; if ($t1 + 8 > $__hbN) __oob($t1);
$l1 = __add64($l3, (unpack('P', $__hbM, $t1)[1]));
$t2 = $l0 + 8; $t3 = $l1; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
$t4 = $l4 + 8; if ($t4 + 8 > $__hbN) __oob($t4);
$t5 = $l0; $t6 = __add64((((int)(__ltu64($l1, $l3)))), (unpack('P', $__hbM, $t4)[1])); if ($t5 + 8 > $__hbN) __oob($t5);
__st64($__hbM, $t5, $t6);
$__hbG0 = ($l4 + 32) & 0xFFFFFFFF;
}

function f234($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l2 = 0;
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
$l1 = unpack('V', $__hbM, $t1)[1];
$t2 = (__s32((unpack('V', $__hbM, $t0)[1])) > __s32($l1));
if ($t2) { break 1; }
$t3 = $l0 + 8; if ($t3 + 1 > $__hbN) __oob($t3);
$l2 = ord($__hbM[$t3]);
$t4 = (($l0 + (($l2) ? 0 : 4)) & 0xFFFFFFFF); if ($t4 + 4 > $__hbN) __oob($t4);
$l0 = unpack('V', $__hbM, $t4)[1];
do {
$t5 = $l2;
if ($t5) { break 1; }
$s0 = (int)((__s32($l1) <= __s32($l0)));
return $s0;
} while (false);
$l2 = (int)((__s32($l1) < __s32($l0)));
} while (false);
return $l2;
}

function f235($l0, $l1) {
global $__hbM, $__hbN;
$l1 = __add64((__mul64((__shru64((__mul64($l1, 109951163)), 40)), 4294957296)), $l1);
$l1 = __add64((__mul64(((__shru64((__mul64($l1, 5243)), 19)) & 545460846719), 65436)), $l1);
$l1 = __add64((__mul64(((__shru64((__mul64($l1, 103)), 10)) & 4222189076152335), 246)), $l1);
$l1 = ((($l1 << (56 & 63)) | (($l1 & 65280) << (40 & 63))) | ((($l1 & 16711680) << (24 & 63)) | (($l1 & 4278190080) << (8 & 63)))) | ((((__shru64($l1, 8)) & 4278190080) | ((__shru64($l1, 24)) & 16711680)) | (((__shru64($l1, 40)) & 65280) | (__shru64($l1, 56))));
$t0 = $l0; $t1 = $l1; if ($t0 + 8 > $__hbN) __oob($t0);
__st64($__hbM, $t0, $t1);
$t2 = $l0 + 8; $t3 = ((70 - (((__clz64((($l1 << (1 & 63)) | 1))) & 0xFFFFFFFF))) & 0xFFFFFFFF) >> (3 & 31); if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
}

function f236($l0, $l1) {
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
$l2 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l1; $t1 = 45; if ($t0 + 1 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255);
$l9 = unpack('q', pack('e', $l0))[1];
$l10 = $l9 & 4503599627370495;
$l3 = ($l1 + (((__shru64($l9, 63)) & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
do {
do {
do {
$l9 = (__shru64($l9, 52)) & 2047;
$t2 = ($l9 !== 0);
if ($t2) { break 1; }
$t3 = ($l10 === 0);
if ($t3) { break 3; }
f231(($l2 + 32) & 0xFFFFFFFF, $l10, 1, 1);
$t4 = $l2 + 45; if ($t4 + 1 > $__hbN) __oob($t4);
$t5 = $l2 + 44; if ($t5 + 1 > $__hbN) __oob($t5);
$t6 = $l2 + 32; if ($t6 + 8 > $__hbN) __oob($t6);
$l9 = __add64(((__sub64(0, (ord($__hbM[$t4])))) & (ord($__hbM[$t5]))), (__mul64((unpack('P', $__hbM, $t6)[1]), 10)));
$t7 = $l2 + 40; if ($t7 + 4 > $__hbN) __oob($t7);
$l1 = unpack('V', $__hbM, $t7)[1];
while (true) {
do {
$t8 = ($l9 < 1000000000000000);
if ($t8) { break 1; }
f3028($l2, $l9, 0, 1844674407370955162, 0);
$t9 = $l2 + 8; if ($t9 + 8 > $__hbN) __oob($t9);
$l10 = unpack('P', $__hbM, $t9)[1];
$l9 = __add64((__mul64($l10, -10)), $l9);
$l4 = (int)(($l9 !== 0));
$l5 = ($l9 & 0xFFFFFFFF);
break 4;
} while (false);
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l9 = __mul64($l9, 10);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f231(($l2 + 32) & 0xFFFFFFFF, $l10 | 4503599627370496, $l9, (int)(($l10 !== 0)));
$t10 = $l2 + 45; if ($t10 + 1 > $__hbN) __oob($t10);
$l4 = ord($__hbM[$t10]);
$t11 = $l2 + 44; if ($t11 + 1 > $__hbN) __oob($t11);
$l5 = ord($__hbM[$t11]);
$t12 = $l2 + 40; if ($t12 + 4 > $__hbN) __oob($t12);
$l1 = unpack('V', $__hbM, $t12)[1];
$t13 = $l2 + 32; if ($t13 + 8 > $__hbN) __oob($t13);
$l10 = unpack('P', $__hbM, $t13)[1];
} while (false);
$l6 = (int)(($l10 > 999999999999999));
$l1 = ((($l1 + $l6) & 0xFFFFFFFF) + 15) & 0xFFFFFFFF;
$t14 = $l2 + 28; $t15 = $l1; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$l9 = __divu64($l10, 100000000);
f235(($l2 + 32) & 0xFFFFFFFF, $l9 & 4294967295);
$t16 = $l2 + 32; if ($t16 + 8 > $__hbN) __oob($t16);
$l11 = unpack('P', $__hbM, $t16)[1];
do {
do {
$l9 = __sub64($l10, (__mul64($l9, 100000000)));
$t17 = (((int)(($l9 === 0))) === 0);
if ($t17) { break 1; }
$t18 = $l2 + 40; if ($t18 + 4 > $__hbN) __oob($t18);
$l7 = unpack('V', $__hbM, $t18)[1];
$l9 = 3472328296227680304;
break 2;
} while (false);
f235(($l2 + 32) & 0xFFFFFFFF, $l9);
$t19 = $l2 + 40; if ($t19 + 4 > $__hbN) __oob($t19);
$l7 = ((unpack('V', $__hbM, $t19)[1]) + 8) & 0xFFFFFFFF;
$t20 = $l2 + 32; if ($t20 + 8 > $__hbN) __oob($t20);
$l9 = __add64((unpack('P', $__hbM, $t20)[1]), 3472328296227680304);
} while (false);
$l8 = ($l3 + $l6) & 0xFFFFFFFF;
$t21 = $l8 + 16; $t22 = ($l5 + 48) & 0xFFFFFFFF; if ($t21 + 1 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255);
$t23 = $l8 + 8; $t24 = $l9; if ($t23 + 8 > $__hbN) __oob($t23);
__st64($__hbM, $t23, $t24);
$t25 = $l8; $t26 = __add64($l11, 3472328296227680304); if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
$l8 = ((($l4 & 1) ? 17 : $l7) + $l6) & 0xFFFFFFFF;
$l6 = ($l8 + 4294967295) & 0xFFFFFFFF;
do {
$t27 = f234(1066448, ($l2 + 28) & 0xFFFFFFFF);
$t28 = $t27;
if ($t28) { break 1; }
$t29 = $l3 + 1; if ($t29 + 1 > $__hbN) __oob($t29);
$l8 = ord($__hbM[$t29]);
$t30 = $l3 + 1; $t31 = 46; if ($t30 + 1 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255);
$t32 = $l3; $t33 = $l8; if ($t32 + 1 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255);
$l6 = ((($l3 + $l6) & 0xFFFFFFFF) + ((int)(($l6 > 1)))) & 0xFFFFFFFF;
$l3 = (__s32($l1) >> (31 & 31)) & 0xFFFFFFFF;
$l3 = (($l1 ^ $l3) - $l3) & 0xFFFFFFFF;
$l8 = ($l6 + ((int)((__s32($l3) > __s32(9))))) & 0xFFFFFFFF;
$l4 = (__mul32($l3, 5243)) >> (19 & 31);
$t34 = $l8 + 1; $t35 = ($l4 + 48) & 0xFFFFFFFF; if ($t34 + 1 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255);
$l8 = ((($l8 + 1) & 0xFFFFFFFF) + ((int)((__s32($l3) > __s32(99))))) & 0xFFFFFFFF;
$t36 = (((((__mul32($l4, 4294967096)) + (($l3 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 1066460) & 0xFFFFFFFF); if ($t36 + 2 > $__hbN) __oob($t36);
$t37 = $l8; $t38 = (ord($__hbM[$t36]) | (ord($__hbM[$t36 + 1]) << 8)); if ($t37 + 2 > $__hbN) __oob($t37);
$__hbM[$t37] = chr($t38 & 255); $__hbM[$t37 + 1] = chr(($t38 >> 8) & 255);
$t39 = $l6; $t40 = ((__s32($l1) > __s32(4294967295))) ? 11109 : 11621; if ($t39 + 2 > $__hbN) __oob($t39);
$__hbM[$t39] = chr($t40 & 255); $__hbM[$t39 + 1] = chr(($t40 >> 8) & 255);
$l1 = ($l8 + 2) & 0xFFFFFFFF;
break 3;
} while (false);
do {
do {
$t41 = (__s32((($l8 + 4294967294) & 0xFFFFFFFF)) <= __s32($l1));
if ($t41) { break 1; }
$l4 = ($l3 + 1) & 0xFFFFFFFF;
$t42 = (__s32($l1) > __s32(4294967295));
if ($t42) { break 2; }
$l1 = (1 - $l1) & 0xFFFFFFFF;
$l8 = ($l3 + $l1) & 0xFFFFFFFF;
do {
$t43 = ($l6 === 0);
if ($t43) { break 1; }
__copy($__hbM, $l8, $l4, $l6);
} while (false);
do {
$t44 = ($l1 === 0);
if ($t44) { break 1; }
__fill($__hbM, $l3, 48, $l1);
} while (false);
$t45 = $l3 + 1; $t46 = 46; if ($t45 + 1 > $__hbN) __oob($t45);
$__hbM[$t45] = chr($t46 & 255);
$l1 = ($l8 + $l6) & 0xFFFFFFFF;
break 4;
} while (false);
do {
$t47 = ($l6 === 0);
if ($t47) { break 1; }
__copy($__hbM, $l3, ($l3 + 1) & 0xFFFFFFFF, $l6);
} while (false);
do {
$l8 = ($l1 + 3) & 0xFFFFFFFF;
$l4 = ($l8 - $l6) & 0xFFFFFFFF;
$t48 = ($l4 === 0);
if ($t48) { break 1; }
__fill($__hbM, ($l3 + $l6) & 0xFFFFFFFF, 48, $l4);
} while (false);
$t49 = (((($l3 + $l1) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF); $t50 = 46; if ($t49 + 1 > $__hbN) __oob($t49);
$__hbM[$t49] = chr($t50 & 255);
$l1 = ($l3 + $l8) & 0xFFFFFFFF;
break 3;
} while (false);
do {
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t51 = ($l1 === 0);
if ($t51) { break 1; }
__copy($__hbM, $l3, $l4, $l1);
} while (false);
$t52 = (($l3 + $l1) & 0xFFFFFFFF); $t53 = 46; if ($t52 + 1 > $__hbN) __oob($t52);
$__hbM[$t52] = chr($t53 & 255);
$l1 = ($l3 + $l8) & 0xFFFFFFFF;
break 2;
} while (false);
$t54 = $l3 + 2; $t55 = 48; if ($t54 + 1 > $__hbN) __oob($t54);
$__hbM[$t54] = chr($t55 & 255);
$t56 = $l3; $t57 = 11824; if ($t56 + 2 > $__hbN) __oob($t56);
$__hbM[$t56] = chr($t57 & 255); $__hbM[$t56 + 1] = chr(($t57 >> 8) & 255);
$l1 = ($l3 + 3) & 0xFFFFFFFF;
} while (false);
$__hbG0 = ($l2 + 48) & 0xFFFFFFFF;
return $l1;
}

function f237($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbM, $__hbN;
global $__hbG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l6 = ($__hbG0 - 96) & 0xFFFFFFFF;
$__hbG0 = $l6;
$l7 = 0;
$t0 = $l6 + 12; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 4; $t3 = 4294967296; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
__copy($__hbM, ($l6 + 16) & 0xFFFFFFFF, $l3, 64);
do {
while (true) {
f238(($l6 + 84) & 0xFFFFFFFF, ($l6 + 16) & 0xFFFFFFFF);
$t4 = $l6 + 84; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = ((unpack('V', $__hbM, $t4)[1]) !== 1);
if ($t5) { break 2; }
$t6 = $l6 + 88; if ($t6 + 4 > $__hbN) __oob($t6);
$l3 = ((unpack('V', $__hbM, $t6)[1]) - $l7) & 0xFFFFFFFF;
$l8 = ($l1 + $l7) & 0xFFFFFFFF;
$t7 = $l6 + 92; if ($t7 + 4 > $__hbN) __oob($t7);
$l7 = unpack('V', $__hbM, $t7)[1];
f2949(($l6 + 4) & 0xFFFFFFFF, $l8, $l3);
$t8 = ($l5 === 0);
if ($t8) { continue 1; }
$t9 = f2823(($l6 + 4) & 0xFFFFFFFF);
f239($t9, $l4, $l5);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2949(($l6 + 4) & 0xFFFFFFFF, ($l1 + $l7) & 0xFFFFFFFF, ($l2 - $l7) & 0xFFFFFFFF);
$t10 = $l6 + 12; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = $l0 + 8; $t12 = unpack('V', $__hbM, $t10)[1]; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l6 + 4; if ($t13 + 8 > $__hbN) __oob($t13);
$t14 = $l0; $t15 = unpack('P', $__hbM, $t13)[1]; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$__hbG0 = ($l6 + 96) & 0xFFFFFFFF;
}

function f238($l0, $l1) {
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
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = unpack('V', $__hbM, $t0)[1];
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } else { break 1; }
} while (false);
$t2 = $l1 + 12; if ($t2 + 1 > $__hbN) __oob($t2);
$l3 = ord($__hbM[$t2]);
$t3 = $l1 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$l4 = unpack('V', $__hbM, $t3)[1];
$t4 = $l1 + 48; if ($t4 + 4 > $__hbN) __oob($t4);
$l5 = unpack('V', $__hbM, $t4)[1];
$t5 = $l1 + 52; if ($t5 + 4 > $__hbN) __oob($t5);
$l6 = unpack('V', $__hbM, $t5)[1];
$t6 = $l1 + 14; if ($t6 + 1 > $__hbN) __oob($t6);
$l7 = (ord($__hbM[$t6])) & 1;
do {
while (true) {
$l8 = 0;
$t7 = $l7;
if ($t7) { break 2; }
$l9 = $l3 ^ 1;
$t8 = $l1 + 12; $t9 = $l9; if ($t8 + 1 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255);
f746(($l2 + 8) & 0xFFFFFFFF, $l4, $l5, $l6);
$t10 = $l2 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l10 = unpack('V', $__hbM, $t10)[1];
$t11 = ($l10 === 0);
if ($t11) { break 5; }
$t12 = $l2 + 12; if ($t12 + 4 > $__hbN) __oob($t12);
$l11 = unpack('V', $__hbM, $t12)[1];
$t13 = $l2 + 24; $t14 = $l10; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l2 + 28; $t16 = ($l10 + $l11) & 0xFFFFFFFF; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
f634($l2, ($l2 + 24) & 0xFFFFFFFF);
do {
do {
do {
do {
do {
$t17 = $l2; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = (((unpack('V', $__hbM, $t17)[1]) & 1) === 0);
if ($t18) { break 1; }
$t19 = $l3 & 1;
if ($t19) { break 2; }
do {
$t20 = $l2 + 4; if ($t20 + 4 > $__hbN) __oob($t20);
$l3 = unpack('V', $__hbM, $t20)[1];
$t21 = ($l3 >= 128);
if ($t21) { break 1; }
$l3 = 1;
break 5;
} while (false);
$t22 = ($l3 >= 2048);
if ($t22) { break 3; }
$l3 = 2;
break 4;
} while (false);
$t23 = (($l3 & 1) === 0);
if ($t23) { break 4; }
} while (false);
$t24 = $l0 + 8; $t25 = $l4; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l0 + 4; $t27 = $l4; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
$l8 = 1;
break 5;
} while (false);
$l3 = (($l3 < 65536)) ? 3 : 4;
} while (false);
$l4 = ($l3 + $l4) & 0xFFFFFFFF;
$t28 = $l1 + 4; $t29 = $l4; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
$l3 = $l9;
continue 2;
} while (false);
break;
}
$t30 = $l1 + 14; $t31 = 1; if ($t30 + 1 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255);
} while (false);
$t32 = $l0; $t33 = $l8; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
break 4;
} while (false);
do {
$t34 = $l1 + 52; if ($t34 + 4 > $__hbN) __oob($t34);
$l4 = unpack('V', $__hbM, $t34)[1];
$t35 = $l1 + 4; if ($t35 + 4 > $__hbN) __oob($t35);
$l3 = unpack('V', $__hbM, $t35)[1];
$t36 = ($l4 > $l3);
if ($t36) { break 1; }
$t37 = $l0; $t38 = 0; if ($t37 + 4 > $__hbN) __oob($t37);
$__hbM[$t37] = chr($t38 & 255); $__hbM[$t37 + 1] = chr(($t38 >> 8) & 255); $__hbM[$t37 + 2] = chr(($t38 >> 16) & 255); $__hbM[$t37 + 3] = chr(($t38 >> 24) & 255);
break 4;
} while (false);
$t39 = $l1 + 12; if ($t39 + 1 > $__hbN) __oob($t39);
$t40 = $l1 + 48; if ($t40 + 4 > $__hbN) __oob($t40);
f401(($l2 + 16) & 0xFFFFFFFF, ord($__hbM[$t39]), ((unpack('V', $__hbM, $t40)[1]) + $l3) & 0xFFFFFFFF, ($l4 - $l3) & 0xFFFFFFFF);
$l10 = 0;
do {
$t41 = $l2 + 16; if ($t41 + 4 > $__hbN) __oob($t41);
$t42 = ((unpack('V', $__hbM, $t41)[1]) !== 1);
if ($t42) { break 1; }
$t43 = $l2 + 20; if ($t43 + 4 > $__hbN) __oob($t43);
$l4 = ((unpack('V', $__hbM, $t43)[1]) + $l3) & 0xFFFFFFFF;
$t44 = $l0 + 4; $t45 = $l4; if ($t44 + 4 > $__hbN) __oob($t44);
$__hbM[$t44] = chr($t45 & 255); $__hbM[$t44 + 1] = chr(($t45 >> 8) & 255); $__hbM[$t44 + 2] = chr(($t45 >> 16) & 255); $__hbM[$t44 + 3] = chr(($t45 >> 24) & 255);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$t46 = $l0 + 8; $t47 = $l4; if ($t46 + 4 > $__hbN) __oob($t46);
$__hbM[$t46] = chr($t47 & 255); $__hbM[$t46 + 1] = chr(($t47 >> 8) & 255); $__hbM[$t46 + 2] = chr(($t47 >> 16) & 255); $__hbM[$t46 + 3] = chr(($t47 >> 24) & 255);
$l10 = 1;
} while (false);
$t48 = $l0; $t49 = $l10; if ($t48 + 4 > $__hbN) __oob($t48);
$__hbM[$t48] = chr($t49 & 255); $__hbM[$t48 + 1] = chr(($t49 >> 8) & 255); $__hbM[$t48 + 2] = chr(($t49 >> 16) & 255); $__hbM[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l1 + 4; $t51 = $l4; if ($t50 + 4 > $__hbN) __oob($t50);
$__hbM[$t50] = chr($t51 & 255); $__hbM[$t50 + 1] = chr(($t51 >> 8) & 255); $__hbM[$t50 + 2] = chr(($t51 >> 16) & 255); $__hbM[$t50 + 3] = chr(($t51 >> 24) & 255);
break 3;
} while (false);
$l4 = ($l1 + 8) & 0xFFFFFFFF;
$t52 = $l1 + 60; if ($t52 + 4 > $__hbN) __oob($t52);
$l3 = unpack('V', $__hbM, $t52)[1];
$t53 = $l1 + 56; if ($t53 + 4 > $__hbN) __oob($t53);
$l10 = unpack('V', $__hbM, $t53)[1];
$t54 = $l1 + 52; if ($t54 + 4 > $__hbN) __oob($t54);
$l11 = unpack('V', $__hbM, $t54)[1];
$t55 = $l1 + 48; if ($t55 + 4 > $__hbN) __oob($t55);
$l9 = unpack('V', $__hbM, $t55)[1];
do {
$t56 = $l1 + 36; if ($t56 + 4 > $__hbN) __oob($t56);
$t57 = ((unpack('V', $__hbM, $t56)[1]) === 4294967295);
if ($t57) { break 1; }
f506($l0, $l4, $l9, $l11, $l10, $l3, 0);
break 3;
} while (false);
f506($l0, $l4, $l9, $l11, $l10, $l3, 1);
break 2;
} while (false);
f2984($l5, $l6, $l4, $l6, 1090844);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f239($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
f2840($l0, $l2);
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
do {
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = ($l2 === 0);
if ($t2) { break 1; }
$t3 = $l0 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
__copy($__hbM, ((unpack('V', $__hbM, $t3)[1]) + $l3) & 0xFFFFFFFF, $l1, $l2);
} while (false);
$t4 = $l0 + 8; if ($t4 + 4 > $__hbN) __oob($t4);
$l3 = unpack('V', $__hbM, $t4)[1];
} while (false);
$t5 = $l0 + 8; $t6 = ($l3 + $l2) & 0xFFFFFFFF; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
}

function f240($l0, $l1, $l2, $l3, $l4, $l5) {
global $__hbM, $__hbN;
global $__hbG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l6 = ($__hbG0 - 64) & 0xFFFFFFFF;
$__hbG0 = $l6;
$l7 = 0;
$t0 = $l6 + 20; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 12; $t3 = 4294967296; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
$t4 = $l3 + 24; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l6 + 48; $t6 = unpack('V', $__hbM, $t4)[1]; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l3 + 16; if ($t7 + 8 > $__hbN) __oob($t7);
$t8 = $l6 + 40; $t9 = unpack('P', $__hbM, $t7)[1]; if ($t8 + 8 > $__hbN) __oob($t8);
__st64($__hbM, $t8, $t9);
$t10 = $l3 + 8; if ($t10 + 8 > $__hbN) __oob($t10);
$t11 = $l6 + 32; $t12 = unpack('P', $__hbM, $t10)[1]; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
$t13 = $l3; if ($t13 + 8 > $__hbN) __oob($t13);
$t14 = $l6 + 24; $t15 = unpack('P', $__hbM, $t13)[1]; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
do {
while (true) {
f241(($l6 + 52) & 0xFFFFFFFF, ($l6 + 24) & 0xFFFFFFFF);
$t16 = $l6 + 52; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = ((unpack('V', $__hbM, $t16)[1]) !== 1);
if ($t17) { break 2; }
$t18 = $l6 + 56; if ($t18 + 4 > $__hbN) __oob($t18);
$l3 = ((unpack('V', $__hbM, $t18)[1]) - $l7) & 0xFFFFFFFF;
$l8 = ($l1 + $l7) & 0xFFFFFFFF;
$t19 = $l6 + 60; if ($t19 + 4 > $__hbN) __oob($t19);
$l7 = unpack('V', $__hbM, $t19)[1];
f2949(($l6 + 12) & 0xFFFFFFFF, $l8, $l3);
$t20 = ($l5 === 0);
if ($t20) { continue 1; }
$t21 = f2823(($l6 + 12) & 0xFFFFFFFF);
f239($t21, $l4, $l5);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2949(($l6 + 12) & 0xFFFFFFFF, ($l1 + $l7) & 0xFFFFFFFF, ($l2 - $l7) & 0xFFFFFFFF);
$t22 = $l6 + 20; if ($t22 + 4 > $__hbN) __oob($t22);
$t23 = $l0 + 8; $t24 = unpack('V', $__hbM, $t22)[1]; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l6 + 12; if ($t25 + 8 > $__hbN) __oob($t25);
$t26 = $l0; $t27 = unpack('P', $__hbM, $t25)[1]; if ($t26 + 8 > $__hbN) __oob($t26);
__st64($__hbM, $t26, $t27);
$__hbG0 = ($l6 + 64) & 0xFFFFFFFF;
}

function f241($l0, $l1) {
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
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$l3 = 0;
do {
$t0 = $l1 + 16; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l5 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l4 > $l5);
if ($t2) { break 1; }
$l6 = ($l1 + 20) & 0xFFFFFFFF;
$t3 = $l1 + 24; if ($t3 + 1 > $__hbN) __oob($t3);
$l7 = ord($__hbM[$t3]);
$l8 = ((($l6 + $l7) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$t4 = $l1 + 4; if ($t4 + 4 > $__hbN) __oob($t4);
$l9 = unpack('V', $__hbM, $t4)[1];
$t5 = $l1 + 12; if ($t5 + 4 > $__hbN) __oob($t5);
$l10 = unpack('V', $__hbM, $t5)[1];
do {
while (true) {
$t6 = ($l4 < $l10);
if ($t6) { break 3; }
$t7 = $l8; if ($t7 + 1 > $__hbN) __oob($t7);
f401(($l2 + 8) & 0xFFFFFFFF, ord($__hbM[$t7]), ($l9 + $l10) & 0xFFFFFFFF, ($l4 - $l10) & 0xFFFFFFFF);
$t8 = $l2 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = ((unpack('V', $__hbM, $t8)[1]) !== 1);
if ($t9) { break 2; }
$t10 = $l2 + 12; if ($t10 + 4 > $__hbN) __oob($t10);
$l10 = ((($l10 + (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$t11 = $l1 + 12; $t12 = $l10; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = ($l10 < $l7);
if ($t13) { continue 1; }
$t14 = ($l10 > $l5);
if ($t14) { continue 1; }
$l11 = ($l10 - $l7) & 0xFFFFFFFF;
$t15 = f3023(($l9 + $l11) & 0xFFFFFFFF, $l6, $l7);
$t16 = $t15;
if ($t16) { continue 1; }
break;
}
$t17 = $l0 + 8; $t18 = $l10; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0 + 4; $t20 = $l11; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
$l3 = 1;
break 2;
} while (false);
$t21 = $l1 + 12; $t22 = $l4; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
} while (false);
$t23 = $l0; $t24 = $l3; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f242($l0, $l1) {
global $__hbM, $__hbN;
f243($l1);
$t0 = $l0 + 8; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l0; $t3 = 4; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
$t4 = $l1 + 544; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l0 + 12; $t6 = unpack('V', $__hbM, $t4)[1]; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
}

function f243($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l1;
do {
do {
$t0 = $l0 + 296; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ((ord($__hbM[$t0])) > 1);
if ($t1) { break 1; }
$t2 = f724(($l0 + 152) & 0xFFFFFFFF);
$l2 = $t2;
$t3 = ($l2 === 0);
if ($t3) { break 1; }
f267($l0, $l2);
break 2;
} while (false);
f725(($l1 + 12) & 0xFFFFFFFF, $l0);
do {
$t4 = $l1 + 12; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = ((unpack('V', $__hbM, $t4)[1]) !== 1);
if ($t5) { break 1; }
$t6 = $l1 + 20; if ($t6 + 4 > $__hbN) __oob($t6);
$l2 = unpack('V', $__hbM, $t6)[1];
$t7 = $l1 + 16; if ($t7 + 4 > $__hbN) __oob($t7);
$l3 = unpack('V', $__hbM, $t7)[1];
f726(($l1 + 24) & 0xFFFFFFFF, $l0);
$t8 = f727($l3, $l2, ($l1 + 24) & 0xFFFFFFFF, ($l1 + 36) & 0xFFFFFFFF);
f267($l0, $t8);
break 2;
} while (false);
$t9 = $l0 + 288; if ($t9 + 8 > $__hbN) __oob($t9);
$l4 = unpack('P', $__hbM, $t9)[1];
$t10 = f728(($l4 & 0xFFFFFFFF), ((__shru64($l4, 32)) & 0xFFFFFFFF));
f267($l0, $t10);
} while (false);
$__hbG0 = ($l1 + 48) & 0xFFFFFFFF;
}

function f244($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l1;
f243($l0);
$t0 = $l0 + 544; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
f2610($l1, $l2);
do {
do {
$t1 = $l2 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = unpack('V', $__hbM, $t1)[1];
$t2 = $l3 + 16; if ($t2 + 4 > $__hbN) __oob($t2);
$l0 = unpack('V', $__hbM, $t2)[1];
$t3 = ($l0 < 32);
if ($t3) { break 1; }
$l0 = (($l0 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t4 = $l3; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = ($l0 < (unpack('V', $__hbM, $t4)[1]));
if ($t5) { break 1; }
$t6 = $l3 + 16; $t7 = $l0; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
break 2;
} while (false);
$t8 = f2853($l2, 4, 32);
$l0 = $t8;
$t9 = $l0;
if ($t9) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t10 = $l1 + 24; if ($t10 + 8 > $__hbN) __oob($t10);
$t11 = $l0 + 24; $t12 = unpack('P', $__hbM, $t10)[1]; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
$t13 = $l1 + 16; if ($t13 + 8 > $__hbN) __oob($t13);
$t14 = $l0 + 16; $t15 = unpack('P', $__hbM, $t13)[1]; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$t16 = $l1 + 8; if ($t16 + 8 > $__hbN) __oob($t16);
$t17 = $l0 + 8; $t18 = unpack('P', $__hbM, $t16)[1]; if ($t17 + 8 > $__hbN) __oob($t17);
__st64($__hbM, $t17, $t18);
$t19 = $l1; if ($t19 + 8 > $__hbN) __oob($t19);
$t20 = $l0; $t21 = unpack('P', $__hbM, $t19)[1]; if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
$__hbG0 = ($l1 + 32) & 0xFFFFFFFF;
return $l0;
}

