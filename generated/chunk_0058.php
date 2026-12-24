<?php
namespace AstroValidation;
function f2064($l0, $l1, $l2, $l3) {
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
f1779($l5, 44);
break 2;
} while (false);
$t3 = $l0 + 4; $t4 = 1; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
} while (false);
$t5 = $l4 + 20; $t6 = 2; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 16; $t8 = 1105436; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l4 + 12; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l4 + 8; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l4 + 4; $t14 = 1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4; $t16 = 1100303; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = f1842($l4, ($l4 + 24) & 0xFFFFFFFF);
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
f1852($l3, $l5);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f2065($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1776(($l2 + 8) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 20; $t1 = 0; if ($t0 + 1 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255);
$t2 = $l2 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l2 + 16; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
f1793(($l2 + 16) & 0xFFFFFFFF, 1100194, 4, 1101776);
f1808(($l2 + 16) & 0xFFFFFFFF, 1100324, 10, $l2);
$t5 = $l2 + 28; $t6 = ($l0 + 24) & 0xFFFFFFFF; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l2 + 24; $t8 = ($l0 + 8) & 0xFFFFFFFF; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
f2066(($l2 + 16) & 0xFFFFFFFF, 1101784, 10, ($l2 + 24) & 0xFFFFFFFF);
f1809(($l2 + 16) & 0xFFFFFFFF, 1100334, 8, $l2);
f1810(($l2 + 16) & 0xFFFFFFFF, 1100342, 14, $l2);
$t9 = $l0; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = $l0 + 4; if ($t10 + 4 > $__hbN) __oob($t10);
f1786(($l2 + 16) & 0xFFFFFFFF, unpack('V', $__hbM, $t9)[1], unpack('V', $__hbM, $t10)[1]);
$t11 = $l2 + 16; if ($t11 + 4 > $__hbN) __oob($t11);
f1779(unpack('V', $__hbM, $t11)[1], 125);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f2066($l0, $l1, $l2, $l3) {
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
f1779($l5, 44);
break 2;
} while (false);
$t3 = $l0 + 4; $t4 = 1; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
} while (false);
$t5 = $l4 + 20; $t6 = 2; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 16; $t8 = 1105436; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l4 + 12; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l4 + 8; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l4 + 4; $t14 = 1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4; $t16 = 1100303; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = f1842($l4, ($l4 + 24) & 0xFFFFFFFF);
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
f2501($l3, $l5);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f2067($l0, $l1, $l2, $l3) {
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
f1779($l5, 44);
break 2;
} while (false);
$t3 = $l0 + 4; $t4 = 1; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
} while (false);
$t5 = $l4 + 20; $t6 = 2; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 16; $t8 = 1105436; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l4 + 12; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l4 + 8; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l4 + 4; $t14 = 1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4; $t16 = 1100303; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = f1842($l4, ($l4 + 24) & 0xFFFFFFFF);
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
f2357($l4, $l5);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f2068($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1776($l2, $l1);
$t0 = $l2 + 12; $t1 = 0; if ($t0 + 1 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255);
$t2 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l2 + 8; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
f1793(($l2 + 8) & 0xFFFFFFFF, 1100194, 4, 1101804);
f2067(($l2 + 8) & 0xFFFFFFFF, 1100460, 4, $l2);
f1992(($l2 + 8) & 0xFFFFFFFF, 1100822, 3, ($l0 + 8) & 0xFFFFFFFF);
f2064(($l2 + 8) & 0xFFFFFFFF, 1100825, 5, ($l0 + 16) & 0xFFFFFFFF);
f1809(($l2 + 8) & 0xFFFFFFFF, 1100972, 6, $l2);
f1790(($l2 + 8) & 0xFFFFFFFF, 1101812, 9, ($l0 + 28) & 0xFFFFFFFF);
f1790(($l2 + 8) & 0xFFFFFFFF, 1100830, 8, ($l0 + 29) & 0xFFFFFFFF);
f1809(($l2 + 8) & 0xFFFFFFFF, 1100334, 8, $l2);
$t5 = $l0; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l0 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
f1786(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t5)[1], unpack('V', $__hbM, $t6)[1]);
$t7 = $l2 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
f1779(unpack('V', $__hbM, $t7)[1], 125);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f2069($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1776(($l2 + 8) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 20; $t1 = 0; if ($t0 + 1 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255);
$t2 = $l2 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l2 + 16; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
f1793(($l2 + 16) & 0xFFFFFFFF, 1100194, 4, 1101836);
f1808(($l2 + 16) & 0xFFFFFFFF, 1100324, 10, $l2);
$t5 = $l2 + 28; $t6 = ($l0 + 24) & 0xFFFFFFFF; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l2 + 24; $t8 = ($l0 + 8) & 0xFFFFFFFF; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
f2070(($l2 + 16) & 0xFFFFFFFF, 1101844, 8, ($l2 + 24) & 0xFFFFFFFF);
f1809(($l2 + 16) & 0xFFFFFFFF, 1100334, 8, $l2);
f1810(($l2 + 16) & 0xFFFFFFFF, 1100342, 14, $l2);
$t9 = $l0; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = $l0 + 4; if ($t10 + 4 > $__hbN) __oob($t10);
f1786(($l2 + 16) & 0xFFFFFFFF, unpack('V', $__hbM, $t9)[1], unpack('V', $__hbM, $t10)[1]);
$t11 = $l2 + 16; if ($t11 + 4 > $__hbN) __oob($t11);
f1779(unpack('V', $__hbM, $t11)[1], 125);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f2070($l0, $l1, $l2, $l3) {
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
f1779($l5, 44);
break 2;
} while (false);
$t3 = $l0 + 4; $t4 = 1; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
} while (false);
$t5 = $l4 + 20; $t6 = 2; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 16; $t8 = 1105436; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l4 + 12; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l4 + 8; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l4 + 4; $t14 = 1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4; $t16 = 1100303; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = f1842($l4, ($l4 + 24) & 0xFFFFFFFF);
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
f2497($l3, $l5);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f2071($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1776($l2, $l1);
$t0 = $l2 + 12; $t1 = 0; if ($t0 + 1 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255);
$t2 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l2 + 8; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
f1793(($l2 + 8) & 0xFFFFFFFF, 1100194, 4, 1101864);
f1808(($l2 + 8) & 0xFFFFFFFF, 1100324, 10, $l2);
f2064(($l2 + 8) & 0xFFFFFFFF, 1100784, 8, ($l0 + 8) & 0xFFFFFFFF);
f1809(($l2 + 8) & 0xFFFFFFFF, 1100334, 8, $l2);
f1810(($l2 + 8) & 0xFFFFFFFF, 1100342, 14, $l2);
f1810(($l2 + 8) & 0xFFFFFFFF, 1100825, 5, $l2);
$t5 = $l0; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l0 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
f1786(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t5)[1], unpack('V', $__hbM, $t6)[1]);
$t7 = $l2 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
f1779(unpack('V', $__hbM, $t7)[1], 125);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f2072($l0, $l1, $l2, $l3) {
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
f1779($l5, 44);
break 2;
} while (false);
$t3 = $l0 + 4; $t4 = 1; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
} while (false);
$t5 = $l4 + 20; $t6 = 2; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 16; $t8 = 1105436; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l4 + 12; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l4 + 8; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l4 + 4; $t14 = 1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4; $t16 = 1100303; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = f1842($l4, ($l4 + 24) & 0xFFFFFFFF);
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
f2077($l3, $l5);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f2073($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1776(($l2 + 8) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 24; $t1 = 0; if ($t0 + 1 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255);
$t2 = $l2 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l2 + 20; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
f2072(($l2 + 20) & 0xFFFFFFFF, 1100194, 4, ($l0 + 64) & 0xFFFFFFFF);
f1984(($l2 + 20) & 0xFFFFFFFF, 1100216, 2, ($l0 + 8) & 0xFFFFFFFF);
f1790(($l2 + 20) & 0xFFFFFFFF, 1101872, 9, ($l0 + 65) & 0xFFFFFFFF);
f1790(($l2 + 20) & 0xFFFFFFFF, 1101881, 5, ($l0 + 66) & 0xFFFFFFFF);
f1790(($l2 + 20) & 0xFFFFFFFF, 1100464, 7, ($l0 + 67) & 0xFFFFFFFF);
f2074(($l2 + 20) & 0xFFFFFFFF, 1101886, 14, ($l0 + 36) & 0xFFFFFFFF);
$t5 = $l2 + 28; $t6 = $l0; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
f2075(($l2 + 20) & 0xFFFFFFFF, 1101900, 6, ($l2 + 28) & 0xFFFFFFFF);
f1998(($l2 + 20) & 0xFFFFFFFF, 1101906, 10, ($l0 + 48) & 0xFFFFFFFF);
f2076(($l2 + 20) & 0xFFFFFFFF, 1100384, 4, ($l0 + 52) & 0xFFFFFFFF);
f1809(($l2 + 20) & 0xFFFFFFFF, 1101916, 10, $l2);
$t7 = $l0; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = $l0 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
f1786(($l2 + 20) & 0xFFFFFFFF, unpack('V', $__hbM, $t7)[1], unpack('V', $__hbM, $t8)[1]);
$t9 = $l2 + 20; if ($t9 + 4 > $__hbN) __oob($t9);
f1779(unpack('V', $__hbM, $t9)[1], 125);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f2074($l0, $l1, $l2, $l3) {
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
f1779($l5, 44);
break 2;
} while (false);
$t3 = $l0 + 4; $t4 = 1; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
} while (false);
$t5 = $l4 + 20; $t6 = 2; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 16; $t8 = 1105436; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l4 + 12; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l4 + 8; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l4 + 4; $t14 = 1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4; $t16 = 1100303; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = f1842($l4, ($l4 + 24) & 0xFFFFFFFF);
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
f1836($l3, $l5);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f2075($l0, $l1, $l2, $l3) {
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
f1779($l5, 44);
break 2;
} while (false);
$t3 = $l0 + 4; $t4 = 1; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
} while (false);
$t5 = $l4 + 20; $t6 = 2; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 16; $t8 = 1105436; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l4 + 12; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l4 + 8; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l4 + 4; $t14 = 1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4; $t16 = 1100303; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = f1842($l4, ($l4 + 24) & 0xFFFFFFFF);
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
f2354($l3, $l5);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f2076($l0, $l1, $l2, $l3) {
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
f1779($l5, 44);
break 2;
} while (false);
$t3 = $l0 + 4; $t4 = 1; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
} while (false);
$t5 = $l4 + 20; $t6 = 2; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 16; $t8 = 1105436; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l4 + 12; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l4 + 8; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l4 + 4; $t14 = 1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4; $t16 = 1100303; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = f1842($l4, ($l4 + 24) & 0xFFFFFFFF);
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
f1828($l3, $l5);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f2077($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
do {
do {
do {
$t0 = $l0; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ord($__hbM[$t0]);
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } else { break 1; }
} while (false);
$t2 = $l2 + 20; $t3 = 1; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l2 + 16; $t5 = 1100303; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l2 + 12; $t7 = 19; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l2 + 8; $t9 = 1101926; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l2 + 4; $t11 = 1; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l2; $t13 = 1100303; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = f1842($l2, ($l2 + 24) & 0xFFFFFFFF);
$l0 = $t14;
$t15 = $l2 + 16; if ($t15 + 8 > $__hbN) __oob($t15);
$t16 = $l2 + 40; $t17 = unpack('P', $__hbM, $t15)[1]; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$t18 = $l2 + 8; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l2 + 32; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$t21 = $l2; if ($t21 + 8 > $__hbN) __oob($t21);
$t22 = $l2 + 24; $t23 = unpack('P', $__hbM, $t21)[1]; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
f1780($l1, ($l2 + 24) & 0xFFFFFFFF, $l0);
break 4;
} while (false);
$t24 = $l2 + 20; $t25 = 1; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l2 + 16; $t27 = 1100303; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l2 + 12; $t29 = 18; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l2 + 8; $t31 = 1101945; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l2 + 4; $t33 = 1; if ($t32 + 4 > $__hbN) __oob($t32);
$__hbM[$t32] = chr($t33 & 255); $__hbM[$t32 + 1] = chr(($t33 >> 8) & 255); $__hbM[$t32 + 2] = chr(($t33 >> 16) & 255); $__hbM[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l2; $t35 = 1100303; if ($t34 + 4 > $__hbN) __oob($t34);
$__hbM[$t34] = chr($t35 & 255); $__hbM[$t34 + 1] = chr(($t35 >> 8) & 255); $__hbM[$t34 + 2] = chr(($t35 >> 16) & 255); $__hbM[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = f1842($l2, ($l2 + 24) & 0xFFFFFFFF);
$l0 = $t36;
$t37 = $l2 + 16; if ($t37 + 8 > $__hbN) __oob($t37);
$t38 = $l2 + 40; $t39 = unpack('P', $__hbM, $t37)[1]; if ($t38 + 8 > $__hbN) __oob($t38);
__st64($__hbM, $t38, $t39);
$t40 = $l2 + 8; if ($t40 + 8 > $__hbN) __oob($t40);
$t41 = $l2 + 32; $t42 = unpack('P', $__hbM, $t40)[1]; if ($t41 + 8 > $__hbN) __oob($t41);
__st64($__hbM, $t41, $t42);
$t43 = $l2; if ($t43 + 8 > $__hbN) __oob($t43);
$t44 = $l2 + 24; $t45 = unpack('P', $__hbM, $t43)[1]; if ($t44 + 8 > $__hbN) __oob($t44);
__st64($__hbM, $t44, $t45);
f1780($l1, ($l2 + 24) & 0xFFFFFFFF, $l0);
break 3;
} while (false);
$t46 = $l2 + 20; $t47 = 1; if ($t46 + 4 > $__hbN) __oob($t46);
$__hbM[$t46] = chr($t47 & 255); $__hbM[$t46 + 1] = chr(($t47 >> 8) & 255); $__hbM[$t46 + 2] = chr(($t47 >> 16) & 255); $__hbM[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l2 + 16; $t49 = 1100303; if ($t48 + 4 > $__hbN) __oob($t48);
$__hbM[$t48] = chr($t49 & 255); $__hbM[$t48 + 1] = chr(($t49 >> 8) & 255); $__hbM[$t48 + 2] = chr(($t49 >> 16) & 255); $__hbM[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l2 + 12; $t51 = 17; if ($t50 + 4 > $__hbN) __oob($t50);
$__hbM[$t50] = chr($t51 & 255); $__hbM[$t50 + 1] = chr(($t51 >> 8) & 255); $__hbM[$t50 + 2] = chr(($t51 >> 16) & 255); $__hbM[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l2 + 8; $t53 = 1101963; if ($t52 + 4 > $__hbN) __oob($t52);
$__hbM[$t52] = chr($t53 & 255); $__hbM[$t52 + 1] = chr(($t53 >> 8) & 255); $__hbM[$t52 + 2] = chr(($t53 >> 16) & 255); $__hbM[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l2 + 4; $t55 = 1; if ($t54 + 4 > $__hbN) __oob($t54);
$__hbM[$t54] = chr($t55 & 255); $__hbM[$t54 + 1] = chr(($t55 >> 8) & 255); $__hbM[$t54 + 2] = chr(($t55 >> 16) & 255); $__hbM[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l2; $t57 = 1100303; if ($t56 + 4 > $__hbN) __oob($t56);
$__hbM[$t56] = chr($t57 & 255); $__hbM[$t56 + 1] = chr(($t57 >> 8) & 255); $__hbM[$t56 + 2] = chr(($t57 >> 16) & 255); $__hbM[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = f1842($l2, ($l2 + 24) & 0xFFFFFFFF);
$l0 = $t58;
$t59 = $l2 + 16; if ($t59 + 8 > $__hbN) __oob($t59);
$t60 = $l2 + 40; $t61 = unpack('P', $__hbM, $t59)[1]; if ($t60 + 8 > $__hbN) __oob($t60);
__st64($__hbM, $t60, $t61);
$t62 = $l2 + 8; if ($t62 + 8 > $__hbN) __oob($t62);
$t63 = $l2 + 32; $t64 = unpack('P', $__hbM, $t62)[1]; if ($t63 + 8 > $__hbN) __oob($t63);
__st64($__hbM, $t63, $t64);
$t65 = $l2; if ($t65 + 8 > $__hbN) __oob($t65);
$t66 = $l2 + 24; $t67 = unpack('P', $__hbM, $t65)[1]; if ($t66 + 8 > $__hbN) __oob($t66);
__st64($__hbM, $t66, $t67);
f1780($l1, ($l2 + 24) & 0xFFFFFFFF, $l0);
break 2;
} while (false);
$t68 = $l2 + 20; $t69 = 1; if ($t68 + 4 > $__hbN) __oob($t68);
$__hbM[$t68] = chr($t69 & 255); $__hbM[$t68 + 1] = chr(($t69 >> 8) & 255); $__hbM[$t68 + 2] = chr(($t69 >> 16) & 255); $__hbM[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l2 + 16; $t71 = 1100303; if ($t70 + 4 > $__hbN) __oob($t70);
$__hbM[$t70] = chr($t71 & 255); $__hbM[$t70 + 1] = chr(($t71 >> 8) & 255); $__hbM[$t70 + 2] = chr(($t71 >> 16) & 255); $__hbM[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l2 + 12; $t73 = 29; if ($t72 + 4 > $__hbN) __oob($t72);
$__hbM[$t72] = chr($t73 & 255); $__hbM[$t72 + 1] = chr(($t73 >> 8) & 255); $__hbM[$t72 + 2] = chr(($t73 >> 16) & 255); $__hbM[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l2 + 8; $t75 = 1101980; if ($t74 + 4 > $__hbN) __oob($t74);
$__hbM[$t74] = chr($t75 & 255); $__hbM[$t74 + 1] = chr(($t75 >> 8) & 255); $__hbM[$t74 + 2] = chr(($t75 >> 16) & 255); $__hbM[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l2 + 4; $t77 = 1; if ($t76 + 4 > $__hbN) __oob($t76);
$__hbM[$t76] = chr($t77 & 255); $__hbM[$t76 + 1] = chr(($t77 >> 8) & 255); $__hbM[$t76 + 2] = chr(($t77 >> 16) & 255); $__hbM[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l2; $t79 = 1100303; if ($t78 + 4 > $__hbN) __oob($t78);
$__hbM[$t78] = chr($t79 & 255); $__hbM[$t78 + 1] = chr(($t79 >> 8) & 255); $__hbM[$t78 + 2] = chr(($t79 >> 16) & 255); $__hbM[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = f1842($l2, ($l2 + 24) & 0xFFFFFFFF);
$l0 = $t80;
$t81 = $l2 + 16; if ($t81 + 8 > $__hbN) __oob($t81);
$t82 = $l2 + 40; $t83 = unpack('P', $__hbM, $t81)[1]; if ($t82 + 8 > $__hbN) __oob($t82);
__st64($__hbM, $t82, $t83);
$t84 = $l2 + 8; if ($t84 + 8 > $__hbN) __oob($t84);
$t85 = $l2 + 32; $t86 = unpack('P', $__hbM, $t84)[1]; if ($t85 + 8 > $__hbN) __oob($t85);
__st64($__hbM, $t85, $t86);
$t87 = $l2; if ($t87 + 8 > $__hbN) __oob($t87);
$t88 = $l2 + 24; $t89 = unpack('P', $__hbM, $t87)[1]; if ($t88 + 8 > $__hbN) __oob($t88);
__st64($__hbM, $t88, $t89);
f1780($l1, ($l2 + 24) & 0xFFFFFFFF, $l0);
} while (false);
$__hbG0 = ($l2 + 48) & 0xFFFFFFFF;
}

function f2078($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l2 + 12; $t1 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
f2040(($l2 + 12) & 0xFFFFFFFF, $l1);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f2079($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l2 + 12; $t1 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
f2080(($l2 + 12) & 0xFFFFFFFF, $l1);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f2080($l0, $l1) {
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
do {
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l0 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 45; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ((ord($__hbM[$t1])) !== 255);
if ($t2) { break 1; }
$t3 = $l0 + 46; if ($t3 + 1 > $__hbN) __oob($t3);
$t4 = ord($__hbM[$t3]);
if ($t4) { break 1; }
$t5 = $l0 + 47; if ($t5 + 1 > $__hbN) __oob($t5);
$t6 = ord($__hbM[$t5]);
if ($t6) { break 1; }
do {
$t7 = $l0 + 36; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = ((unpack('V', $__hbM, $t7)[1]) === 0);
if ($t8) { break 1; }
f1776(($l2 + 16) & 0xFFFFFFFF, $l1);
$t9 = $l2 + 28; $t10 = 0; if ($t9 + 1 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255);
$t11 = $l2 + 16; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = $l2 + 24; $t13 = unpack('V', $__hbM, $t11)[1]; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
f1793(($l2 + 24) & 0xFFFFFFFF, 1100194, 4, 1101752);
f1991(($l2 + 24) & 0xFFFFFFFF, 1100324, 10, ($l0 + 8) & 0xFFFFFFFF);
$t14 = $l2 + 60; $t15 = 0; if ($t14 + 1 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255);
$t16 = $l2 + 48; $t17 = 4; if ($t16 + 8 > $__hbN) __oob($t16);
__st64($__hbM, $t16, $t17);
$t18 = $l2 + 44; $t19 = ($l0 + 24) & 0xFFFFFFFF; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l2 + 32; $t21 = 0; if ($t20 + 4 > $__hbN) __oob($t20);
$__hbM[$t20] = chr($t21 & 255); $__hbM[$t20 + 1] = chr(($t21 >> 8) & 255); $__hbM[$t20 + 2] = chr(($t21 >> 16) & 255); $__hbM[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l0 + 32; if ($t22 + 4 > $__hbN) __oob($t22);
$t23 = $l2 + 56; $t24 = unpack('V', $__hbM, $t22)[1]; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
f1788(($l2 + 24) & 0xFFFFFFFF, 1100668, 4, ($l2 + 32) & 0xFFFFFFFF);
f2342(($l2 + 24) & 0xFFFFFFFF, 1100672, 5, ($l0 + 36) & 0xFFFFFFFF);
f1790(($l2 + 24) & 0xFFFFFFFF, 1100334, 8, ($l0 + 44) & 0xFFFFFFFF);
f1810(($l2 + 24) & 0xFFFFFFFF, 1100342, 14, $l2);
$t25 = $l0; if ($t25 + 4 > $__hbN) __oob($t25);
$t26 = $l0 + 4; if ($t26 + 4 > $__hbN) __oob($t26);
f1786(($l2 + 24) & 0xFFFFFFFF, unpack('V', $__hbM, $t25)[1], unpack('V', $__hbM, $t26)[1]);
$t27 = $l2 + 24; if ($t27 + 4 > $__hbN) __oob($t27);
f1779(unpack('V', $__hbM, $t27)[1], 125);
break 3;
} while (false);
$l3 = ($l0 + 24) & 0xFFFFFFFF;
$l4 = 1;
$t28 = $l0 + 32; if ($t28 + 4 > $__hbN) __oob($t28);
$l5 = unpack('V', $__hbM, $t28)[1];
$t29 = $l0 + 12; if ($t29 + 4 > $__hbN) __oob($t29);
$l6 = unpack('V', $__hbM, $t29)[1];
$t30 = $l0 + 8; if ($t30 + 4 > $__hbN) __oob($t30);
$l7 = unpack('V', $__hbM, $t30)[1];
do {
do {
$t31 = $l0 + 44; if ($t31 + 1 > $__hbN) __oob($t31);
$l8 = ord($__hbM[$t31]);
$t32 = ($l8 === 1);
if ($t32) { break 1; }
$l4 = 0;
break 2;
} while (false);
$t33 = $l0 + 4; if ($t33 + 4 > $__hbN) __oob($t33);
$l9 = unpack('V', $__hbM, $t33)[1];
$t34 = $l0; if ($t34 + 4 > $__hbN) __oob($t34);
$l0 = unpack('V', $__hbM, $t34)[1];
} while (false);
$t35 = $l2 + 60; $t36 = $l8; if ($t35 + 1 > $__hbN) __oob($t35);
$__hbM[$t35] = chr($t36 & 255);
$t37 = $l2 + 52; $t38 = $l6; if ($t37 + 4 > $__hbN) __oob($t37);
$__hbM[$t37] = chr($t38 & 255); $__hbM[$t37 + 1] = chr(($t38 >> 8) & 255); $__hbM[$t37 + 2] = chr(($t38 >> 16) & 255); $__hbM[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l2 + 48; $t40 = $l7; if ($t39 + 4 > $__hbN) __oob($t39);
$__hbM[$t39] = chr($t40 & 255); $__hbM[$t39 + 1] = chr(($t40 >> 8) & 255); $__hbM[$t39 + 2] = chr(($t40 >> 16) & 255); $__hbM[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l2 + 44; $t42 = $l3; if ($t41 + 4 > $__hbN) __oob($t41);
$__hbM[$t41] = chr($t42 & 255); $__hbM[$t41 + 1] = chr(($t42 >> 8) & 255); $__hbM[$t41 + 2] = chr(($t42 >> 16) & 255); $__hbM[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l2 + 56; $t44 = $l5; if ($t43 + 4 > $__hbN) __oob($t43);
$__hbM[$t43] = chr($t44 & 255); $__hbM[$t43 + 1] = chr(($t44 >> 8) & 255); $__hbM[$t43 + 2] = chr(($t44 >> 16) & 255); $__hbM[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l2 + 40; $t46 = $l9; if ($t45 + 4 > $__hbN) __oob($t45);
$__hbM[$t45] = chr($t46 & 255); $__hbM[$t45 + 1] = chr(($t46 >> 8) & 255); $__hbM[$t45 + 2] = chr(($t46 >> 16) & 255); $__hbM[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l2 + 36; $t48 = $l0; if ($t47 + 4 > $__hbN) __oob($t47);
$__hbM[$t47] = chr($t48 & 255); $__hbM[$t47 + 1] = chr(($t48 >> 8) & 255); $__hbM[$t47 + 2] = chr(($t48 >> 16) & 255); $__hbM[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l2 + 32; $t50 = $l4; if ($t49 + 4 > $__hbN) __oob($t49);
$__hbM[$t49] = chr($t50 & 255); $__hbM[$t49 + 1] = chr(($t50 >> 8) & 255); $__hbM[$t49 + 2] = chr(($t50 >> 16) & 255); $__hbM[$t49 + 3] = chr(($t50 >> 24) & 255);
f1812(($l2 + 32) & 0xFFFFFFFF, $l1);
break 2;
} while (false);
f1776(($l2 + 8) & 0xFFFFFFFF, $l1);
$t51 = $l2 + 28; $t52 = 0; if ($t51 + 1 > $__hbN) __oob($t51);
$__hbM[$t51] = chr($t52 & 255);
$t53 = $l2 + 8; if ($t53 + 4 > $__hbN) __oob($t53);
$t54 = $l2 + 24; $t55 = unpack('V', $__hbM, $t53)[1]; if ($t54 + 4 > $__hbN) __oob($t54);
$__hbM[$t54] = chr($t55 & 255); $__hbM[$t54 + 1] = chr(($t55 >> 8) & 255); $__hbM[$t54 + 2] = chr(($t55 >> 16) & 255); $__hbM[$t54 + 3] = chr(($t55 >> 24) & 255);
f1793(($l2 + 24) & 0xFFFFFFFF, 1100194, 4, 1104832);
f1994(($l2 + 24) & 0xFFFFFFFF, 1100852, 13, ($l0 + 45) & 0xFFFFFFFF);
f1991(($l2 + 24) & 0xFFFFFFFF, 1100324, 10, ($l0 + 8) & 0xFFFFFFFF);
f1790(($l2 + 24) & 0xFFFFFFFF, 1100844, 8, ($l0 + 47) & 0xFFFFFFFF);
do {
do {
$t56 = $l0 + 36; if ($t56 + 4 > $__hbN) __oob($t56);
$l1 = unpack('V', $__hbM, $t56)[1];
$t57 = ($l1 === 0);
if ($t57) { break 1; }
$t58 = $l0 + 32; if ($t58 + 4 > $__hbN) __oob($t58);
$l4 = unpack('V', $__hbM, $t58)[1];
$t59 = $l0 + 28; if ($t59 + 4 > $__hbN) __oob($t59);
$l3 = unpack('V', $__hbM, $t59)[1];
$t60 = (($l4) ? $l4 : $l3) + 4; if ($t60 + 4 > $__hbN) __oob($t60);
$l5 = unpack('V', $__hbM, $t60)[1];
$t61 = $l3; if ($t61 + 4 > $__hbN) __oob($t61);
$l4 = unpack('V', $__hbM, $t61)[1];
$t62 = $l1 + 4; if ($t62 + 4 > $__hbN) __oob($t62);
$t63 = (unpack('V', $__hbM, $t62)[1]) + 4; if ($t63 + 4 > $__hbN) __oob($t63);
$t64 = $l2 + 52; $t65 = unpack('V', $__hbM, $t63)[1]; if ($t64 + 4 > $__hbN) __oob($t64);
$__hbM[$t64] = chr($t65 & 255); $__hbM[$t64 + 1] = chr(($t65 >> 8) & 255); $__hbM[$t64 + 2] = chr(($t65 >> 16) & 255); $__hbM[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l2 + 48; $t67 = $l4; if ($t66 + 4 > $__hbN) __oob($t66);
$__hbM[$t66] = chr($t67 & 255); $__hbM[$t66 + 1] = chr(($t67 >> 8) & 255); $__hbM[$t66 + 2] = chr(($t67 >> 16) & 255); $__hbM[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l2 + 44; $t69 = $l5; if ($t68 + 4 > $__hbN) __oob($t68);
$__hbM[$t68] = chr($t69 & 255); $__hbM[$t68 + 1] = chr(($t69 >> 8) & 255); $__hbM[$t68 + 2] = chr(($t69 >> 16) & 255); $__hbM[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l2 + 40; $t71 = $l4; if ($t70 + 4 > $__hbN) __oob($t70);
$__hbM[$t70] = chr($t71 & 255); $__hbM[$t70 + 1] = chr(($t71 >> 8) & 255); $__hbM[$t70 + 2] = chr(($t71 >> 16) & 255); $__hbM[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l2 + 36; $t73 = $l1; if ($t72 + 4 > $__hbN) __oob($t72);
$__hbM[$t72] = chr($t73 & 255); $__hbM[$t72 + 1] = chr(($t73 >> 8) & 255); $__hbM[$t72 + 2] = chr(($t73 >> 16) & 255); $__hbM[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l2 + 32; $t75 = $l0; if ($t74 + 4 > $__hbN) __oob($t74);
$__hbM[$t74] = chr($t75 & 255); $__hbM[$t74 + 1] = chr(($t75 >> 8) & 255); $__hbM[$t74 + 2] = chr(($t75 >> 16) & 255); $__hbM[$t74 + 3] = chr(($t75 >> 24) & 255);
f2343(($l2 + 24) & 0xFFFFFFFF, 1104840, 9, ($l2 + 32) & 0xFFFFFFFF);
break 2;
} while (false);
do {
do {
$t76 = $l0 + 44; if ($t76 + 1 > $__hbN) __oob($t76);
$l4 = ord($__hbM[$t76]);
$t77 = $l4;
if ($t77) { break 1; }
$t78 = $l0 + 32; if ($t78 + 4 > $__hbN) __oob($t78);
$l1 = unpack('V', $__hbM, $t78)[1];
$l3 = 0;
break 2;
} while (false);
$t79 = $l0 + 32; if ($t79 + 4 > $__hbN) __oob($t79);
$l1 = unpack('V', $__hbM, $t79)[1];
$t80 = (($l1) ? $l1 : $l0) + 4; if ($t80 + 4 > $__hbN) __oob($t80);
$l5 = unpack('V', $__hbM, $t80)[1];
$t81 = $l0 + 28; if ($t81 + 4 > $__hbN) __oob($t81);
$t82 = (unpack('V', $__hbM, $t81)[1]); if ($t82 + 4 > $__hbN) __oob($t82);
$l6 = unpack('V', $__hbM, $t82)[1];
$l3 = 1;
} while (false);
$t83 = $l2 + 60; $t84 = $l4; if ($t83 + 1 > $__hbN) __oob($t83);
$__hbM[$t83] = chr($t84 & 255);
$t85 = $l2 + 48; $t86 = 4; if ($t85 + 8 > $__hbN) __oob($t85);
__st64($__hbM, $t85, $t86);
$t87 = $l2 + 56; $t88 = $l1; if ($t87 + 4 > $__hbN) __oob($t87);
$__hbM[$t87] = chr($t88 & 255); $__hbM[$t87 + 1] = chr(($t88 >> 8) & 255); $__hbM[$t87 + 2] = chr(($t88 >> 16) & 255); $__hbM[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = $l2 + 40; $t90 = $l5; if ($t89 + 4 > $__hbN) __oob($t89);
$__hbM[$t89] = chr($t90 & 255); $__hbM[$t89 + 1] = chr(($t90 >> 8) & 255); $__hbM[$t89 + 2] = chr(($t90 >> 16) & 255); $__hbM[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l2 + 36; $t92 = $l6; if ($t91 + 4 > $__hbN) __oob($t91);
$__hbM[$t91] = chr($t92 & 255); $__hbM[$t91 + 1] = chr(($t92 >> 8) & 255); $__hbM[$t91 + 2] = chr(($t92 >> 16) & 255); $__hbM[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l2 + 32; $t94 = $l3; if ($t93 + 4 > $__hbN) __oob($t93);
$__hbM[$t93] = chr($t94 & 255); $__hbM[$t93 + 1] = chr(($t94 >> 8) & 255); $__hbM[$t93 + 2] = chr(($t94 >> 16) & 255); $__hbM[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l2 + 44; $t96 = ($l0 + 24) & 0xFFFFFFFF; if ($t95 + 4 > $__hbN) __oob($t95);
$__hbM[$t95] = chr($t96 & 255); $__hbM[$t95 + 1] = chr(($t96 >> 8) & 255); $__hbM[$t95 + 2] = chr(($t96 >> 16) & 255); $__hbM[$t95 + 3] = chr(($t96 >> 24) & 255);
f1788(($l2 + 24) & 0xFFFFFFFF, 1104840, 9, ($l2 + 32) & 0xFFFFFFFF);
} while (false);
f1790(($l2 + 24) & 0xFFFFFFFF, 1100907, 8, ($l0 + 46) & 0xFFFFFFFF);
f1790(($l2 + 24) & 0xFFFFFFFF, 1100838, 6, 1064353);
$t97 = $l0; if ($t97 + 4 > $__hbN) __oob($t97);
$t98 = $l0 + 4; if ($t98 + 4 > $__hbN) __oob($t98);
f1786(($l2 + 24) & 0xFFFFFFFF, unpack('V', $__hbM, $t97)[1], unpack('V', $__hbM, $t98)[1]);
$t99 = $l2 + 24; if ($t99 + 4 > $__hbN) __oob($t99);
f1779(unpack('V', $__hbM, $t99)[1], 125);
} while (false);
$__hbG0 = ($l2 + 64) & 0xFFFFFFFF;
}

function f2081($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1776(($l2 + 8) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 20; $t1 = 0; if ($t0 + 1 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255);
$t2 = $l2 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l2 + 16; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
f1793(($l2 + 16) & 0xFFFFFFFF, 1100194, 4, 1102024);
$t5 = $l2 + 28; $t6 = ($l0 + 24) & 0xFFFFFFFF; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l2 + 24; $t8 = ($l0 + 8) & 0xFFFFFFFF; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
f2082(($l2 + 16) & 0xFFFFFFFF, 1100384, 4, ($l2 + 24) & 0xFFFFFFFF);
$t9 = $l0; if ($t9 + 4 > $__hbN) __oob($t9);
$t10 = $l0 + 4; if ($t10 + 4 > $__hbN) __oob($t10);
f1786(($l2 + 16) & 0xFFFFFFFF, unpack('V', $__hbM, $t9)[1], unpack('V', $__hbM, $t10)[1]);
$t11 = $l2 + 16; if ($t11 + 4 > $__hbN) __oob($t11);
f1779(unpack('V', $__hbM, $t11)[1], 125);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f2082($l0, $l1, $l2, $l3) {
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
f1779($l5, 44);
break 2;
} while (false);
$t3 = $l0 + 4; $t4 = 1; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
} while (false);
$t5 = $l4 + 20; $t6 = 2; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 16; $t8 = 1105436; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l4 + 12; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l4 + 8; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l4 + 4; $t14 = 1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4; $t16 = 1100303; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = f1842($l4, ($l4 + 24) & 0xFFFFFFFF);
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
f2506($l3, $l5);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f2083($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1776(($l2 + 8) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 24; $t1 = 0; if ($t0 + 1 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255);
$t2 = $l2 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l2 + 20; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
f1793(($l2 + 20) & 0xFFFFFFFF, 1100194, 4, 1102056);
f1790(($l2 + 20) & 0xFFFFFFFF, 1101916, 10, ($l0 + 32) & 0xFFFFFFFF);
f1790(($l2 + 20) & 0xFFFFFFFF, 1101881, 5, ($l0 + 33) & 0xFFFFFFFF);
f2074(($l2 + 20) & 0xFFFFFFFF, 1101886, 14, ($l0 + 8) & 0xFFFFFFFF);
f2084(($l2 + 20) & 0xFFFFFFFF, 1101900, 6, ($l0 + 12) & 0xFFFFFFFF);
f1998(($l2 + 20) & 0xFFFFFFFF, 1101906, 10, ($l0 + 16) & 0xFFFFFFFF);
$t5 = $l2 + 28; $t6 = $l0; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
f2085(($l2 + 20) & 0xFFFFFFFF, 1100384, 4, ($l2 + 28) & 0xFFFFFFFF);
f1810(($l2 + 20) & 0xFFFFFFFF, 1100216, 2, $l2);
f1809(($l2 + 20) & 0xFFFFFFFF, 1101872, 9, $l2);
$t7 = $l0; if ($t7 + 4 > $__hbN) __oob($t7);
$t8 = $l0 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
f1786(($l2 + 20) & 0xFFFFFFFF, unpack('V', $__hbM, $t7)[1], unpack('V', $__hbM, $t8)[1]);
$t9 = $l2 + 20; if ($t9 + 4 > $__hbN) __oob($t9);
f1779(unpack('V', $__hbM, $t9)[1], 125);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f2084($l0, $l1, $l2, $l3) {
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
f1779($l5, 44);
break 2;
} while (false);
$t3 = $l0 + 4; $t4 = 1; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
} while (false);
$t5 = $l4 + 20; $t6 = 2; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 16; $t8 = 1105436; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l4 + 12; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l4 + 8; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l4 + 4; $t14 = 1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4; $t16 = 1100303; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = f1842($l4, ($l4 + 24) & 0xFFFFFFFF);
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
f2397($l3, $l5);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f2085($l0, $l1, $l2, $l3) {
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
f1779($l5, 44);
break 2;
} while (false);
$t3 = $l0 + 4; $t4 = 1; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
} while (false);
$t5 = $l4 + 20; $t6 = 2; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 16; $t8 = 1105436; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l4 + 12; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l4 + 8; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l4 + 4; $t14 = 1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4; $t16 = 1100303; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = f1842($l4, ($l4 + 24) & 0xFFFFFFFF);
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
f2525($l3, $l5);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f2086($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1776($l2, $l1);
$t0 = $l2 + 12; $t1 = 0; if ($t0 + 1 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255);
$t2 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l2 + 8; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
f1793(($l2 + 8) & 0xFFFFFFFF, 1100194, 4, 1102080);
f1790(($l2 + 8) & 0xFFFFFFFF, 1102088, 8, ($l0 + 20) & 0xFFFFFFFF);
f1789(($l2 + 8) & 0xFFFFFFFF, 1100784, 8, ($l0 + 8) & 0xFFFFFFFF);
$t5 = $l0; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l0 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
f1786(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t5)[1], unpack('V', $__hbM, $t6)[1]);
$t7 = $l2 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
f1779(unpack('V', $__hbM, $t7)[1], 125);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f2087($l0, $l1, $l2, $l3) {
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
f1779($l5, 44);
break 2;
} while (false);
$t3 = $l0 + 4; $t4 = 1; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
} while (false);
$t5 = $l4 + 20; $t6 = 2; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 16; $t8 = 1105436; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l4 + 12; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l4 + 8; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l4 + 4; $t14 = 1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4; $t16 = 1100303; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = f1842($l4, ($l4 + 24) & 0xFFFFFFFF);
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
f2091($l3, $l5);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f2088($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1776($l2, $l1);
$t0 = $l2 + 12; $t1 = 0; if ($t0 + 1 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255);
$t2 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l2 + 8; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
f2087(($l2 + 8) & 0xFFFFFFFF, 1100194, 4, ($l0 + 96) & 0xFFFFFFFF);
f1991(($l2 + 8) & 0xFFFFFFFF, 1100324, 10, ($l0 + 8) & 0xFFFFFFFF);
f1984(($l2 + 8) & 0xFFFFFFFF, 1100216, 2, ($l0 + 24) & 0xFFFFFFFF);
f2074(($l2 + 8) & 0xFFFFFFFF, 1101886, 14, ($l0 + 52) & 0xFFFFFFFF);
f1789(($l2 + 8) & 0xFFFFFFFF, 1102096, 10, ($l0 + 56) & 0xFFFFFFFF);
f1796(($l2 + 8) & 0xFFFFFFFF, 1102106, 18, ($l0 + 64) & 0xFFFFFFFF);
f2089(($l2 + 8) & 0xFFFFFFFF, 1102124, 10, ($l0 + 68) & 0xFFFFFFFF);
f2090(($l2 + 8) & 0xFFFFFFFF, 1100384, 4, ($l0 + 84) & 0xFFFFFFFF);
f1790(($l2 + 8) & 0xFFFFFFFF, 1102134, 8, ($l0 + 97) & 0xFFFFFFFF);
f1790(($l2 + 8) & 0xFFFFFFFF, 1100464, 7, ($l0 + 98) & 0xFFFFFFFF);
$t5 = $l0; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l0 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
f1786(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t5)[1], unpack('V', $__hbM, $t6)[1]);
$t7 = $l2 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
f1779(unpack('V', $__hbM, $t7)[1], 125);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f2089($l0, $l1, $l2, $l3) {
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
f1779($l5, 44);
break 2;
} while (false);
$t3 = $l0 + 4; $t4 = 1; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
} while (false);
$t5 = $l4 + 20; $t6 = 2; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 16; $t8 = 1105436; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l4 + 12; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l4 + 8; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l4 + 4; $t14 = 1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4; $t16 = 1100303; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = f1842($l4, ($l4 + 24) & 0xFFFFFFFF);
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
f2464($l3, $l5);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

