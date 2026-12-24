<?php
namespace AstroValidation;
function f1504($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = ((unpack('V', $__hbM, $t0)[1]) + 4294967292) & 0xFFFFFFFF;
$t1 = $l2 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$l4 = ((unpack('V', $__hbM, $t1)[1]) + 4294967292) & 0xFFFFFFFF;
$t2 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$l5 = unpack('V', $__hbM, $t2)[1];
$t3 = $l1; if ($t3 + 4 > $__hbN) __oob($t3);
$l6 = unpack('V', $__hbM, $t3)[1];
do {
while (true) {
$l7 = 1;
do {
$t4 = ((($l3 + 4) & 0xFFFFFFFF) !== $l6);
if ($t4) { break 1; }
$l3 = 2;
break 3;
} while (false);
$t5 = $l1 + 4; $t6 = $l3; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
$t7 = ((($l4 + 4) & 0xFFFFFFFF) !== $l5);
if ($t7) { break 1; }
$l3 = 0;
break 3;
} while (false);
$t8 = $l2 + 4; $t9 = $l4; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l4; if ($t10 + 4 > $__hbN) __oob($t10);
$l7 = unpack('V', $__hbM, $t10)[1];
$t11 = $l3; if ($t11 + 4 > $__hbN) __oob($t11);
$l8 = unpack('V', $__hbM, $t11)[1];
$l3 = ($l3 + 4294967292) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967292) & 0xFFFFFFFF;
$t12 = ($l8 === $l7);
if ($t12) { continue 1; }
break;
}
$l7 = (((int)(($l8 > $l7))) - ((int)(($l8 < $l7)))) & 0xFFFFFFFF;
$l3 = 1;
} while (false);
$t13 = $l0 + 1; $t14 = $l7; if ($t13 + 1 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255);
$t15 = $l0; $t16 = $l3; if ($t15 + 1 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255);
}

function f1505($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($l2 - $l1) & 0xFFFFFFFF;
$l4 = $l3 >> (2 & 31);
f1479($l0, $l4);
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
do {
$t1 = ($l2 === $l1);
if ($t1) { break 1; }
$t2 = ($l3 === 0);
if ($t2) { break 1; }
$t3 = $l0 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
__copy($__hbM, ((unpack('V', $__hbM, $t3)[1]) + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l1, $l3);
} while (false);
$t4 = $l0 + 8; $t5 = ($l5 + $l4) & 0xFFFFFFFF; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
}

function f1506($l0, $l1, $l2, $l3, $l4) {
f1507($l0, $l1, $l2, $l3, ($l3 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF);
}

function f1507($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l6 = 0;
$l5 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l5;
$t0 = $l5 + 12; $t1 = $l2; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l5 + 8; $t3 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = f2935(($l5 + 8) & 0xFFFFFFFF);
$l6 = $t4;
$t5 = $l0 + 16; $t6 = 0; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0 + 12; $t8 = $l4; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0 + 8; $t10 = $l3; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0 + 4; $t12 = $l2; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0; $t14 = $l1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$l2 = (($l4 - $l3) & 0xFFFFFFFF) >> (2 & 31);
$t15 = $l0 + 20; $t16 = (($l6 < $l2)) ? $l6 : $l2; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$__hbG0 = ($l5 + 16) & 0xFFFFFFFF;
}

function f1508($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l4 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l4 + 28; $t1 = $l3; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 24; $t3 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l4 + 20; $t5 = $l1; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l4 + 16; $t7 = $l0; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
f1504(($l4 + 8) & 0xFFFFFFFF, ($l4 + 16) & 0xFFFFFFFF, ($l4 + 24) & 0xFFFFFFFF);
$t8 = $l4 + 28; if ($t8 + 4 > $__hbN) __oob($t8);
$l3 = unpack('V', $__hbM, $t8)[1];
$t9 = $l4 + 24; if ($t9 + 4 > $__hbN) __oob($t9);
$l2 = unpack('V', $__hbM, $t9)[1];
$t10 = $l4 + 8; if ($t10 + 1 > $__hbN) __oob($t10);
$l1 = ord($__hbM[$t10]);
$t11 = $l4 + 9; if ($t11 + 1 > $__hbN) __oob($t11);
$l0 = ord($__hbM[$t11]);
$__hbG0 = ($l4 + 32) & 0xFFFFFFFF;
return (($l1 === 2)) ? ((($l2 !== $l3)) ? 4294967295 : 0) : $l0;
}

function f1509($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
f1541(($l3 + 8) & 0xFFFFFFFF, $l1);
$t0 = $l3 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
f1541($l3, $l2);
do {
do {
do {
$t1 = $l3 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$l5 = unpack('V', $__hbM, $t1)[1];
$t2 = ($l5 === 0);
if ($t2) { break 1; }
$t3 = $l3 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$l6 = unpack('V', $__hbM, $t3)[1];
$t4 = $l6;
if ($t4) { break 2; }
} while (false);
$t5 = 0 + 1094312; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l0 + 8; $t7 = unpack('V', $__hbM, $t5)[1]; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = 0 + 1094304; if ($t8 + 8 > $__hbN) __oob($t8);
$t9 = $l0; $t10 = unpack('P', $__hbM, $t8)[1]; if ($t9 + 8 > $__hbN) __oob($t9);
__st64($__hbM, $t9, $t10);
break 2;
} while (false);
$t11 = $l3; if ($t11 + 4 > $__hbN) __oob($t11);
$l7 = unpack('V', $__hbM, $t11)[1];
do {
$t12 = ($l6 === 1);
if ($t12) { break 1; }
do {
$t13 = ($l5 !== 1);
if ($t13) { break 1; }
$t14 = $l4; if ($t14 + 4 > $__hbN) __oob($t14);
f1553($l0, $l2, unpack('V', $__hbM, $t14)[1]);
break 3;
} while (false);
f1554($l0, $l4, $l5, $l7, $l6);
break 2;
} while (false);
$t15 = $l7; if ($t15 + 4 > $__hbN) __oob($t15);
f1553($l0, $l1, unpack('V', $__hbM, $t15)[1]);
} while (false);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f1510($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l2 + 4; $t1 = 4294967294; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2 + 8; $t3 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
do {
do {
do {
do {
$t4 = $l1; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = ((unpack('V', $__hbM, $t4)[1]) === 4294967295);
if ($t5) { break 1; }
$t6 = $l1 + 8; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = unpack('V', $__hbM, $t6)[1];
if ($t7) { break 2; }
break 3;
} while (false);
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = ((unpack('V', $__hbM, $t8)[1]) !== 1);
if ($t9) { break 2; }
} while (false);
$t10 = $l2 + 12; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = $l2 + 24; $t12 = unpack('V', $__hbM, $t10)[1]; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l2 + 4; if ($t13 + 8 > $__hbN) __oob($t13);
$t14 = $l2 + 16; $t15 = unpack('P', $__hbM, $t13)[1]; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
f1493($l0, ($l2 + 16) & 0xFFFFFFFF, 0, 1);
break 2;
} while (false);
f1494($l0, ($l2 + 4) & 0xFFFFFFFF);
} while (false);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f1511($l0, $l1, $l2) {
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
$t1 = $l2; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = (($l4 === 4294967295)) ? 1 : $l4;
$l4 = unpack('V', $__hbM, $t1)[1];
$t3 = ($t2 >= ((($l4 === 4294967295)) ? 1 : $l4));
if ($t3) { break 1; }
$t4 = $l2 + 8; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l3 + 8; $t6 = unpack('V', $__hbM, $t4)[1]; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l2; if ($t7 + 8 > $__hbN) __oob($t7);
$t8 = $l3; $t9 = unpack('P', $__hbM, $t7)[1]; if ($t8 + 8 > $__hbN) __oob($t8);
__st64($__hbM, $t8, $t9);
f1513($l3, $l1);
$t10 = $l3 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = $l0 + 8; $t12 = unpack('V', $__hbM, $t10)[1]; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l3; if ($t13 + 8 > $__hbN) __oob($t13);
$t14 = $l0; $t15 = unpack('P', $__hbM, $t13)[1]; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
break 2;
} while (false);
$t16 = $l1 + 8; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = $l3 + 8; $t18 = unpack('V', $__hbM, $t16)[1]; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l1; if ($t19 + 8 > $__hbN) __oob($t19);
$t20 = $l3; $t21 = unpack('P', $__hbM, $t19)[1]; if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
f1513($l3, $l2);
$t22 = $l3 + 8; if ($t22 + 4 > $__hbN) __oob($t22);
$t23 = $l0 + 8; $t24 = unpack('V', $__hbM, $t22)[1]; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l3; if ($t25 + 8 > $__hbN) __oob($t25);
$t26 = $l0; $t27 = unpack('P', $__hbM, $t25)[1]; if ($t26 + 8 > $__hbN) __oob($t26);
__st64($__hbM, $t26, $t27);
$l1 = $l2;
} while (false);
f1473($l1);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f1512($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
f1587($l3, $l1, $l2);
$t0 = $l3 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l0 + 8; $t2 = unpack('V', $__hbM, $t0)[1]; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l3; if ($t3 + 8 > $__hbN) __oob($t3);
$t4 = $l0; $t5 = unpack('P', $__hbM, $t3)[1]; if ($t4 + 8 > $__hbN) __oob($t4);
__st64($__hbM, $t4, $t5);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f1513($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l3 = unpack('V', $__hbM, $t2)[1];
break 2;
} while (false);
$t3 = $l0 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$l3 = unpack('V', $__hbM, $t3)[1];
} while (false);
f1541(($l2 + 8) & 0xFFFFFFFF, $l1);
$t4 = $l2 + 8; if ($t4 + 4 > $__hbN) __oob($t4);
$l1 = unpack('V', $__hbM, $t4)[1];
do {
$t5 = $l2 + 12; if ($t5 + 4 > $__hbN) __oob($t5);
$l4 = unpack('V', $__hbM, $t5)[1];
$t6 = ($l3 >= $l4);
if ($t6) { break 1; }
f1534(($l2 + 16) & 0xFFFFFFFF, $l1, $l4, $l3, 1099988);
$t7 = $l2 + 20; if ($t7 + 4 > $__hbN) __oob($t7);
$l4 = unpack('V', $__hbM, $t7)[1];
$t8 = $l2 + 16; if ($t8 + 4 > $__hbN) __oob($t8);
$l1 = unpack('V', $__hbM, $t8)[1];
$t9 = $l2 + 24; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = $l2 + 28; if ($t10 + 4 > $__hbN) __oob($t10);
f1519($l0, unpack('V', $__hbM, $t9)[1], unpack('V', $__hbM, $t10)[1]);
} while (false);
f1541($l2, $l0);
do {
$t11 = $l2; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = $l2 + 4; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = f1582(unpack('V', $__hbM, $t11)[1], unpack('V', $__hbM, $t12)[1], $l1, $l4);
$t14 = ($t13 === 0);
if ($t14) { break 1; }
f1523($l0, 1);
} while (false);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f1514($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
do {
do {
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
$l3 = (int)(((unpack('V', $__hbM, $t1)[1]) === 4294967294));
$l4 = ($l3) ? $l2 : $l1;
$t2 = $l4; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = ((unpack('V', $__hbM, $t2)[1]) === 4294967295);
if ($t3) { break 1; }
$t4 = $l4 + 8; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = unpack('V', $__hbM, $t4)[1];
if ($t5) { break 2; }
break 3;
} while (false);
$t6 = (($l3) ? (($l2 + 4) & 0xFFFFFFFF) : (($l1 + 4) & 0xFFFFFFFF)); if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = ((unpack('V', $__hbM, $t6)[1]) !== 1);
if ($t7) { break 2; }
} while (false);
f1499($l0, $l1, 0, 1);
return;
} while (false);
f1494($l0, $l1);
}

function f1515($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$t0 = $l1 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
do {
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ((unpack('V', $__hbM, $t1)[1]) === 4294967295);
if ($t2) { break 1; }
$t3 = $l1 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
f1517($l0, unpack('V', $__hbM, $t3)[1], $l2);
return;
} while (false);
$t4 = $l0 + 8; $t5 = $l2; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0; $t7 = 4294967295; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = $l0 + 4; $t10 = unpack('V', $__hbM, $t8)[1]; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
}

function f1516($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
do {
$t0 = $l1;
if ($t0 === 0) { break 1; } elseif ($t0 === 1) { break 3; } else { break 2; }
} while (false);
$t1 = $l0; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = (($l0 + ((((unpack('V', $__hbM, $t1)[1]) === 4294967295)) ? 4 : 8)) & 0xFFFFFFFF); $t3 = 0; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
break 2;
} while (false);
do {
$t4 = ((__popcnt($l1)) === 1);
if ($t4) { break 1; }
f1541($l2, $l0);
$t5 = $l2 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$l3 = ((unpack('V', $__hbM, $t5)[1]) << (2 & 31)) & 0xFFFFFFFF;
$l4 = $l1;
$l5 = 0;
$t6 = $l2; if ($t6 + 4 > $__hbN) __oob($t6);
$l1 = unpack('V', $__hbM, $t6)[1];
do {
while (true) {
$t7 = ($l3 === 0);
if ($t7) { break 2; }
$t8 = $l1; if ($t8 + 4 > $__hbN) __oob($t8);
$l5 = __add64((__mul64((unpack('V', $__hbM, $t8)[1]), $l4)), $l5);
$t9 = $l1; $t10 = $l5; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$l3 = ($l3 + 4294967292) & 0xFFFFFFFF;
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$l5 = __shru64($l5, 32);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t11 = ($l5 === 0);
if ($t11) { break 2; }
f1523($l0, ($l5 & 0xFFFFFFFF));
break 2;
} while (false);
$t12 = $l0; if ($t12 + 8 > $__hbN) __oob($t12);
$l5 = unpack('P', $__hbM, $t12)[1];
$t13 = 0 + 1094304; if ($t13 + 8 > $__hbN) __oob($t13);
$t14 = $l0; $t15 = unpack('P', $__hbM, $t13)[1]; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$t16 = $l0 + 8; if ($t16 + 4 > $__hbN) __oob($t16);
$l3 = unpack('V', $__hbM, $t16)[1];
$t17 = 0 + 1094312; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = $l0 + 8; $t19 = unpack('V', $__hbM, $t17)[1]; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l2 + 16; $t21 = $l3; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l2 + 8; $t23 = $l5; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
f1495(($l2 + 20) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF, __ctz32($l1));
f1473($l0);
$t24 = $l2 + 28; if ($t24 + 4 > $__hbN) __oob($t24);
$t25 = $l0 + 8; $t26 = unpack('V', $__hbM, $t24)[1]; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l2 + 20; if ($t27 + 8 > $__hbN) __oob($t27);
$t28 = $l0; $t29 = unpack('P', $__hbM, $t27)[1]; if ($t28 + 8 > $__hbN) __oob($t28);
__st64($__hbM, $t28, $t29);
} while (false);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f1517($l0, $l1, $l2) {
global $__hbM, $__hbN;
do {
do {
do {
$t0 = $l2;
if ($t0 === 0) { break 1; } elseif ($t0 === 1) { break 2; } else { break 3; }
} while (false);
$t1 = 0 + 1094312; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l0 + 8; $t3 = unpack('V', $__hbM, $t1)[1]; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = 0 + 1094304; if ($t4 + 8 > $__hbN) __oob($t4);
$t5 = $l0; $t6 = unpack('P', $__hbM, $t4)[1]; if ($t5 + 8 > $__hbN) __oob($t5);
__st64($__hbM, $t5, $t6);
return;
} while (false);
$t7 = $l0; $t8 = 8589934591; if ($t7 + 8 > $__hbN) __oob($t7);
__st64($__hbM, $t7, $t8);
$t9 = $l1; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = $l0 + 8; $t11 = unpack('V', $__hbM, $t9)[1]; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
return;
} while (false);
f1518($l0, $l1, $l2);
}

function f1518($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
f122(($l3 + 8) & 0xFFFFFFFF, $l2, 4, 4);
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
$l4 = ($l2 << (2 & 31)) & 0xFFFFFFFF;
$t9 = ($l4 === 0);
if ($t9) { break 1; }
__copy($__hbM, $l5, $l1, $l4);
} while (false);
$t10 = $l0 + 8; $t11 = $l2; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
} while (false);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f1519($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
f1520($l0, $l1, $l2);
break 2;
} while (false);
do {
$t2 = $l0 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = ((unpack('V', $__hbM, $t2)[1]) !== 1);
if ($t3) { break 1; }
$t4 = ($l2 === 0);
if ($t4) { break 2; }
f1471(($l3 + 20) & 0xFFFFFFFF, ($l2 + 1) & 0xFFFFFFFF);
$t5 = $l0 + 8; if ($t5 + 4 > $__hbN) __oob($t5);
f1472(($l3 + 20) & 0xFFFFFFFF, unpack('V', $__hbM, $t5)[1]);
f1520(($l3 + 20) & 0xFFFFFFFF, $l1, $l2);
f1473($l0);
$t6 = $l3 + 28; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l0 + 8; $t8 = unpack('V', $__hbM, $t6)[1]; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l3 + 20; if ($t9 + 8 > $__hbN) __oob($t9);
$t10 = $l0; $t11 = unpack('P', $__hbM, $t9)[1]; if ($t10 + 8 > $__hbN) __oob($t10);
__st64($__hbM, $t10, $t11);
break 2;
} while (false);
f1517(($l3 + 8) & 0xFFFFFFFF, $l1, $l2);
f1473($l0);
$t12 = $l3 + 16; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = $l0 + 8; $t14 = unpack('V', $__hbM, $t12)[1]; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l3 + 8; if ($t15 + 8 > $__hbN) __oob($t15);
$t16 = $l0; $t17 = unpack('P', $__hbM, $t15)[1]; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
} while (false);
$__hbG0 = ($l3 + 32) & 0xFFFFFFFF;
}

function f1520($l0, $l1, $l2) {
f1505($l0, $l1, ($l1 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF);
}

function f1521($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
do {
$t2 = $l1 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = unpack('V', $__hbM, $t2)[1];
$t3 = $l2;
if ($t3) { break 1; }
$l2 = 0;
break 3;
} while (false);
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t4 = $l1 + 8; $t5 = $l2; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l1 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = (((unpack('V', $__hbM, $t6)[1]) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t7 + 4 > $__hbN) __oob($t7);
$l1 = unpack('V', $__hbM, $t7)[1];
$l2 = 1;
break 2;
} while (false);
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = $l1 + 4; $t10 = 0; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l1 + 8; if ($t11 + 4 > $__hbN) __oob($t11);
$l1 = unpack('V', $__hbM, $t11)[1];
} while (false);
$t12 = $l0 + 4; $t13 = $l1; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0; $t15 = $l2; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
}

function f1522($l0) {
global $__hbM, $__hbN;
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
$t2 = $l0 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l0 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$l0 = unpack('V', $__hbM, $t3)[1];
$s0 = ($l0) ? (((((unpack('V', $__hbM, $t2)[1]) + (($l0 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF) : 0;
return $s0;
} while (false);
$t4 = $l0 + 4; if ($t4 + 4 > $__hbN) __oob($t4);
return (unpack('V', $__hbM, $t4)[1]) ? (($l0 + 8) & 0xFFFFFFFF) : 0;
}

function f1523($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
f1472($l0, $l1);
break 2;
} while (false);
do {
$t2 = $l0 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = ((unpack('V', $__hbM, $t2)[1]) !== 1);
if ($t3) { break 1; }
$t4 = $l2 + 28; $t5 = $l1; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0 + 8; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l2 + 24; $t8 = unpack('V', $__hbM, $t6)[1]; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
f1518(($l2 + 12) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF, 2);
f1473($l0);
$t9 = $l2 + 20; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = $l0 + 8; $t11 = unpack('V', $__hbM, $t9)[1]; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l2 + 12; if ($t12 + 8 > $__hbN) __oob($t12);
$t13 = $l0; $t14 = unpack('P', $__hbM, $t12)[1]; if ($t13 + 8 > $__hbN) __oob($t13);
__st64($__hbM, $t13, $t14);
break 2;
} while (false);
$t15 = $l0 + 8; $t16 = $l1; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0 + 4; $t18 = 1; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
} while (false);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f1524($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
f1525($l0, $l1, 0);
break 2;
} while (false);
do {
do {
do {
$t2 = $l1;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } else { break 3; }
} while (false);
$t3 = $l0 + 4; $t4 = 0; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
break 3;
} while (false);
$t5 = $l0 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = unpack('V', $__hbM, $t5)[1];
if ($t6) { break 2; }
$t7 = $l0 + 4; $t8 = 1; if ($t7 + 8 > $__hbN) __oob($t7);
__st64($__hbM, $t7, $t8);
break 2;
} while (false);
f1471(($l2 + 4) & 0xFFFFFFFF, $l1);
do {
$t9 = $l0 + 4; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = ((unpack('V', $__hbM, $t9)[1]) === 0);
if ($t10) { break 1; }
$t11 = $l0 + 8; if ($t11 + 4 > $__hbN) __oob($t11);
f1472(($l2 + 4) & 0xFFFFFFFF, unpack('V', $__hbM, $t11)[1]);
} while (false);
f1525(($l2 + 4) & 0xFFFFFFFF, $l1, 0);
f1473($l0);
$t12 = $l2 + 12; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = $l0 + 8; $t14 = unpack('V', $__hbM, $t12)[1]; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l2 + 4; if ($t15 + 8 > $__hbN) __oob($t15);
$t16 = $l0; $t17 = unpack('P', $__hbM, $t15)[1]; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
} while (false);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1525($l0, $l1, $l2) {
global $__hbM, $__hbN;
$l3 = 0;
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l1 > $l3);
if ($t1) { break 1; }
$t2 = $l0 + 8; $t3 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
return;
} while (false);
f1484($l0, ($l1 - $l3) & 0xFFFFFFFF, $l2);
}

function f1526($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l1 === 4294967295);
if ($t1) { break 1; }
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = unpack('V', $__hbM, $t2)[1];
$t3 = ($l2 >= ($l1 >> (1 & 31)));
if ($t3) { break 1; }
do {
do {
do {
$t4 = $l2;
if ($t4 === 0) { break 1; } elseif ($t4 === 1) { break 2; } else { break 3; }
} while (false);
f1473($l0);
$t5 = 0 + 1094312; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l0 + 8; $t7 = unpack('V', $__hbM, $t5)[1]; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = 0 + 1094304; if ($t8 + 8 > $__hbN) __oob($t8);
$t9 = $l0; $t10 = unpack('P', $__hbM, $t8)[1]; if ($t9 + 8 > $__hbN) __oob($t9);
__st64($__hbM, $t9, $t10);
return;
} while (false);
$t11 = $l0 + 4; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = (unpack('V', $__hbM, $t11)[1]); if ($t12 + 4 > $__hbN) __oob($t12);
$l1 = unpack('V', $__hbM, $t12)[1];
f1473($l0);
$t13 = $l0 + 8; $t14 = $l1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0; $t16 = 8589934591; if ($t15 + 8 > $__hbN) __oob($t15);
__st64($__hbM, $t15, $t16);
return;
} while (false);
f1527($l0, ($l2 + 1) & 0xFFFFFFFF);
} while (false);
}

function f1527($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l3 <= $l1);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l4 = unpack('V', $__hbM, $t2)[1];
$t3 = ($l4 > $l3);
if ($t3) { break 1; }
f1535(($l2 + 8) & 0xFFFFFFFF, $l0, (($l4 > $l1)) ? $l4 : $l1, 4, 4);
$t4 = $l2 + 8; if ($t4 + 4 > $__hbN) __oob($t4);
$l0 = unpack('V', $__hbM, $t4)[1];
$t5 = ($l0 === 4294967295);
if ($t5) { break 2; }
$t6 = $l2 + 12; if ($t6 + 4 > $__hbN) __oob($t6);
f2937($l0, unpack('V', $__hbM, $t6)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2957(1094396, 73, 1094432);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1528($l0, $l1) {
global $__hbM, $__hbN;
do {
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = ($l1 > (unpack('V', $__hbM, $t2)[1]));
if ($t3) { break 2; }
$t4 = $l0 + 8; $t5 = $l1; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
return;
} while (false);
$t6 = $l1;
if ($t6) { break 1; }
$t7 = $l0 + 4; $t8 = 0; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
} while (false);
}

function f1529($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
do {
do {
do {
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l1 === 4294967295);
if ($t1) { break 1; }
$t2 = $l0 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = unpack('V', $__hbM, $t2)[1];
$t3 = $l0 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$l3 = unpack('V', $__hbM, $t3)[1];
$t4 = $l3;
if ($t4) { break 2; }
$l3 = 0;
break 3;
} while (false);
$t5 = $l0 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = ((unpack('V', $__hbM, $t5)[1]) !== 1);
if ($t6) { break 3; }
$t7 = $l0 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = unpack('V', $__hbM, $t7)[1];
if ($t8) { break 3; }
$t9 = $l0 + 4; $t10 = 0; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
return;
} while (false);
$l4 = ($l3 << (2 & 31)) & 0xFFFFFFFF;
$t11 = (((($l2 + $l4) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF); if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = unpack('V', $__hbM, $t11)[1];
if ($t12) { break 1; }
$l5 = ($l2 + 4294967292) & 0xFFFFFFFF;
$l6 = $l3 & 1073741823;
do {
while (true) {
do {
$t13 = $l4;
if ($t13) { break 1; }
$l4 = 0;
break 3;
} while (false);
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l7 = ($l5 + $l4) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967292) & 0xFFFFFFFF;
$t14 = $l7; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = ((unpack('V', $__hbM, $t14)[1]) === 0);
if ($t15) { continue 1; }
break;
}
$l4 = ($l6 + 1) & 0xFFFFFFFF;
$t16 = ($l4 > $l3);
if ($t16) { break 2; }
} while (false);
$t17 = $l0 + 8; $t18 = $l4; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
$l3 = $l4;
} while (false);
$t19 = ($l3 >= ($l1 >> (1 & 31)));
if ($t19) { break 1; }
do {
do {
do {
$t20 = $l3;
if ($t20 === 0) { break 1; } elseif ($t20 === 1) { break 2; } else { break 3; }
} while (false);
f1473($l0);
$t21 = 0 + 1094312; if ($t21 + 4 > $__hbN) __oob($t21);
$t22 = $l0 + 8; $t23 = unpack('V', $__hbM, $t21)[1]; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = 0 + 1094304; if ($t24 + 8 > $__hbN) __oob($t24);
$t25 = $l0; $t26 = unpack('P', $__hbM, $t24)[1]; if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
return;
} while (false);
$t27 = $l2; if ($t27 + 4 > $__hbN) __oob($t27);
$l4 = unpack('V', $__hbM, $t27)[1];
f1473($l0);
$t28 = $l0 + 8; $t29 = $l4; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l0; $t31 = 8589934591; if ($t30 + 8 > $__hbN) __oob($t30);
__st64($__hbM, $t30, $t31);
return;
} while (false);
f1527($l0, ($l3 + 1) & 0xFFFFFFFF);
} while (false);
}

function f1530($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l2 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
f122(($l1 + 8) & 0xFFFFFFFF, 32, 4, 16);
$t0 = $l1 + 8; if ($t0 + 8 > $__hbN) __oob($t0);
$l2 = unpack('P', $__hbM, $t0)[1];
$t1 = $l0 + 8; $t2 = 0; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0; $t4 = $l2; if ($t3 + 8 > $__hbN) __oob($t3);
__st64($__hbM, $t3, $t4);
$__hbG0 = ($l1 + 16) & 0xFFFFFFFF;
}

function f1531($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f122(($l2 + 8) & 0xFFFFFFFF, $l1, 1, 1);
$t0 = $l2 + 8; if ($t0 + 8 > $__hbN) __oob($t0);
$l3 = unpack('P', $__hbM, $t0)[1];
$t1 = $l0 + 8; $t2 = 0; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0; $t4 = $l3; if ($t3 + 8 > $__hbN) __oob($t3);
__st64($__hbM, $t3, $t4);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1532($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
do {
$t0 = ($l2 >= $l3);
if ($t0) { break 1; }
f2957(1094360, 19, $l4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1 = $l0 + 4; $t2 = $l3; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0; $t4 = $l1; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 12; $t6 = ($l2 - $l3) & 0xFFFFFFFF; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0 + 8; $t8 = ($l1 + $l3) & 0xFFFFFFFF; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
}

function f1533($l0, $l1) {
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
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$l3 = $l1 >> (1 & 31);
f1532($l2, $l0, $l3, $l3, 1094240);
$t0 = $l2 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = $l2; if ($t1 + 4 > $__hbN) __oob($t1);
$l5 = unpack('V', $__hbM, $t1)[1];
f1532($l2, ((($l0 + $l1) & 0xFFFFFFFF) - $l3) & 0xFFFFFFFF, $l3, $l3, 1094256);
$t2 = $l2 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
$l6 = unpack('V', $__hbM, $t2)[1];
$t3 = $l2; if ($t3 + 4 > $__hbN) __oob($t3);
$l7 = unpack('V', $__hbM, $t3)[1];
$l1 = 0;
$l8 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l3 = $l8;
do {
do {
while (true) {
$t4 = ($l3 === 4294967295);
if ($t4) { break 2; }
$t5 = ($l4 === $l1);
if ($t5) { break 3; }
do {
$t6 = ($l8 >= $l6);
if ($t6) { break 1; }
$l0 = ($l5 + $l1) & 0xFFFFFFFF;
$t7 = $l0; if ($t7 + 1 > $__hbN) __oob($t7);
$l9 = ord($__hbM[$t7]);
$l10 = ($l7 + $l3) & 0xFFFFFFFF;
$t8 = $l10; if ($t8 + 1 > $__hbN) __oob($t8);
$t9 = $l0; $t10 = ord($__hbM[$t8]); if ($t9 + 1 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255);
$t11 = $l10; $t12 = $l9; if ($t11 + 1 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
f2967($l3, $l6, 1094288);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
f2967($l4, $l4, 1094272);
throw new \RuntimeException('wasm trap: unreachable');
}

function f1534($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
do {
$t0 = ($l2 >= $l3);
if ($t0) { break 1; }
f2957(1094360, 19, $l4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1 = $l0 + 4; $t2 = $l3; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0; $t4 = $l1; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 12; $t6 = ($l2 - $l3) & 0xFFFFFFFF; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0 + 8; $t8 = ($l1 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
}

function f1535($l0, $l1, $l2, $l3, $l4) {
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

function f1536($l0, $l1, $l2) {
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

function f1537($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f1501(($l1 + 8) & 0xFFFFFFFF, $l0, unpack('V', $__hbM, $t0)[1], 1, 4, 16);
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

function f1538($l0) {
global $__hbM, $__hbN;
global $__hbG0;
$l1 = 0;
$l1 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l1;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f1501(($l1 + 8) & 0xFFFFFFFF, $l0, unpack('V', $__hbM, $t0)[1], 1, 4, 4);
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

function f1539($l0, $l1, $l2, $l3, $l4) {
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

function f1540($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l2 !== (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
f1537($l0);
} while (false);
$t3 = $l0 + 8; $t4 = ($l2 + 1) & 0xFFFFFFFF; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$l0 = ((unpack('V', $__hbM, $t5)[1]) + (($l2 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t6 = $l1; if ($t6 + 8 > $__hbN) __oob($t6);
$t7 = $l0; $t8 = unpack('P', $__hbM, $t6)[1]; if ($t7 + 8 > $__hbN) __oob($t7);
__st64($__hbM, $t7, $t8);
$t9 = $l1 + 8; if ($t9 + 8 > $__hbN) __oob($t9);
$t10 = $l0 + 8; $t11 = unpack('P', $__hbM, $t9)[1]; if ($t10 + 8 > $__hbN) __oob($t10);
__st64($__hbM, $t10, $t11);
}

function f1541($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
$t2 = $l1 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = unpack('V', $__hbM, $t2)[1];
$t3 = $l1 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$l1 = unpack('V', $__hbM, $t3)[1];
break 2;
} while (false);
$l2 = 1;
do {
$t4 = $l1 + 4; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = ((unpack('V', $__hbM, $t4)[1]) === 1);
if ($t5) { break 1; }
$l1 = 4;
$l2 = 0;
break 2;
} while (false);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
} while (false);
$t6 = $l0 + 4; $t7 = $l2; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0; $t9 = $l1; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
}

function f1542($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l3 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
$t2 = $l1 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l4 = unpack('V', $__hbM, $t2)[1];
break 2;
} while (false);
$t3 = $l1 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$l4 = unpack('V', $__hbM, $t3)[1];
} while (false);
do {
do {
do {
$l5 = $l2 & 255;
$t4 = ($l5 === 0);
if ($t4) { break 1; }
$t5 = f1550($l1);
$t6 = $l3 + 8; $t7 = $t5; if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
$t8 = $l3 + 16; $t9 = $l2 & 255; if ($t8 + 8 > $__hbN) __oob($t8);
__st64($__hbM, $t8, $t9);
$t10 = f1589(($l3 + 8) & 0xFFFFFFFF, ($l3 + 16) & 0xFFFFFFFF);
$l11 = $t10;
f1531(($l3 + 16) & 0xFFFFFFFF, (__ltu64($l11, 4294967296)) ? (($l11 & 0xFFFFFFFF)) : 4294967295);
f1541($l3, $l1);
$l5 = __divu(32, $l5);
$l6 = ($l4 + 4294967295) & 0xFFFFFFFF;
$t11 = $l3 + 4; if ($t11 + 4 > $__hbN) __oob($t11);
$l7 = unpack('V', $__hbM, $t11)[1];
$t12 = ($l6 > $l7);
if ($t12) { break 3; }
$l4 = $l2 & 31;
$l8 = ((4294967295 << ($l2 & 31)) & 0xFFFFFFFF) ^ 4294967295;
$t13 = $l3; if ($t13 + 4 > $__hbN) __oob($t13);
$l9 = unpack('V', $__hbM, $t13)[1];
$l10 = ($l9 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
break 2;
} while (false);
f2995(1095220);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
while (true) {
do {
do {
$t14 = ($l9 === $l10);
if ($t14) { break 1; }
$t15 = $l9; if ($t15 + 4 > $__hbN) __oob($t15);
$l2 = unpack('V', $__hbM, $t15)[1];
$l1 = 0;
while (true) {
$t16 = (($l1 & 255) >= $l5);
if ($t16) { break 3; }
f133(($l3 + 16) & 0xFFFFFFFF, $l2 & $l8);
$l2 = $l2 >> ($l4 & 31);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t17 = ($l6 >= $l7);
if ($t17) { break 1; }
$t18 = $l10; if ($t18 + 4 > $__hbN) __oob($t18);
$l1 = unpack('V', $__hbM, $t18)[1];
while (true) {
$t19 = ($l1 === 0);
if ($t19) { break 3; }
f133(($l3 + 16) & 0xFFFFFFFF, $l1 & $l8);
$l1 = $l1 >> ($l4 & 31);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2967($l6, $l7, 1095252);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t20 = $l3 + 24; if ($t20 + 4 > $__hbN) __oob($t20);
$t21 = $l0 + 8; $t22 = unpack('V', $__hbM, $t20)[1]; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l3 + 16; if ($t23 + 8 > $__hbN) __oob($t23);
$t24 = $l0; $t25 = unpack('P', $__hbM, $t23)[1]; if ($t24 + 8 > $__hbN) __oob($t24);
__st64($__hbM, $t24, $t25);
$__hbG0 = ($l3 + 32) & 0xFFFFFFFF;
return;
} while (false);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2958(0, $l6, $l7, 1095236);
throw new \RuntimeException('wasm trap: unreachable');
}

function f1543($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f198(($l2 + 8) & 0xFFFFFFFF, $l0, $l1, 0);
do {
$t0 = $l2 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l3;
if ($t1) { break 1; }
f2941($l0, $l1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l3;
}

function f1544($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
f1545(($l3 + 4) & 0xFFFFFFFF, $l1, $l2);
$t0 = $l3 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = $l3 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
f1533(unpack('V', $__hbM, $t0)[1], unpack('V', $__hbM, $t1)[1]);
$t2 = $l3 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l0 + 8; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l3 + 4; if ($t5 + 8 > $__hbN) __oob($t5);
$t6 = $l0; $t7 = unpack('P', $__hbM, $t5)[1]; if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f1545($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
do {
do {
do {
$t0 = ((($l2 + 4294967294) & 0xFFFFFFFF) >= 35);
if ($t0) { break 1; }
do {
do {
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ((unpack('V', $__hbM, $t1)[1]) === 4294967295);
if ($t2) { break 1; }
$t3 = $l1 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = unpack('V', $__hbM, $t3)[1];
if ($t4) { break 2; }
break 4;
} while (false);
$t5 = $l1 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = ((unpack('V', $__hbM, $t5)[1]) !== 1);
if ($t6) { break 3; }
} while (false);
f1586(($l3 + 4) & 0xFFFFFFFF, $l1, $l2);
$t7 = $l3 + 12; if ($t7 + 4 > $__hbN) __oob($t7);
$l2 = unpack('V', $__hbM, $t7)[1];
$t8 = $l3 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
$l1 = unpack('V', $__hbM, $t8)[1];
do {
while (true) {
$t9 = ($l2 === 0);
if ($t9) { break 2; }
$t10 = $l1; if ($t10 + 1 > $__hbN) __oob($t10);
$l4 = ord($__hbM[$t10]);
$t11 = $l1; $t12 = (($l4 < 10)) ? ($l4 | 48) : (($l4 + 87) & 0xFFFFFFFF); if ($t11 + 1 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255);
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t13 = $l3 + 12; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l0 + 8; $t15 = unpack('V', $__hbM, $t13)[1]; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l3 + 4; if ($t16 + 8 > $__hbN) __oob($t16);
$t17 = $l0; $t18 = unpack('P', $__hbM, $t16)[1]; if ($t17 + 8 > $__hbN) __oob($t17);
__st64($__hbM, $t17, $t18);
break 3;
} while (false);
f2957(1095268, 63, 1095300);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t19 = f1543(1, 1);
$l1 = $t19;
$t20 = $l0 + 8; $t21 = 1; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l0 + 4; $t23 = $l1; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l0; $t25 = 1; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l1; $t27 = 48; if ($t26 + 1 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255);
} while (false);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f1546($l0) {
f1536($l0, 1, 1);
}

function f1547($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l4 + 3; $t1 = $l3; if ($t0 + 1 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255);
do {
do {
$l5 = $l3 & 255;
$t2 = ($l5 === 0);
if ($t2) { break 1; }
$t3 = ($l5 >= 33);
if ($t3) { break 2; }
$t4 = $l4 + 20; $t5 = $l2; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l4 + 16; $t7 = $l1; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l4 + 24; $t9 = __divu(32, ($l3 & 255)); if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l4 + 28; $t11 = ($l4 + 3) & 0xFFFFFFFF; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
f1590(($l4 + 4) & 0xFFFFFFFF, ($l4 + 16) & 0xFFFFFFFF);
f1562($l0, ($l4 + 4) & 0xFFFFFFFF);
$__hbG0 = ($l4 + 32) & 0xFFFFFFFF;
return;
} while (false);
f2995(1095316);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2957(1094369, 55, 1095332);
throw new \RuntimeException('wasm trap: unreachable');
}

function f1548($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0;
$l4 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l4;
$l5 = 0;
do {
$t0 = f3025((float)$l3);
$l10 = ceil((($t0 * ((float)$l2)) * (0.03125)));
$t1 = (((int)(($l10 > (-1.0)))) === 0);
if ($t1) { break 1; }
$t2 = (((int)(($l10 < (4294967296.0)))) === 0);
if ($t2) { break 1; }
$l5 = __trunc_u32($l10);
} while (false);
f1471(($l4 + 36) & 0xFFFFFFFF, $l5);
do {
do {
$l5 = ($l3 << (3 & 31)) & 0xFFFFFFFF;
$t3 = $l5 + 1095764; if ($t3 + 4 > $__hbN) __oob($t3);
$l6 = unpack('V', $__hbM, $t3)[1];
$t4 = ($l6 === 0);
if ($t4) { break 1; }
$t5 = $l5 + 1095760; if ($t5 + 4 > $__hbN) __oob($t5);
$l11 = unpack('V', $__hbM, $t5)[1];
$l5 = __remu($l2, $l6);
f1532(($l4 + 16) & 0xFFFFFFFF, $l1, $l2, ($l5) ? $l5 : $l6, 1095204);
$t6 = $l4 + 28; if ($t6 + 4 > $__hbN) __oob($t6);
$l7 = unpack('V', $__hbM, $t6)[1];
$t7 = $l4 + 24; if ($t7 + 4 > $__hbN) __oob($t7);
$l8 = unpack('V', $__hbM, $t7)[1];
$l5 = 0;
do {
$t8 = $l4 + 20; if ($t8 + 4 > $__hbN) __oob($t8);
$l1 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l1 === 0);
if ($t9) { break 1; }
$t10 = $l4 + 16; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = unpack('V', $__hbM, $t10)[1];
$l5 = 0;
while (true) {
$t11 = $l2; if ($t11 + 1 > $__hbN) __oob($t11);
$l5 = ((__mul32($l5, $l3)) + (ord($__hbM[$t11]))) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t12 = $l1;
if ($t12) { continue 1; }
break;
}
} while (false);
f1472(($l4 + 36) & 0xFFFFFFFF, $l5);
$t13 = $l4 + 24; $t14 = $l6; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4 + 20; $t16 = $l7; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l4 + 16; $t18 = $l8; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
while (true) {
f1502(($l4 + 8) & 0xFFFFFFFF, ($l4 + 16) & 0xFFFFFFFF);
$t19 = $l4 + 8; if ($t19 + 4 > $__hbN) __oob($t19);
$l1 = unpack('V', $__hbM, $t19)[1];
$t20 = ($l1 === 0);
if ($t20) { break 3; }
$t21 = $l4 + 12; if ($t21 + 4 > $__hbN) __oob($t21);
$l6 = unpack('V', $__hbM, $t21)[1];
do {
do {
$t22 = $l4 + 44; if ($t22 + 4 > $__hbN) __oob($t22);
$l9 = unpack('V', $__hbM, $t22)[1];
$t23 = ($l9 === 0);
if ($t23) { break 1; }
$t24 = $l4 + 40; if ($t24 + 4 > $__hbN) __oob($t24);
$l7 = unpack('V', $__hbM, $t24)[1];
$l2 = ((($l7 + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$t25 = ($l2 === 0);
if ($t25) { break 1; }
$t26 = $l2; if ($t26 + 4 > $__hbN) __oob($t26);
$t27 = ((unpack('V', $__hbM, $t26)[1]) === 0);
if ($t27) { break 2; }
} while (false);
f1472(($l4 + 36) & 0xFFFFFFFF, 0);
$t28 = $l4 + 44; if ($t28 + 4 > $__hbN) __oob($t28);
$l9 = unpack('V', $__hbM, $t28)[1];
$t29 = $l4 + 40; if ($t29 + 4 > $__hbN) __oob($t29);
$l7 = unpack('V', $__hbM, $t29)[1];
} while (false);
$l8 = ($l9 << (2 & 31)) & 0xFFFFFFFF;
$l12 = 0;
$l2 = 0;
do {
while (true) {
$t30 = ($l8 === $l2);
if ($t30) { break 2; }
$l5 = ($l7 + $l2) & 0xFFFFFFFF;
$t31 = $l5; if ($t31 + 4 > $__hbN) __oob($t31);
$l12 = __add64((__mul64((unpack('V', $__hbM, $t31)[1]), $l11)), $l12);
$t32 = $l5; $t33 = $l12; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l12 = __shru64($l12, 32);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = 0;
do {
$t34 = ($l6 === 0);
if ($t34) { break 1; }
while (true) {
$t35 = $l1; if ($t35 + 1 > $__hbN) __oob($t35);
$l2 = ((__mul32($l2, $l3)) + (ord($__hbM[$t35]))) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$t36 = $l6;
if ($t36) { continue 1; }
break;
}
} while (false);
$t37 = $l4 + 32; $t38 = $l2; if ($t37 + 4 > $__hbN) __oob($t37);
$__hbM[$t37] = chr($t38 & 255); $__hbM[$t37 + 1] = chr(($t38 >> 8) & 255); $__hbM[$t37 + 2] = chr(($t38 >> 16) & 255); $__hbM[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = f1582($l7, $l9, ($l4 + 32) & 0xFFFFFFFF, 1);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2996(1095188);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f1562($l0, ($l4 + 36) & 0xFFFFFFFF);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f1549($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l4; $t1 = __mul64(($l3 & 255), $l2); if ($t0 + 8 > $__hbN) __oob($t0);
__st64($__hbM, $t0, $t1);
$t2 = $l4 + 8; $t3 = 32; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
$t4 = f1589($l4, ($l4 + 8) & 0xFFFFFFFF);
$l9 = $t4;
f1471(($l4 + 20) & 0xFFFFFFFF, (__ltu64($l9, 4294967296)) ? (($l9 & 0xFFFFFFFF)) : 4294967295);
$l5 = 0;
$l6 = 0;
while (true) {
do {
do {
do {
$t5 = ($l2 === 0);
if ($t5) { break 1; }
$t6 = $l1; if ($t6 + 1 > $__hbN) __oob($t6);
$l7 = ord($__hbM[$t6]);
$l6 = (($l7 << ($l5 & 31)) & 0xFFFFFFFF) | $l6;
$l8 = ($l5 + $l3) & 0xFFFFFFFF;
$t7 = (($l8 & 255) > 31);
if ($t7) { break 2; }
$l5 = $l8;
break 3;
} while (false);
do {
$t8 = (($l5 & 255) === 0);
if ($t8) { break 1; }
f1472(($l4 + 20) & 0xFFFFFFFF, $l6);
} while (false);
f1562($l0, ($l4 + 20) & 0xFFFFFFFF);
$__hbG0 = ($l4 + 32) & 0xFFFFFFFF;
return;
} while (false);
f1472(($l4 + 20) & 0xFFFFFFFF, $l6);
$l6 = $l7 >> (((0 - $l5) & 0xFFFFFFFF) & 31);
$l5 = ($l8 + 4294967264) & 0xFFFFFFFF;
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}

function f1550($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
do {
$t0 = f1522($l0);
$l1 = $t0;
$t1 = $l1;
if ($t1) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t2 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = (__clz32((unpack('V', $__hbM, $t2)[1])));
do {
do {
$t3 = $l0; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ((unpack('V', $__hbM, $t3)[1]) === 4294967295);
if ($t4) { break 1; }
$t5 = $l0 + 8; if ($t5 + 4 > $__hbN) __oob($t5);
$l0 = unpack('V', $__hbM, $t5)[1];
break 2;
} while (false);
$t6 = $l0 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
$l0 = unpack('V', $__hbM, $t6)[1];
} while (false);
return __sub64(($l0 << (5 & 63)), $l2);
}

