<?php
namespace AstroValidation;
function f2347($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1776($l2, $l1);
$t0 = $l2 + 12; $t1 = 0; if ($t0 + 1 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255);
$t2 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l2 + 8; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
f1793(($l2 + 8) & 0xFFFFFFFF, 1100194, 4, 1101752);
f1808(($l2 + 8) & 0xFFFFFFFF, 1100324, 10, $l2);
$t5 = $l2 + 44; $t6 = 0; if ($t5 + 1 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255);
$t7 = $l2 + 32; $t8 = 4; if ($t7 + 8 > $__hbN) __oob($t7);
__st64($__hbM, $t7, $t8);
$t9 = $l2 + 16; $t10 = 1; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0 + 8; if ($t11 + 8 > $__hbN) __oob($t11);
$t12 = $l2 + 20; $t13 = unpack('P', $__hbM, $t11)[1]; if ($t12 + 8 > $__hbN) __oob($t12);
__st64($__hbM, $t12, $t13);
$t14 = $l0; if ($t14 + 4 > $__hbN) __oob($t14);
$l1 = unpack('V', $__hbM, $t14)[1];
$t15 = $l2 + 28; $t16 = ($l1 + 24) & 0xFFFFFFFF; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l1 + 32; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = $l2 + 40; $t19 = unpack('V', $__hbM, $t17)[1]; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
f1788(($l2 + 8) & 0xFFFFFFFF, 1100668, 4, ($l2 + 16) & 0xFFFFFFFF);
$t20 = $l0 + 4; if ($t20 + 4 > $__hbN) __oob($t20);
f1930(($l2 + 8) & 0xFFFFFFFF, 1100672, 5, unpack('V', $__hbM, $t20)[1]);
f1790(($l2 + 8) & 0xFFFFFFFF, 1100334, 8, 1064353);
f1810(($l2 + 8) & 0xFFFFFFFF, 1100342, 14, $l2);
$t21 = $l0 + 16; if ($t21 + 4 > $__hbN) __oob($t21);
$t22 = $l0 + 20; if ($t22 + 4 > $__hbN) __oob($t22);
f1786(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t21)[1], unpack('V', $__hbM, $t22)[1]);
$t23 = $l2 + 8; if ($t23 + 4 > $__hbN) __oob($t23);
f1779(unpack('V', $__hbM, $t23)[1], 125);
$__hbG0 = ($l2 + 48) & 0xFFFFFFFF;
}

function f2348($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$l0 = ($l3 + 4) & 0xFFFFFFFF;
do {
do {
do {
do {
$t1 = $l3; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ord($__hbM[$t1]);
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } else { break 1; }
} while (false);
f1944($l0, $l1);
break 3;
} while (false);
f1776(($l2 + 8) & 0xFFFFFFFF, $l1);
$t3 = $l2 + 24; $t4 = 0; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
$t5 = $l2 + 8; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l2 + 20; $t7 = unpack('V', $__hbM, $t5)[1]; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
f1793(($l2 + 20) & 0xFFFFFFFF, 1100194, 4, 1104888);
$t8 = $l0; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = $l2 + 28; $t10 = ((unpack('V', $__hbM, $t8)[1]) + 8) & 0xFFFFFFFF; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
f2349(($l2 + 20) & 0xFFFFFFFF, 1100816, 6, ($l2 + 28) & 0xFFFFFFFF);
$t11 = $l0; if ($t11 + 4 > $__hbN) __oob($t11);
f2021(($l2 + 20) & 0xFFFFFFFF, 1103112, 8, ((unpack('V', $__hbM, $t11)[1]) + 16) & 0xFFFFFFFF);
f1790(($l2 + 20) & 0xFFFFFFFF, 1100334, 8, 1064353);
f1790(($l2 + 20) & 0xFFFFFFFF, 1100830, 8, 1064353);
$t12 = $l0; if ($t12 + 4 > $__hbN) __oob($t12);
$l0 = unpack('V', $__hbM, $t12)[1];
$t13 = $l0; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l0 + 4; if ($t14 + 4 > $__hbN) __oob($t14);
f1786(($l2 + 20) & 0xFFFFFFFF, unpack('V', $__hbM, $t13)[1], unpack('V', $__hbM, $t14)[1]);
$t15 = $l2 + 20; if ($t15 + 4 > $__hbN) __oob($t15);
f1779(unpack('V', $__hbM, $t15)[1], 125);
break 2;
} while (false);
f1941($l0, $l1);
} while (false);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f2349($l0, $l1, $l2, $l3) {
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
f2348($l3, $l5);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f2350($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l2 + 20; $t1 = 1; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2 + 16; $t3 = 1100303; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l2 + 12; $t5 = 2; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l2 + 8; $t7 = 1104219; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l2 + 4; $t9 = 1; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l2; $t11 = 1100303; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = f1842($l2, ($l2 + 24) & 0xFFFFFFFF);
$l3 = $t12;
$t13 = $l2 + 16; if ($t13 + 8 > $__hbN) __oob($t13);
$t14 = $l2 + 40; $t15 = unpack('P', $__hbM, $t13)[1]; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$t16 = $l2 + 8; if ($t16 + 8 > $__hbN) __oob($t16);
$t17 = $l2 + 32; $t18 = unpack('P', $__hbM, $t16)[1]; if ($t17 + 8 > $__hbN) __oob($t17);
__st64($__hbM, $t17, $t18);
$t19 = $l2; if ($t19 + 8 > $__hbN) __oob($t19);
$t20 = $l2 + 24; $t21 = unpack('P', $__hbM, $t19)[1]; if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
f1780($l1, ($l2 + 24) & 0xFFFFFFFF, $l3);
$__hbG0 = ($l2 + 48) & 0xFFFFFFFF;
}

function f2351($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$t0 = $l3 + 8; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3; $t3 = 0; if ($t2 + 8 > $__hbN) __oob($t2);
__st64($__hbM, $t2, $t3);
do {
$t4 = (($l1 & 64) === 0);
if ($t4) { break 1; }
$l2 = 1;
$t5 = $l3 + 8; $t6 = 1; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l3; $t8 = 100; if ($t7 + 1 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255);
} while (false);
do {
$t9 = (($l1 & 1) === 0);
if ($t9) { break 1; }
$t10 = ($l3 | $l2); $t11 = 103; if ($t10 + 1 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t12 = $l3 + 8; $t13 = $l2; if ($t12 + 4 > $__hbN) __oob($t12);
$__hbM[$t12] = chr($t13 & 255); $__hbM[$t12 + 1] = chr(($t13 >> 8) & 255); $__hbM[$t12 + 2] = chr(($t13 >> 16) & 255); $__hbM[$t12 + 3] = chr(($t13 >> 24) & 255);
} while (false);
do {
$t14 = (($l1 & 2) === 0);
if ($t14) { break 1; }
$t15 = ($l3 | $l2); $t16 = 105; if ($t15 + 1 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255);
$t17 = $l3 + 8; if ($t17 + 4 > $__hbN) __oob($t17);
$l2 = ((unpack('V', $__hbM, $t17)[1]) + 1) & 0xFFFFFFFF;
$t18 = $l3 + 8; $t19 = $l2; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
} while (false);
do {
$t20 = (($l1 & 4) === 0);
if ($t20) { break 1; }
$t21 = (($l3 + $l2) & 0xFFFFFFFF); $t22 = 109; if ($t21 + 1 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255);
$t23 = $l3 + 8; if ($t23 + 4 > $__hbN) __oob($t23);
$l2 = ((unpack('V', $__hbM, $t23)[1]) + 1) & 0xFFFFFFFF;
$t24 = $l3 + 8; $t25 = $l2; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
} while (false);
do {
$t26 = (($l1 & 8) === 0);
if ($t26) { break 1; }
$t27 = (($l3 + $l2) & 0xFFFFFFFF); $t28 = 115; if ($t27 + 1 > $__hbN) __oob($t27);
$__hbM[$t27] = chr($t28 & 255);
$t29 = $l3 + 8; if ($t29 + 4 > $__hbN) __oob($t29);
$l2 = ((unpack('V', $__hbM, $t29)[1]) + 1) & 0xFFFFFFFF;
$t30 = $l3 + 8; $t31 = $l2; if ($t30 + 4 > $__hbN) __oob($t30);
$__hbM[$t30] = chr($t31 & 255); $__hbM[$t30 + 1] = chr(($t31 >> 8) & 255); $__hbM[$t30 + 2] = chr(($t31 >> 16) & 255); $__hbM[$t30 + 3] = chr(($t31 >> 24) & 255);
} while (false);
do {
$t32 = (($l1 & 16) === 0);
if ($t32) { break 1; }
$t33 = (($l3 + $l2) & 0xFFFFFFFF); $t34 = 117; if ($t33 + 1 > $__hbN) __oob($t33);
$__hbM[$t33] = chr($t34 & 255);
$t35 = $l3 + 8; if ($t35 + 4 > $__hbN) __oob($t35);
$l2 = ((unpack('V', $__hbM, $t35)[1]) + 1) & 0xFFFFFFFF;
$t36 = $l3 + 8; $t37 = $l2; if ($t36 + 4 > $__hbN) __oob($t36);
$__hbM[$t36] = chr($t37 & 255); $__hbM[$t36 + 1] = chr(($t37 >> 8) & 255); $__hbM[$t36 + 2] = chr(($t37 >> 16) & 255); $__hbM[$t36 + 3] = chr(($t37 >> 24) & 255);
} while (false);
do {
$t38 = (__s32((__s8_32($l1 & 255))) > __s32(4294967295));
if ($t38) { break 1; }
$t39 = (($l3 + $l2) & 0xFFFFFFFF); $t40 = 118; if ($t39 + 1 > $__hbN) __oob($t39);
$__hbM[$t39] = chr($t40 & 255);
$t41 = $l3 + 8; if ($t41 + 4 > $__hbN) __oob($t41);
$l2 = ((unpack('V', $__hbM, $t41)[1]) + 1) & 0xFFFFFFFF;
$t42 = $l3 + 8; $t43 = $l2; if ($t42 + 4 > $__hbN) __oob($t42);
$__hbM[$t42] = chr($t43 & 255); $__hbM[$t42 + 1] = chr(($t43 >> 8) & 255); $__hbM[$t42 + 2] = chr(($t43 >> 16) & 255); $__hbM[$t42 + 3] = chr(($t43 >> 24) & 255);
} while (false);
do {
$t44 = (($l1 & 32) === 0);
if ($t44) { break 1; }
$t45 = (($l3 + $l2) & 0xFFFFFFFF); $t46 = 121; if ($t45 + 1 > $__hbN) __oob($t45);
$__hbM[$t45] = chr($t46 & 255);
$t47 = $l3 + 8; if ($t47 + 4 > $__hbN) __oob($t47);
$t48 = $l3 + 8; $t49 = ((unpack('V', $__hbM, $t47)[1]) + 1) & 0xFFFFFFFF; if ($t48 + 4 > $__hbN) __oob($t48);
$__hbM[$t48] = chr($t49 & 255); $__hbM[$t48 + 1] = chr(($t49 >> 8) & 255); $__hbM[$t48 + 2] = chr(($t49 >> 16) & 255); $__hbM[$t48 + 3] = chr(($t49 >> 24) & 255);
} while (false);
$t50 = $l3 + 8; if ($t50 + 4 > $__hbN) __oob($t50);
$t51 = $l0 + 8; $t52 = unpack('V', $__hbM, $t50)[1]; if ($t51 + 4 > $__hbN) __oob($t51);
$__hbM[$t51] = chr($t52 & 255); $__hbM[$t51 + 1] = chr(($t52 >> 8) & 255); $__hbM[$t51 + 2] = chr(($t52 >> 16) & 255); $__hbM[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l3; if ($t53 + 8 > $__hbN) __oob($t53);
$t54 = $l0; $t55 = unpack('P', $__hbM, $t53)[1]; if ($t54 + 8 > $__hbN) __oob($t54);
__st64($__hbM, $t54, $t55);
}

function f2352($l0, $l1) {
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
$t0 = $l0; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ord($__hbM[$t0]);
if ($t1 === 0) { break 4; } elseif ($t1 === 1) { break 5; } elseif ($t1 === 2) { break 6; } elseif ($t1 === 3) { break 7; } elseif ($t1 === 4) { break 8; } elseif ($t1 === 5) { break 9; } elseif ($t1 === 6) { break 10; } elseif ($t1 === 7) { break 11; } elseif ($t1 === 8) { break 12; } elseif ($t1 === 9) { break 13; } elseif ($t1 === 10) { break 14; } elseif ($t1 === 11) { break 15; } elseif ($t1 === 12) { break 16; } elseif ($t1 === 13) { break 17; } elseif ($t1 === 14) { break 18; } elseif ($t1 === 15) { break 19; } elseif ($t1 === 16) { break 20; } elseif ($t1 === 17) { break 21; } elseif ($t1 === 18) { break 22; } elseif ($t1 === 19) { break 23; } elseif ($t1 === 20) { break 24; } elseif ($t1 === 21) { break 25; } elseif ($t1 === 22) { break 26; } elseif ($t1 === 23) { break 27; } elseif ($t1 === 24) { break 28; } elseif ($t1 === 25) { break 29; } elseif ($t1 === 26) { break 30; } elseif ($t1 === 27) { break 31; } elseif ($t1 === 28) { break 32; } elseif ($t1 === 29) { break 33; } elseif ($t1 === 30) { break 34; } elseif ($t1 === 31) { break 35; } elseif ($t1 === 32) { break 36; } elseif ($t1 === 33) { break 37; } elseif ($t1 === 34) { break 38; } elseif ($t1 === 35) { break 39; } elseif ($t1 === 36) { break 40; } elseif ($t1 === 37) { break 41; } elseif ($t1 === 38) { break 42; } elseif ($t1 === 39) { break 43; } elseif ($t1 === 40) { break 1; } elseif ($t1 === 41) { break 1; } elseif ($t1 === 42) { break 1; } elseif ($t1 === 43) { break 1; } elseif ($t1 === 44) { break 1; } elseif ($t1 === 45) { break 1; } elseif ($t1 === 46) { break 1; } elseif ($t1 === 47) { break 1; } elseif ($t1 === 48) { break 44; } elseif ($t1 === 49) { break 45; } elseif ($t1 === 50) { break 46; } elseif ($t1 === 51) { break 1; } elseif ($t1 === 52) { break 1; } elseif ($t1 === 53) { break 1; } elseif ($t1 === 54) { break 1; } elseif ($t1 === 55) { break 1; } elseif ($t1 === 56) { break 1; } elseif ($t1 === 57) { break 1; } elseif ($t1 === 58) { break 1; } elseif ($t1 === 59) { break 1; } elseif ($t1 === 60) { break 1; } elseif ($t1 === 61) { break 1; } elseif ($t1 === 62) { break 1; } elseif ($t1 === 63) { break 1; } elseif ($t1 === 64) { break 2; } elseif ($t1 === 65) { break 3; } else { break 4; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2353(($l0 + 4) & 0xFFFFFFFF, $l1);
return;
} while (false);
f1798($l0, $l1);
return;
} while (false);
f1934(($l0 + 4) & 0xFFFFFFFF, $l1);
return;
} while (false);
f1935(($l0 + 4) & 0xFFFFFFFF, $l1);
return;
} while (false);
f1936(($l0 + 4) & 0xFFFFFFFF, $l1);
return;
} while (false);
f1937(($l0 + 4) & 0xFFFFFFFF, $l1);
return;
} while (false);
f1938(($l0 + 4) & 0xFFFFFFFF, $l1);
return;
} while (false);
f1939(($l0 + 4) & 0xFFFFFFFF, $l1);
return;
} while (false);
f1943(($l0 + 4) & 0xFFFFFFFF, $l1);
return;
} while (false);
f1944(($l0 + 4) & 0xFFFFFFFF, $l1);
return;
} while (false);
f1945(($l0 + 4) & 0xFFFFFFFF, $l1);
return;
} while (false);
f1940(($l0 + 4) & 0xFFFFFFFF, $l1);
return;
} while (false);
f1946(($l0 + 4) & 0xFFFFFFFF, $l1);
return;
} while (false);
f1947(($l0 + 4) & 0xFFFFFFFF, $l1);
return;
} while (false);
f1948(($l0 + 4) & 0xFFFFFFFF, $l1);
return;
} while (false);
f1949(($l0 + 4) & 0xFFFFFFFF, $l1);
return;
} while (false);
f1950(($l0 + 4) & 0xFFFFFFFF, $l1);
return;
} while (false);
f1951(($l0 + 4) & 0xFFFFFFFF, $l1);
return;
} while (false);
f1952(($l0 + 4) & 0xFFFFFFFF, $l1);
return;
} while (false);
f1953(($l0 + 4) & 0xFFFFFFFF, $l1);
return;
} while (false);
f1954(($l0 + 4) & 0xFFFFFFFF, $l1);
return;
} while (false);
f1955(($l0 + 4) & 0xFFFFFFFF, $l1);
return;
} while (false);
f1956(($l0 + 4) & 0xFFFFFFFF, $l1);
return;
} while (false);
f1957(($l0 + 4) & 0xFFFFFFFF, $l1);
return;
} while (false);
f1958(($l0 + 4) & 0xFFFFFFFF, $l1);
return;
} while (false);
f1833(($l0 + 4) & 0xFFFFFFFF, $l1);
return;
} while (false);
f1959(($l0 + 4) & 0xFFFFFFFF, $l1);
return;
} while (false);
f1960(($l0 + 4) & 0xFFFFFFFF, $l1);
return;
} while (false);
f1961(($l0 + 4) & 0xFFFFFFFF, $l1);
return;
} while (false);
f1941(($l0 + 4) & 0xFFFFFFFF, $l1);
return;
} while (false);
f1962(($l0 + 4) & 0xFFFFFFFF, $l1);
return;
} while (false);
f1963(($l0 + 4) & 0xFFFFFFFF, $l1);
return;
} while (false);
f1964(($l0 + 4) & 0xFFFFFFFF, $l1);
return;
} while (false);
f1965(($l0 + 4) & 0xFFFFFFFF, $l1);
return;
} while (false);
f1966(($l0 + 4) & 0xFFFFFFFF, $l1);
return;
} while (false);
f1967(($l0 + 4) & 0xFFFFFFFF, $l1);
return;
} while (false);
f1968(($l0 + 4) & 0xFFFFFFFF, $l1);
return;
} while (false);
f1969(($l0 + 4) & 0xFFFFFFFF, $l1);
return;
} while (false);
f1970(($l0 + 4) & 0xFFFFFFFF, $l1);
return;
} while (false);
f1971(($l0 + 4) & 0xFFFFFFFF, $l1);
return;
} while (false);
f1972(($l0 + 4) & 0xFFFFFFFF, $l1);
return;
} while (false);
f1973(($l0 + 4) & 0xFFFFFFFF, $l1);
return;
} while (false);
f1974(($l0 + 4) & 0xFFFFFFFF, $l1);
return;
} while (false);
f1975(($l0 + 4) & 0xFFFFFFFF, $l1);
return;
} while (false);
f1976(($l0 + 4) & 0xFFFFFFFF, $l1);
}

function f2353($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
f2375(unpack('V', $__hbM, $t0)[1], $l1);
}

function f2354($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l0 = unpack('V', $__hbM, $t0)[1];
$t1 = $l2 + 8; $t2 = ($l0 + 40) & 0xFFFFFFFF; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0 + 44; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l2 + 12; $t5 = unpack('V', $__hbM, $t3)[1]; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
f2355(($l2 + 8) & 0xFFFFFFFF, $l1);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f2355($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1881($l2, $l1);
$t0 = $l2 + 12; $t1 = 0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l2 + 8; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0; if ($t5 + 4 > $__hbN) __oob($t5);
f1805(unpack('V', $__hbM, $t5)[1], ($l2 + 8) & 0xFFFFFFFF);
$t6 = $l0 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
f2041(unpack('V', $__hbM, $t6)[1], ($l2 + 8) & 0xFFFFFFFF);
$t7 = $l2 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
f1779(unpack('V', $__hbM, $t7)[1], 93);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f2356($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l0 = unpack('V', $__hbM, $t0)[1];
$t1 = $l2 + 8; $t2 = ($l0 + 12) & 0xFFFFFFFF; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0 + 16; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l2 + 12; $t5 = unpack('V', $__hbM, $t3)[1]; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
f2355(($l2 + 8) & 0xFFFFFFFF, $l1);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f2357($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l2 + 20; $t1 = 1; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2 + 16; $t3 = 1100303; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l2 + 12; $t5 = 4; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l2 + 8; $t7 = 1100218; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l2 + 4; $t9 = 1; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l2; $t11 = 1100303; if ($t10 + 4 > $__hbN) __oob($t10);
$__hbM[$t10] = chr($t11 & 255); $__hbM[$t10 + 1] = chr(($t11 >> 8) & 255); $__hbM[$t10 + 2] = chr(($t11 >> 16) & 255); $__hbM[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = f1842($l2, ($l2 + 24) & 0xFFFFFFFF);
$l3 = $t12;
$t13 = $l2 + 16; if ($t13 + 8 > $__hbN) __oob($t13);
$t14 = $l2 + 40; $t15 = unpack('P', $__hbM, $t13)[1]; if ($t14 + 8 > $__hbN) __oob($t14);
__st64($__hbM, $t14, $t15);
$t16 = $l2 + 8; if ($t16 + 8 > $__hbN) __oob($t16);
$t17 = $l2 + 32; $t18 = unpack('P', $__hbM, $t16)[1]; if ($t17 + 8 > $__hbN) __oob($t17);
__st64($__hbM, $t17, $t18);
$t19 = $l2; if ($t19 + 8 > $__hbN) __oob($t19);
$t20 = $l2 + 24; $t21 = unpack('P', $__hbM, $t19)[1]; if ($t20 + 8 > $__hbN) __oob($t20);
__st64($__hbM, $t20, $t21);
f1780($l1, ($l2 + 24) & 0xFFFFFFFF, $l3);
$__hbG0 = ($l2 + 48) & 0xFFFFFFFF;
}

function f2358($l0, $l1, $l2, $l3) {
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
f2365($l3, $l5);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f2359($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l0 = unpack('V', $__hbM, $t0)[1];
f1776(($l2 + 8) & 0xFFFFFFFF, $l1);
$t1 = $l2 + 24; $t2 = 0; if ($t1 + 1 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255);
$t3 = $l2 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l2 + 20; $t5 = unpack('V', $__hbM, $t3)[1]; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
f1793(($l2 + 20) & 0xFFFFFFFF, 1100194, 4, 1104912);
$t6 = $l2 + 28; $t7 = $l0; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
f2358(($l2 + 20) & 0xFFFFFFFF, 1100825, 5, ($l2 + 28) & 0xFFFFFFFF);
f1790(($l2 + 20) & 0xFFFFFFFF, 1104920, 4, ($l0 + 28) & 0xFFFFFFFF);
$t8 = $l0; if ($t8 + 4 > $__hbN) __oob($t8);
$t9 = $l0 + 28; if ($t9 + 1 > $__hbN) __oob($t9);
$t10 = $l0 + 4; if ($t10 + 4 > $__hbN) __oob($t10);
f1786(($l2 + 20) & 0xFFFFFFFF, ((unpack('V', $__hbM, $t8)[1]) + 4294967295) & 0xFFFFFFFF, (((ord($__hbM[$t9])) ? 1 : 2) + (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF);
$t11 = $l2 + 20; if ($t11 + 4 > $__hbN) __oob($t11);
f1779(unpack('V', $__hbM, $t11)[1], 125);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f2360($l0, $l1) {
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
$t0 = $l0; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ord($__hbM[$t0]);
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } elseif ($t1 === 4) { break 5; } elseif ($t1 === 5) { break 6; } elseif ($t1 === 6) { break 7; } elseif ($t1 === 7) { break 8; } elseif ($t1 === 8) { break 9; } elseif ($t1 === 9) { break 10; } elseif ($t1 === 10) { break 11; } elseif ($t1 === 11) { break 12; } elseif ($t1 === 12) { break 13; } elseif ($t1 === 13) { break 14; } elseif ($t1 === 14) { break 15; } elseif ($t1 === 15) { break 16; } else { break 1; }
} while (false);
$t2 = $l2 + 20; $t3 = 1; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l2 + 16; $t5 = 1100303; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l2 + 12; $t7 = 1; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l2 + 8; $t9 = 1104924; if ($t8 + 4 > $__hbN) __oob($t8);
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
break 16;
} while (false);
$t24 = $l2 + 20; $t25 = 1; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l2 + 16; $t27 = 1100303; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l2 + 12; $t29 = 2; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l2 + 8; $t31 = 1104925; if ($t30 + 4 > $__hbN) __oob($t30);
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
break 15;
} while (false);
$t46 = $l2 + 20; $t47 = 1; if ($t46 + 4 > $__hbN) __oob($t46);
$__hbM[$t46] = chr($t47 & 255); $__hbM[$t46 + 1] = chr(($t47 >> 8) & 255); $__hbM[$t46 + 2] = chr(($t47 >> 16) & 255); $__hbM[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l2 + 16; $t49 = 1100303; if ($t48 + 4 > $__hbN) __oob($t48);
$__hbM[$t48] = chr($t49 & 255); $__hbM[$t48 + 1] = chr(($t49 >> 8) & 255); $__hbM[$t48 + 2] = chr(($t49 >> 16) & 255); $__hbM[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l2 + 12; $t51 = 2; if ($t50 + 4 > $__hbN) __oob($t50);
$__hbM[$t50] = chr($t51 & 255); $__hbM[$t50 + 1] = chr(($t51 >> 8) & 255); $__hbM[$t50 + 2] = chr(($t51 >> 16) & 255); $__hbM[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l2 + 8; $t53 = 1104927; if ($t52 + 4 > $__hbN) __oob($t52);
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
break 14;
} while (false);
$t68 = $l2 + 20; $t69 = 1; if ($t68 + 4 > $__hbN) __oob($t68);
$__hbM[$t68] = chr($t69 & 255); $__hbM[$t68 + 1] = chr(($t69 >> 8) & 255); $__hbM[$t68 + 2] = chr(($t69 >> 16) & 255); $__hbM[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l2 + 16; $t71 = 1100303; if ($t70 + 4 > $__hbN) __oob($t70);
$__hbM[$t70] = chr($t71 & 255); $__hbM[$t70 + 1] = chr(($t71 >> 8) & 255); $__hbM[$t70 + 2] = chr(($t71 >> 16) & 255); $__hbM[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l2 + 12; $t73 = 2; if ($t72 + 4 > $__hbN) __oob($t72);
$__hbM[$t72] = chr($t73 & 255); $__hbM[$t72 + 1] = chr(($t73 >> 8) & 255); $__hbM[$t72 + 2] = chr(($t73 >> 16) & 255); $__hbM[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l2 + 8; $t75 = 1104929; if ($t74 + 4 > $__hbN) __oob($t74);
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
break 13;
} while (false);
$t90 = $l2 + 20; $t91 = 1; if ($t90 + 4 > $__hbN) __oob($t90);
$__hbM[$t90] = chr($t91 & 255); $__hbM[$t90 + 1] = chr(($t91 >> 8) & 255); $__hbM[$t90 + 2] = chr(($t91 >> 16) & 255); $__hbM[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l2 + 16; $t93 = 1100303; if ($t92 + 4 > $__hbN) __oob($t92);
$__hbM[$t92] = chr($t93 & 255); $__hbM[$t92 + 1] = chr(($t93 >> 8) & 255); $__hbM[$t92 + 2] = chr(($t93 >> 16) & 255); $__hbM[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l2 + 12; $t95 = 2; if ($t94 + 4 > $__hbN) __oob($t94);
$__hbM[$t94] = chr($t95 & 255); $__hbM[$t94 + 1] = chr(($t95 >> 8) & 255); $__hbM[$t94 + 2] = chr(($t95 >> 16) & 255); $__hbM[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l2 + 8; $t97 = 1104931; if ($t96 + 4 > $__hbN) __oob($t96);
$__hbM[$t96] = chr($t97 & 255); $__hbM[$t96 + 1] = chr(($t97 >> 8) & 255); $__hbM[$t96 + 2] = chr(($t97 >> 16) & 255); $__hbM[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l2 + 4; $t99 = 1; if ($t98 + 4 > $__hbN) __oob($t98);
$__hbM[$t98] = chr($t99 & 255); $__hbM[$t98 + 1] = chr(($t99 >> 8) & 255); $__hbM[$t98 + 2] = chr(($t99 >> 16) & 255); $__hbM[$t98 + 3] = chr(($t99 >> 24) & 255);
$t100 = $l2; $t101 = 1100303; if ($t100 + 4 > $__hbN) __oob($t100);
$__hbM[$t100] = chr($t101 & 255); $__hbM[$t100 + 1] = chr(($t101 >> 8) & 255); $__hbM[$t100 + 2] = chr(($t101 >> 16) & 255); $__hbM[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = f1842($l2, ($l2 + 24) & 0xFFFFFFFF);
$l0 = $t102;
$t103 = $l2 + 16; if ($t103 + 8 > $__hbN) __oob($t103);
$t104 = $l2 + 40; $t105 = unpack('P', $__hbM, $t103)[1]; if ($t104 + 8 > $__hbN) __oob($t104);
__st64($__hbM, $t104, $t105);
$t106 = $l2 + 8; if ($t106 + 8 > $__hbN) __oob($t106);
$t107 = $l2 + 32; $t108 = unpack('P', $__hbM, $t106)[1]; if ($t107 + 8 > $__hbN) __oob($t107);
__st64($__hbM, $t107, $t108);
$t109 = $l2; if ($t109 + 8 > $__hbN) __oob($t109);
$t110 = $l2 + 24; $t111 = unpack('P', $__hbM, $t109)[1]; if ($t110 + 8 > $__hbN) __oob($t110);
__st64($__hbM, $t110, $t111);
f1780($l1, ($l2 + 24) & 0xFFFFFFFF, $l0);
break 12;
} while (false);
$t112 = $l2 + 20; $t113 = 1; if ($t112 + 4 > $__hbN) __oob($t112);
$__hbM[$t112] = chr($t113 & 255); $__hbM[$t112 + 1] = chr(($t113 >> 8) & 255); $__hbM[$t112 + 2] = chr(($t113 >> 16) & 255); $__hbM[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l2 + 16; $t115 = 1100303; if ($t114 + 4 > $__hbN) __oob($t114);
$__hbM[$t114] = chr($t115 & 255); $__hbM[$t114 + 1] = chr(($t115 >> 8) & 255); $__hbM[$t114 + 2] = chr(($t115 >> 16) & 255); $__hbM[$t114 + 3] = chr(($t115 >> 24) & 255);
$t116 = $l2 + 12; $t117 = 2; if ($t116 + 4 > $__hbN) __oob($t116);
$__hbM[$t116] = chr($t117 & 255); $__hbM[$t116 + 1] = chr(($t117 >> 8) & 255); $__hbM[$t116 + 2] = chr(($t117 >> 16) & 255); $__hbM[$t116 + 3] = chr(($t117 >> 24) & 255);
$t118 = $l2 + 8; $t119 = 1104933; if ($t118 + 4 > $__hbN) __oob($t118);
$__hbM[$t118] = chr($t119 & 255); $__hbM[$t118 + 1] = chr(($t119 >> 8) & 255); $__hbM[$t118 + 2] = chr(($t119 >> 16) & 255); $__hbM[$t118 + 3] = chr(($t119 >> 24) & 255);
$t120 = $l2 + 4; $t121 = 1; if ($t120 + 4 > $__hbN) __oob($t120);
$__hbM[$t120] = chr($t121 & 255); $__hbM[$t120 + 1] = chr(($t121 >> 8) & 255); $__hbM[$t120 + 2] = chr(($t121 >> 16) & 255); $__hbM[$t120 + 3] = chr(($t121 >> 24) & 255);
$t122 = $l2; $t123 = 1100303; if ($t122 + 4 > $__hbN) __oob($t122);
$__hbM[$t122] = chr($t123 & 255); $__hbM[$t122 + 1] = chr(($t123 >> 8) & 255); $__hbM[$t122 + 2] = chr(($t123 >> 16) & 255); $__hbM[$t122 + 3] = chr(($t123 >> 24) & 255);
$t124 = f1842($l2, ($l2 + 24) & 0xFFFFFFFF);
$l0 = $t124;
$t125 = $l2 + 16; if ($t125 + 8 > $__hbN) __oob($t125);
$t126 = $l2 + 40; $t127 = unpack('P', $__hbM, $t125)[1]; if ($t126 + 8 > $__hbN) __oob($t126);
__st64($__hbM, $t126, $t127);
$t128 = $l2 + 8; if ($t128 + 8 > $__hbN) __oob($t128);
$t129 = $l2 + 32; $t130 = unpack('P', $__hbM, $t128)[1]; if ($t129 + 8 > $__hbN) __oob($t129);
__st64($__hbM, $t129, $t130);
$t131 = $l2; if ($t131 + 8 > $__hbN) __oob($t131);
$t132 = $l2 + 24; $t133 = unpack('P', $__hbM, $t131)[1]; if ($t132 + 8 > $__hbN) __oob($t132);
__st64($__hbM, $t132, $t133);
f1780($l1, ($l2 + 24) & 0xFFFFFFFF, $l0);
break 11;
} while (false);
$t134 = $l2 + 20; $t135 = 1; if ($t134 + 4 > $__hbN) __oob($t134);
$__hbM[$t134] = chr($t135 & 255); $__hbM[$t134 + 1] = chr(($t135 >> 8) & 255); $__hbM[$t134 + 2] = chr(($t135 >> 16) & 255); $__hbM[$t134 + 3] = chr(($t135 >> 24) & 255);
$t136 = $l2 + 16; $t137 = 1100303; if ($t136 + 4 > $__hbN) __oob($t136);
$__hbM[$t136] = chr($t137 & 255); $__hbM[$t136 + 1] = chr(($t137 >> 8) & 255); $__hbM[$t136 + 2] = chr(($t137 >> 16) & 255); $__hbM[$t136 + 3] = chr(($t137 >> 24) & 255);
$t138 = $l2 + 12; $t139 = 3; if ($t138 + 4 > $__hbN) __oob($t138);
$__hbM[$t138] = chr($t139 & 255); $__hbM[$t138 + 1] = chr(($t139 >> 8) & 255); $__hbM[$t138 + 2] = chr(($t139 >> 16) & 255); $__hbM[$t138 + 3] = chr(($t139 >> 24) & 255);
$t140 = $l2 + 8; $t141 = 1104935; if ($t140 + 4 > $__hbN) __oob($t140);
$__hbM[$t140] = chr($t141 & 255); $__hbM[$t140 + 1] = chr(($t141 >> 8) & 255); $__hbM[$t140 + 2] = chr(($t141 >> 16) & 255); $__hbM[$t140 + 3] = chr(($t141 >> 24) & 255);
$t142 = $l2 + 4; $t143 = 1; if ($t142 + 4 > $__hbN) __oob($t142);
$__hbM[$t142] = chr($t143 & 255); $__hbM[$t142 + 1] = chr(($t143 >> 8) & 255); $__hbM[$t142 + 2] = chr(($t143 >> 16) & 255); $__hbM[$t142 + 3] = chr(($t143 >> 24) & 255);
$t144 = $l2; $t145 = 1100303; if ($t144 + 4 > $__hbN) __oob($t144);
$__hbM[$t144] = chr($t145 & 255); $__hbM[$t144 + 1] = chr(($t145 >> 8) & 255); $__hbM[$t144 + 2] = chr(($t145 >> 16) & 255); $__hbM[$t144 + 3] = chr(($t145 >> 24) & 255);
$t146 = f1842($l2, ($l2 + 24) & 0xFFFFFFFF);
$l0 = $t146;
$t147 = $l2 + 16; if ($t147 + 8 > $__hbN) __oob($t147);
$t148 = $l2 + 40; $t149 = unpack('P', $__hbM, $t147)[1]; if ($t148 + 8 > $__hbN) __oob($t148);
__st64($__hbM, $t148, $t149);
$t150 = $l2 + 8; if ($t150 + 8 > $__hbN) __oob($t150);
$t151 = $l2 + 32; $t152 = unpack('P', $__hbM, $t150)[1]; if ($t151 + 8 > $__hbN) __oob($t151);
__st64($__hbM, $t151, $t152);
$t153 = $l2; if ($t153 + 8 > $__hbN) __oob($t153);
$t154 = $l2 + 24; $t155 = unpack('P', $__hbM, $t153)[1]; if ($t154 + 8 > $__hbN) __oob($t154);
__st64($__hbM, $t154, $t155);
f1780($l1, ($l2 + 24) & 0xFFFFFFFF, $l0);
break 10;
} while (false);
$t156 = $l2 + 20; $t157 = 1; if ($t156 + 4 > $__hbN) __oob($t156);
$__hbM[$t156] = chr($t157 & 255); $__hbM[$t156 + 1] = chr(($t157 >> 8) & 255); $__hbM[$t156 + 2] = chr(($t157 >> 16) & 255); $__hbM[$t156 + 3] = chr(($t157 >> 24) & 255);
$t158 = $l2 + 16; $t159 = 1100303; if ($t158 + 4 > $__hbN) __oob($t158);
$__hbM[$t158] = chr($t159 & 255); $__hbM[$t158 + 1] = chr(($t159 >> 8) & 255); $__hbM[$t158 + 2] = chr(($t159 >> 16) & 255); $__hbM[$t158 + 3] = chr(($t159 >> 24) & 255);
$t160 = $l2 + 12; $t161 = 3; if ($t160 + 4 > $__hbN) __oob($t160);
$__hbM[$t160] = chr($t161 & 255); $__hbM[$t160 + 1] = chr(($t161 >> 8) & 255); $__hbM[$t160 + 2] = chr(($t161 >> 16) & 255); $__hbM[$t160 + 3] = chr(($t161 >> 24) & 255);
$t162 = $l2 + 8; $t163 = 1104938; if ($t162 + 4 > $__hbN) __oob($t162);
$__hbM[$t162] = chr($t163 & 255); $__hbM[$t162 + 1] = chr(($t163 >> 8) & 255); $__hbM[$t162 + 2] = chr(($t163 >> 16) & 255); $__hbM[$t162 + 3] = chr(($t163 >> 24) & 255);
$t164 = $l2 + 4; $t165 = 1; if ($t164 + 4 > $__hbN) __oob($t164);
$__hbM[$t164] = chr($t165 & 255); $__hbM[$t164 + 1] = chr(($t165 >> 8) & 255); $__hbM[$t164 + 2] = chr(($t165 >> 16) & 255); $__hbM[$t164 + 3] = chr(($t165 >> 24) & 255);
$t166 = $l2; $t167 = 1100303; if ($t166 + 4 > $__hbN) __oob($t166);
$__hbM[$t166] = chr($t167 & 255); $__hbM[$t166 + 1] = chr(($t167 >> 8) & 255); $__hbM[$t166 + 2] = chr(($t167 >> 16) & 255); $__hbM[$t166 + 3] = chr(($t167 >> 24) & 255);
$t168 = f1842($l2, ($l2 + 24) & 0xFFFFFFFF);
$l0 = $t168;
$t169 = $l2 + 16; if ($t169 + 8 > $__hbN) __oob($t169);
$t170 = $l2 + 40; $t171 = unpack('P', $__hbM, $t169)[1]; if ($t170 + 8 > $__hbN) __oob($t170);
__st64($__hbM, $t170, $t171);
$t172 = $l2 + 8; if ($t172 + 8 > $__hbN) __oob($t172);
$t173 = $l2 + 32; $t174 = unpack('P', $__hbM, $t172)[1]; if ($t173 + 8 > $__hbN) __oob($t173);
__st64($__hbM, $t173, $t174);
$t175 = $l2; if ($t175 + 8 > $__hbN) __oob($t175);
$t176 = $l2 + 24; $t177 = unpack('P', $__hbM, $t175)[1]; if ($t176 + 8 > $__hbN) __oob($t176);
__st64($__hbM, $t176, $t177);
f1780($l1, ($l2 + 24) & 0xFFFFFFFF, $l0);
break 9;
} while (false);
$t178 = $l2 + 20; $t179 = 1; if ($t178 + 4 > $__hbN) __oob($t178);
$__hbM[$t178] = chr($t179 & 255); $__hbM[$t178 + 1] = chr(($t179 >> 8) & 255); $__hbM[$t178 + 2] = chr(($t179 >> 16) & 255); $__hbM[$t178 + 3] = chr(($t179 >> 24) & 255);
$t180 = $l2 + 16; $t181 = 1100303; if ($t180 + 4 > $__hbN) __oob($t180);
$__hbM[$t180] = chr($t181 & 255); $__hbM[$t180 + 1] = chr(($t181 >> 8) & 255); $__hbM[$t180 + 2] = chr(($t181 >> 16) & 255); $__hbM[$t180 + 3] = chr(($t181 >> 24) & 255);
$t182 = $l2 + 12; $t183 = 3; if ($t182 + 4 > $__hbN) __oob($t182);
$__hbM[$t182] = chr($t183 & 255); $__hbM[$t182 + 1] = chr(($t183 >> 8) & 255); $__hbM[$t182 + 2] = chr(($t183 >> 16) & 255); $__hbM[$t182 + 3] = chr(($t183 >> 24) & 255);
$t184 = $l2 + 8; $t185 = 1104941; if ($t184 + 4 > $__hbN) __oob($t184);
$__hbM[$t184] = chr($t185 & 255); $__hbM[$t184 + 1] = chr(($t185 >> 8) & 255); $__hbM[$t184 + 2] = chr(($t185 >> 16) & 255); $__hbM[$t184 + 3] = chr(($t185 >> 24) & 255);
$t186 = $l2 + 4; $t187 = 1; if ($t186 + 4 > $__hbN) __oob($t186);
$__hbM[$t186] = chr($t187 & 255); $__hbM[$t186 + 1] = chr(($t187 >> 8) & 255); $__hbM[$t186 + 2] = chr(($t187 >> 16) & 255); $__hbM[$t186 + 3] = chr(($t187 >> 24) & 255);
$t188 = $l2; $t189 = 1100303; if ($t188 + 4 > $__hbN) __oob($t188);
$__hbM[$t188] = chr($t189 & 255); $__hbM[$t188 + 1] = chr(($t189 >> 8) & 255); $__hbM[$t188 + 2] = chr(($t189 >> 16) & 255); $__hbM[$t188 + 3] = chr(($t189 >> 24) & 255);
$t190 = f1842($l2, ($l2 + 24) & 0xFFFFFFFF);
$l0 = $t190;
$t191 = $l2 + 16; if ($t191 + 8 > $__hbN) __oob($t191);
$t192 = $l2 + 40; $t193 = unpack('P', $__hbM, $t191)[1]; if ($t192 + 8 > $__hbN) __oob($t192);
__st64($__hbM, $t192, $t193);
$t194 = $l2 + 8; if ($t194 + 8 > $__hbN) __oob($t194);
$t195 = $l2 + 32; $t196 = unpack('P', $__hbM, $t194)[1]; if ($t195 + 8 > $__hbN) __oob($t195);
__st64($__hbM, $t195, $t196);
$t197 = $l2; if ($t197 + 8 > $__hbN) __oob($t197);
$t198 = $l2 + 24; $t199 = unpack('P', $__hbM, $t197)[1]; if ($t198 + 8 > $__hbN) __oob($t198);
__st64($__hbM, $t198, $t199);
f1780($l1, ($l2 + 24) & 0xFFFFFFFF, $l0);
break 8;
} while (false);
$t200 = $l2 + 20; $t201 = 1; if ($t200 + 4 > $__hbN) __oob($t200);
$__hbM[$t200] = chr($t201 & 255); $__hbM[$t200 + 1] = chr(($t201 >> 8) & 255); $__hbM[$t200 + 2] = chr(($t201 >> 16) & 255); $__hbM[$t200 + 3] = chr(($t201 >> 24) & 255);
$t202 = $l2 + 16; $t203 = 1100303; if ($t202 + 4 > $__hbN) __oob($t202);
$__hbM[$t202] = chr($t203 & 255); $__hbM[$t202 + 1] = chr(($t203 >> 8) & 255); $__hbM[$t202 + 2] = chr(($t203 >> 16) & 255); $__hbM[$t202 + 3] = chr(($t203 >> 24) & 255);
$t204 = $l2 + 12; $t205 = 4; if ($t204 + 4 > $__hbN) __oob($t204);
$__hbM[$t204] = chr($t205 & 255); $__hbM[$t204 + 1] = chr(($t205 >> 8) & 255); $__hbM[$t204 + 2] = chr(($t205 >> 16) & 255); $__hbM[$t204 + 3] = chr(($t205 >> 24) & 255);
$t206 = $l2 + 8; $t207 = 1104944; if ($t206 + 4 > $__hbN) __oob($t206);
$__hbM[$t206] = chr($t207 & 255); $__hbM[$t206 + 1] = chr(($t207 >> 8) & 255); $__hbM[$t206 + 2] = chr(($t207 >> 16) & 255); $__hbM[$t206 + 3] = chr(($t207 >> 24) & 255);
$t208 = $l2 + 4; $t209 = 1; if ($t208 + 4 > $__hbN) __oob($t208);
$__hbM[$t208] = chr($t209 & 255); $__hbM[$t208 + 1] = chr(($t209 >> 8) & 255); $__hbM[$t208 + 2] = chr(($t209 >> 16) & 255); $__hbM[$t208 + 3] = chr(($t209 >> 24) & 255);
$t210 = $l2; $t211 = 1100303; if ($t210 + 4 > $__hbN) __oob($t210);
$__hbM[$t210] = chr($t211 & 255); $__hbM[$t210 + 1] = chr(($t211 >> 8) & 255); $__hbM[$t210 + 2] = chr(($t211 >> 16) & 255); $__hbM[$t210 + 3] = chr(($t211 >> 24) & 255);
$t212 = f1842($l2, ($l2 + 24) & 0xFFFFFFFF);
$l0 = $t212;
$t213 = $l2 + 16; if ($t213 + 8 > $__hbN) __oob($t213);
$t214 = $l2 + 40; $t215 = unpack('P', $__hbM, $t213)[1]; if ($t214 + 8 > $__hbN) __oob($t214);
__st64($__hbM, $t214, $t215);
$t216 = $l2 + 8; if ($t216 + 8 > $__hbN) __oob($t216);
$t217 = $l2 + 32; $t218 = unpack('P', $__hbM, $t216)[1]; if ($t217 + 8 > $__hbN) __oob($t217);
__st64($__hbM, $t217, $t218);
$t219 = $l2; if ($t219 + 8 > $__hbN) __oob($t219);
$t220 = $l2 + 24; $t221 = unpack('P', $__hbM, $t219)[1]; if ($t220 + 8 > $__hbN) __oob($t220);
__st64($__hbM, $t220, $t221);
f1780($l1, ($l2 + 24) & 0xFFFFFFFF, $l0);
break 7;
} while (false);
$t222 = $l2 + 20; $t223 = 1; if ($t222 + 4 > $__hbN) __oob($t222);
$__hbM[$t222] = chr($t223 & 255); $__hbM[$t222 + 1] = chr(($t223 >> 8) & 255); $__hbM[$t222 + 2] = chr(($t223 >> 16) & 255); $__hbM[$t222 + 3] = chr(($t223 >> 24) & 255);
$t224 = $l2 + 16; $t225 = 1100303; if ($t224 + 4 > $__hbN) __oob($t224);
$__hbM[$t224] = chr($t225 & 255); $__hbM[$t224 + 1] = chr(($t225 >> 8) & 255); $__hbM[$t224 + 2] = chr(($t225 >> 16) & 255); $__hbM[$t224 + 3] = chr(($t225 >> 24) & 255);
$t226 = $l2 + 12; $t227 = 2; if ($t226 + 4 > $__hbN) __oob($t226);
$__hbM[$t226] = chr($t227 & 255); $__hbM[$t226 + 1] = chr(($t227 >> 8) & 255); $__hbM[$t226 + 2] = chr(($t227 >> 16) & 255); $__hbM[$t226 + 3] = chr(($t227 >> 24) & 255);
$t228 = $l2 + 8; $t229 = 1104948; if ($t228 + 4 > $__hbN) __oob($t228);
$__hbM[$t228] = chr($t229 & 255); $__hbM[$t228 + 1] = chr(($t229 >> 8) & 255); $__hbM[$t228 + 2] = chr(($t229 >> 16) & 255); $__hbM[$t228 + 3] = chr(($t229 >> 24) & 255);
$t230 = $l2 + 4; $t231 = 1; if ($t230 + 4 > $__hbN) __oob($t230);
$__hbM[$t230] = chr($t231 & 255); $__hbM[$t230 + 1] = chr(($t231 >> 8) & 255); $__hbM[$t230 + 2] = chr(($t231 >> 16) & 255); $__hbM[$t230 + 3] = chr(($t231 >> 24) & 255);
$t232 = $l2; $t233 = 1100303; if ($t232 + 4 > $__hbN) __oob($t232);
$__hbM[$t232] = chr($t233 & 255); $__hbM[$t232 + 1] = chr(($t233 >> 8) & 255); $__hbM[$t232 + 2] = chr(($t233 >> 16) & 255); $__hbM[$t232 + 3] = chr(($t233 >> 24) & 255);
$t234 = f1842($l2, ($l2 + 24) & 0xFFFFFFFF);
$l0 = $t234;
$t235 = $l2 + 16; if ($t235 + 8 > $__hbN) __oob($t235);
$t236 = $l2 + 40; $t237 = unpack('P', $__hbM, $t235)[1]; if ($t236 + 8 > $__hbN) __oob($t236);
__st64($__hbM, $t236, $t237);
$t238 = $l2 + 8; if ($t238 + 8 > $__hbN) __oob($t238);
$t239 = $l2 + 32; $t240 = unpack('P', $__hbM, $t238)[1]; if ($t239 + 8 > $__hbN) __oob($t239);
__st64($__hbM, $t239, $t240);
$t241 = $l2; if ($t241 + 8 > $__hbN) __oob($t241);
$t242 = $l2 + 24; $t243 = unpack('P', $__hbM, $t241)[1]; if ($t242 + 8 > $__hbN) __oob($t242);
__st64($__hbM, $t242, $t243);
f1780($l1, ($l2 + 24) & 0xFFFFFFFF, $l0);
break 6;
} while (false);
$t244 = $l2 + 20; $t245 = 1; if ($t244 + 4 > $__hbN) __oob($t244);
$__hbM[$t244] = chr($t245 & 255); $__hbM[$t244 + 1] = chr(($t245 >> 8) & 255); $__hbM[$t244 + 2] = chr(($t245 >> 16) & 255); $__hbM[$t244 + 3] = chr(($t245 >> 24) & 255);
$t246 = $l2 + 16; $t247 = 1100303; if ($t246 + 4 > $__hbN) __oob($t246);
$__hbM[$t246] = chr($t247 & 255); $__hbM[$t246 + 1] = chr(($t247 >> 8) & 255); $__hbM[$t246 + 2] = chr(($t247 >> 16) & 255); $__hbM[$t246 + 3] = chr(($t247 >> 24) & 255);
$t248 = $l2 + 12; $t249 = 2; if ($t248 + 4 > $__hbN) __oob($t248);
$__hbM[$t248] = chr($t249 & 255); $__hbM[$t248 + 1] = chr(($t249 >> 8) & 255); $__hbM[$t248 + 2] = chr(($t249 >> 16) & 255); $__hbM[$t248 + 3] = chr(($t249 >> 24) & 255);
$t250 = $l2 + 8; $t251 = 1104950; if ($t250 + 4 > $__hbN) __oob($t250);
$__hbM[$t250] = chr($t251 & 255); $__hbM[$t250 + 1] = chr(($t251 >> 8) & 255); $__hbM[$t250 + 2] = chr(($t251 >> 16) & 255); $__hbM[$t250 + 3] = chr(($t251 >> 24) & 255);
$t252 = $l2 + 4; $t253 = 1; if ($t252 + 4 > $__hbN) __oob($t252);
$__hbM[$t252] = chr($t253 & 255); $__hbM[$t252 + 1] = chr(($t253 >> 8) & 255); $__hbM[$t252 + 2] = chr(($t253 >> 16) & 255); $__hbM[$t252 + 3] = chr(($t253 >> 24) & 255);
$t254 = $l2; $t255 = 1100303; if ($t254 + 4 > $__hbN) __oob($t254);
$__hbM[$t254] = chr($t255 & 255); $__hbM[$t254 + 1] = chr(($t255 >> 8) & 255); $__hbM[$t254 + 2] = chr(($t255 >> 16) & 255); $__hbM[$t254 + 3] = chr(($t255 >> 24) & 255);
$t256 = f1842($l2, ($l2 + 24) & 0xFFFFFFFF);
$l0 = $t256;
$t257 = $l2 + 16; if ($t257 + 8 > $__hbN) __oob($t257);
$t258 = $l2 + 40; $t259 = unpack('P', $__hbM, $t257)[1]; if ($t258 + 8 > $__hbN) __oob($t258);
__st64($__hbM, $t258, $t259);
$t260 = $l2 + 8; if ($t260 + 8 > $__hbN) __oob($t260);
$t261 = $l2 + 32; $t262 = unpack('P', $__hbM, $t260)[1]; if ($t261 + 8 > $__hbN) __oob($t261);
__st64($__hbM, $t261, $t262);
$t263 = $l2; if ($t263 + 8 > $__hbN) __oob($t263);
$t264 = $l2 + 24; $t265 = unpack('P', $__hbM, $t263)[1]; if ($t264 + 8 > $__hbN) __oob($t264);
__st64($__hbM, $t264, $t265);
f1780($l1, ($l2 + 24) & 0xFFFFFFFF, $l0);
break 5;
} while (false);
$t266 = $l2 + 20; $t267 = 1; if ($t266 + 4 > $__hbN) __oob($t266);
$__hbM[$t266] = chr($t267 & 255); $__hbM[$t266 + 1] = chr(($t267 >> 8) & 255); $__hbM[$t266 + 2] = chr(($t267 >> 16) & 255); $__hbM[$t266 + 3] = chr(($t267 >> 24) & 255);
$t268 = $l2 + 16; $t269 = 1100303; if ($t268 + 4 > $__hbN) __oob($t268);
$__hbM[$t268] = chr($t269 & 255); $__hbM[$t268 + 1] = chr(($t269 >> 8) & 255); $__hbM[$t268 + 2] = chr(($t269 >> 16) & 255); $__hbM[$t268 + 3] = chr(($t269 >> 24) & 255);
$t270 = $l2 + 12; $t271 = 2; if ($t270 + 4 > $__hbN) __oob($t270);
$__hbM[$t270] = chr($t271 & 255); $__hbM[$t270 + 1] = chr(($t271 >> 8) & 255); $__hbM[$t270 + 2] = chr(($t271 >> 16) & 255); $__hbM[$t270 + 3] = chr(($t271 >> 24) & 255);
$t272 = $l2 + 8; $t273 = 1104952; if ($t272 + 4 > $__hbN) __oob($t272);
$__hbM[$t272] = chr($t273 & 255); $__hbM[$t272 + 1] = chr(($t273 >> 8) & 255); $__hbM[$t272 + 2] = chr(($t273 >> 16) & 255); $__hbM[$t272 + 3] = chr(($t273 >> 24) & 255);
$t274 = $l2 + 4; $t275 = 1; if ($t274 + 4 > $__hbN) __oob($t274);
$__hbM[$t274] = chr($t275 & 255); $__hbM[$t274 + 1] = chr(($t275 >> 8) & 255); $__hbM[$t274 + 2] = chr(($t275 >> 16) & 255); $__hbM[$t274 + 3] = chr(($t275 >> 24) & 255);
$t276 = $l2; $t277 = 1100303; if ($t276 + 4 > $__hbN) __oob($t276);
$__hbM[$t276] = chr($t277 & 255); $__hbM[$t276 + 1] = chr(($t277 >> 8) & 255); $__hbM[$t276 + 2] = chr(($t277 >> 16) & 255); $__hbM[$t276 + 3] = chr(($t277 >> 24) & 255);
$t278 = f1842($l2, ($l2 + 24) & 0xFFFFFFFF);
$l0 = $t278;
$t279 = $l2 + 16; if ($t279 + 8 > $__hbN) __oob($t279);
$t280 = $l2 + 40; $t281 = unpack('P', $__hbM, $t279)[1]; if ($t280 + 8 > $__hbN) __oob($t280);
__st64($__hbM, $t280, $t281);
$t282 = $l2 + 8; if ($t282 + 8 > $__hbN) __oob($t282);
$t283 = $l2 + 32; $t284 = unpack('P', $__hbM, $t282)[1]; if ($t283 + 8 > $__hbN) __oob($t283);
__st64($__hbM, $t283, $t284);
$t285 = $l2; if ($t285 + 8 > $__hbN) __oob($t285);
$t286 = $l2 + 24; $t287 = unpack('P', $__hbM, $t285)[1]; if ($t286 + 8 > $__hbN) __oob($t286);
__st64($__hbM, $t286, $t287);
f1780($l1, ($l2 + 24) & 0xFFFFFFFF, $l0);
break 4;
} while (false);
$t288 = $l2 + 20; $t289 = 1; if ($t288 + 4 > $__hbN) __oob($t288);
$__hbM[$t288] = chr($t289 & 255); $__hbM[$t288 + 1] = chr(($t289 >> 8) & 255); $__hbM[$t288 + 2] = chr(($t289 >> 16) & 255); $__hbM[$t288 + 3] = chr(($t289 >> 24) & 255);
$t290 = $l2 + 16; $t291 = 1100303; if ($t290 + 4 > $__hbN) __oob($t290);
$__hbM[$t290] = chr($t291 & 255); $__hbM[$t290 + 1] = chr(($t291 >> 8) & 255); $__hbM[$t290 + 2] = chr(($t291 >> 16) & 255); $__hbM[$t290 + 3] = chr(($t291 >> 24) & 255);
$t292 = $l2 + 12; $t293 = 3; if ($t292 + 4 > $__hbN) __oob($t292);
$__hbM[$t292] = chr($t293 & 255); $__hbM[$t292 + 1] = chr(($t293 >> 8) & 255); $__hbM[$t292 + 2] = chr(($t293 >> 16) & 255); $__hbM[$t292 + 3] = chr(($t293 >> 24) & 255);
$t294 = $l2 + 8; $t295 = 1104954; if ($t294 + 4 > $__hbN) __oob($t294);
$__hbM[$t294] = chr($t295 & 255); $__hbM[$t294 + 1] = chr(($t295 >> 8) & 255); $__hbM[$t294 + 2] = chr(($t295 >> 16) & 255); $__hbM[$t294 + 3] = chr(($t295 >> 24) & 255);
$t296 = $l2 + 4; $t297 = 1; if ($t296 + 4 > $__hbN) __oob($t296);
$__hbM[$t296] = chr($t297 & 255); $__hbM[$t296 + 1] = chr(($t297 >> 8) & 255); $__hbM[$t296 + 2] = chr(($t297 >> 16) & 255); $__hbM[$t296 + 3] = chr(($t297 >> 24) & 255);
$t298 = $l2; $t299 = 1100303; if ($t298 + 4 > $__hbN) __oob($t298);
$__hbM[$t298] = chr($t299 & 255); $__hbM[$t298 + 1] = chr(($t299 >> 8) & 255); $__hbM[$t298 + 2] = chr(($t299 >> 16) & 255); $__hbM[$t298 + 3] = chr(($t299 >> 24) & 255);
$t300 = f1842($l2, ($l2 + 24) & 0xFFFFFFFF);
$l0 = $t300;
$t301 = $l2 + 16; if ($t301 + 8 > $__hbN) __oob($t301);
$t302 = $l2 + 40; $t303 = unpack('P', $__hbM, $t301)[1]; if ($t302 + 8 > $__hbN) __oob($t302);
__st64($__hbM, $t302, $t303);
$t304 = $l2 + 8; if ($t304 + 8 > $__hbN) __oob($t304);
$t305 = $l2 + 32; $t306 = unpack('P', $__hbM, $t304)[1]; if ($t305 + 8 > $__hbN) __oob($t305);
__st64($__hbM, $t305, $t306);
$t307 = $l2; if ($t307 + 8 > $__hbN) __oob($t307);
$t308 = $l2 + 24; $t309 = unpack('P', $__hbM, $t307)[1]; if ($t308 + 8 > $__hbN) __oob($t308);
__st64($__hbM, $t308, $t309);
f1780($l1, ($l2 + 24) & 0xFFFFFFFF, $l0);
break 3;
} while (false);
$t310 = $l2 + 20; $t311 = 1; if ($t310 + 4 > $__hbN) __oob($t310);
$__hbM[$t310] = chr($t311 & 255); $__hbM[$t310 + 1] = chr(($t311 >> 8) & 255); $__hbM[$t310 + 2] = chr(($t311 >> 16) & 255); $__hbM[$t310 + 3] = chr(($t311 >> 24) & 255);
$t312 = $l2 + 16; $t313 = 1100303; if ($t312 + 4 > $__hbN) __oob($t312);
$__hbM[$t312] = chr($t313 & 255); $__hbM[$t312 + 1] = chr(($t313 >> 8) & 255); $__hbM[$t312 + 2] = chr(($t313 >> 16) & 255); $__hbM[$t312 + 3] = chr(($t313 >> 24) & 255);
$t314 = $l2 + 12; $t315 = 3; if ($t314 + 4 > $__hbN) __oob($t314);
$__hbM[$t314] = chr($t315 & 255); $__hbM[$t314 + 1] = chr(($t315 >> 8) & 255); $__hbM[$t314 + 2] = chr(($t315 >> 16) & 255); $__hbM[$t314 + 3] = chr(($t315 >> 24) & 255);
$t316 = $l2 + 8; $t317 = 1104957; if ($t316 + 4 > $__hbN) __oob($t316);
$__hbM[$t316] = chr($t317 & 255); $__hbM[$t316 + 1] = chr(($t317 >> 8) & 255); $__hbM[$t316 + 2] = chr(($t317 >> 16) & 255); $__hbM[$t316 + 3] = chr(($t317 >> 24) & 255);
$t318 = $l2 + 4; $t319 = 1; if ($t318 + 4 > $__hbN) __oob($t318);
$__hbM[$t318] = chr($t319 & 255); $__hbM[$t318 + 1] = chr(($t319 >> 8) & 255); $__hbM[$t318 + 2] = chr(($t319 >> 16) & 255); $__hbM[$t318 + 3] = chr(($t319 >> 24) & 255);
$t320 = $l2; $t321 = 1100303; if ($t320 + 4 > $__hbN) __oob($t320);
$__hbM[$t320] = chr($t321 & 255); $__hbM[$t320 + 1] = chr(($t321 >> 8) & 255); $__hbM[$t320 + 2] = chr(($t321 >> 16) & 255); $__hbM[$t320 + 3] = chr(($t321 >> 24) & 255);
$t322 = f1842($l2, ($l2 + 24) & 0xFFFFFFFF);
$l0 = $t322;
$t323 = $l2 + 16; if ($t323 + 8 > $__hbN) __oob($t323);
$t324 = $l2 + 40; $t325 = unpack('P', $__hbM, $t323)[1]; if ($t324 + 8 > $__hbN) __oob($t324);
__st64($__hbM, $t324, $t325);
$t326 = $l2 + 8; if ($t326 + 8 > $__hbN) __oob($t326);
$t327 = $l2 + 32; $t328 = unpack('P', $__hbM, $t326)[1]; if ($t327 + 8 > $__hbN) __oob($t327);
__st64($__hbM, $t327, $t328);
$t329 = $l2; if ($t329 + 8 > $__hbN) __oob($t329);
$t330 = $l2 + 24; $t331 = unpack('P', $__hbM, $t329)[1]; if ($t330 + 8 > $__hbN) __oob($t330);
__st64($__hbM, $t330, $t331);
f1780($l1, ($l2 + 24) & 0xFFFFFFFF, $l0);
break 2;
} while (false);
$t332 = $l2 + 20; $t333 = 1; if ($t332 + 4 > $__hbN) __oob($t332);
$__hbM[$t332] = chr($t333 & 255); $__hbM[$t332 + 1] = chr(($t333 >> 8) & 255); $__hbM[$t332 + 2] = chr(($t333 >> 16) & 255); $__hbM[$t332 + 3] = chr(($t333 >> 24) & 255);
$t334 = $l2 + 16; $t335 = 1100303; if ($t334 + 4 > $__hbN) __oob($t334);
$__hbM[$t334] = chr($t335 & 255); $__hbM[$t334 + 1] = chr(($t335 >> 8) & 255); $__hbM[$t334 + 2] = chr(($t335 >> 16) & 255); $__hbM[$t334 + 3] = chr(($t335 >> 24) & 255);
$t336 = $l2 + 12; $t337 = 3; if ($t336 + 4 > $__hbN) __oob($t336);
$__hbM[$t336] = chr($t337 & 255); $__hbM[$t336 + 1] = chr(($t337 >> 8) & 255); $__hbM[$t336 + 2] = chr(($t337 >> 16) & 255); $__hbM[$t336 + 3] = chr(($t337 >> 24) & 255);
$t338 = $l2 + 8; $t339 = 1104960; if ($t338 + 4 > $__hbN) __oob($t338);
$__hbM[$t338] = chr($t339 & 255); $__hbM[$t338 + 1] = chr(($t339 >> 8) & 255); $__hbM[$t338 + 2] = chr(($t339 >> 16) & 255); $__hbM[$t338 + 3] = chr(($t339 >> 24) & 255);
$t340 = $l2 + 4; $t341 = 1; if ($t340 + 4 > $__hbN) __oob($t340);
$__hbM[$t340] = chr($t341 & 255); $__hbM[$t340 + 1] = chr(($t341 >> 8) & 255); $__hbM[$t340 + 2] = chr(($t341 >> 16) & 255); $__hbM[$t340 + 3] = chr(($t341 >> 24) & 255);
$t342 = $l2; $t343 = 1100303; if ($t342 + 4 > $__hbN) __oob($t342);
$__hbM[$t342] = chr($t343 & 255); $__hbM[$t342 + 1] = chr(($t343 >> 8) & 255); $__hbM[$t342 + 2] = chr(($t343 >> 16) & 255); $__hbM[$t342 + 3] = chr(($t343 >> 24) & 255);
$t344 = f1842($l2, ($l2 + 24) & 0xFFFFFFFF);
$l0 = $t344;
$t345 = $l2 + 16; if ($t345 + 8 > $__hbN) __oob($t345);
$t346 = $l2 + 40; $t347 = unpack('P', $__hbM, $t345)[1]; if ($t346 + 8 > $__hbN) __oob($t346);
__st64($__hbM, $t346, $t347);
$t348 = $l2 + 8; if ($t348 + 8 > $__hbN) __oob($t348);
$t349 = $l2 + 32; $t350 = unpack('P', $__hbM, $t348)[1]; if ($t349 + 8 > $__hbN) __oob($t349);
__st64($__hbM, $t349, $t350);
$t351 = $l2; if ($t351 + 8 > $__hbN) __oob($t351);
$t352 = $l2 + 24; $t353 = unpack('P', $__hbM, $t351)[1]; if ($t352 + 8 > $__hbN) __oob($t352);
__st64($__hbM, $t352, $t353);
f1780($l1, ($l2 + 24) & 0xFFFFFFFF, $l0);
} while (false);
$__hbG0 = ($l2 + 48) & 0xFFFFFFFF;
}

function f2361($l0, $l1) {
global $__hbM, $__hbN;
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l0 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ((unpack('V', $__hbM, $t1)[1]) === 0);
if ($t2) { break 1; }
f2362(($l0 + 8) & 0xFFFFFFFF, $l1);
return;
} while (false);
f2047($l0, $l1);
}

function f2362($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l0; if ($t0 + 8 > $__hbN) __oob($t0);
$t1 = $l2 + 8; $t2 = unpack('P', $__hbM, $t0)[1]; if ($t1 + 8 > $__hbN) __oob($t1);
__st64($__hbM, $t1, $t2);
f1900(($l2 + 8) & 0xFFFFFFFF, $l1);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f2363($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l0 = unpack('V', $__hbM, $t0)[1];
$t1 = $l2 + 8; $t2 = ($l0 + 20) & 0xFFFFFFFF; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0 + 24; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l2 + 12; $t5 = unpack('V', $__hbM, $t3)[1]; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
f2355(($l2 + 8) & 0xFFFFFFFF, $l1);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

