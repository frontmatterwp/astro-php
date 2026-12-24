<?php
namespace AstroPHP\Internal\Generated;
function f2357($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l2 + 20; $t1 = 1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2 + 16; $t3 = 1096847; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l2 + 12; $t5 = 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l2 + 8; $t7 = 1096762; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l2 + 4; $t9 = 1; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l2; $t11 = 1096847; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = f1842($l2, ($l2 + 24) & 0xFFFFFFFF);
$l3 = $t12;
$t13 = $l2 + 16; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$t14 = $l2 + 40; $t15 = unpack('P', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$t16 = $l2 + 8; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$t17 = $l2 + 32; $t18 = unpack('P', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
__st64($__astroPHP_M, $t17, $t18);
$t19 = $l2; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$t20 = $l2 + 24; $t21 = unpack('P', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__st64($__astroPHP_M, $t20, $t21);
f1780($l1, ($l2 + 24) & 0xFFFFFFFF, $l3);
$__astroPHP_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2358($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l5 = unpack('V', $__astroPHP_M, $t0)[1];
do {
do {
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ((ord($__astroPHP_M[$t1])) === 0);
if ($t2) { break 1; }
f1779($l5, 44);
break 2;
} while (false);
$t3 = $l0 + 4; $t4 = 1; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255);
} while (false);
$t5 = $l4 + 20; $t6 = 2; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 16; $t8 = 1101980; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l4 + 12; $t10 = $l2; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l4 + 8; $t12 = $l1; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l4 + 4; $t14 = 1; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4; $t16 = 1096847; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = f1842($l4, ($l4 + 24) & 0xFFFFFFFF);
$l0 = $t17;
$t18 = $l4 + 16; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$t19 = $l4 + 40; $t20 = unpack('P', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
$t21 = $l4 + 8; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$t22 = $l4 + 32; $t23 = unpack('P', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
$t24 = $l4; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$t25 = $l4 + 24; $t26 = unpack('P', $__astroPHP_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
f1780($l5, ($l4 + 24) & 0xFFFFFFFF, $l0);
f2365($l3, $l5);
$__astroPHP_G0 = ($l4 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2359($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l0 = unpack('V', $__astroPHP_M, $t0)[1];
f1776(($l2 + 8) & 0xFFFFFFFF, $l1);
$t1 = $l2 + 24; $t2 = 0; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255);
$t3 = $l2 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l2 + 20; $t5 = unpack('V', $__astroPHP_M, $t3)[1]; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
f1793(($l2 + 20) & 0xFFFFFFFF, 1096738, 4, 1101456);
$t6 = $l2 + 28; $t7 = $l0; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
f2358(($l2 + 20) & 0xFFFFFFFF, 1097369, 5, ($l2 + 28) & 0xFFFFFFFF);
f1790(($l2 + 20) & 0xFFFFFFFF, 1101464, 4, ($l0 + 28) & 0xFFFFFFFF);
$t8 = $l0; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l0 + 28; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$t10 = $l0 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
f1786(($l2 + 20) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t8)[1]) + 4294967295) & 0xFFFFFFFF, (((ord($__astroPHP_M[$t9])) ? 1 : 2) + (unpack('V', $__astroPHP_M, $t10)[1])) & 0xFFFFFFFF);
$t11 = $l2 + 20; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
f1779(unpack('V', $__astroPHP_M, $t11)[1], 125);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2360($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l2 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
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
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ord($__astroPHP_M[$t0]);
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } elseif ($t1 === 4) { break 5; } elseif ($t1 === 5) { break 6; } elseif ($t1 === 6) { break 7; } elseif ($t1 === 7) { break 8; } elseif ($t1 === 8) { break 9; } elseif ($t1 === 9) { break 10; } elseif ($t1 === 10) { break 11; } elseif ($t1 === 11) { break 12; } elseif ($t1 === 12) { break 13; } elseif ($t1 === 13) { break 14; } elseif ($t1 === 14) { break 15; } elseif ($t1 === 15) { break 16; } else { break 1; }
} while (false);
$t2 = $l2 + 20; $t3 = 1; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l2 + 16; $t5 = 1096847; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l2 + 12; $t7 = 1; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l2 + 8; $t9 = 1101468; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l2 + 4; $t11 = 1; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l2; $t13 = 1096847; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = f1842($l2, ($l2 + 24) & 0xFFFFFFFF);
$l0 = $t14;
$t15 = $l2 + 16; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$t16 = $l2 + 40; $t17 = unpack('P', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$t18 = $l2 + 8; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$t19 = $l2 + 32; $t20 = unpack('P', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
$t21 = $l2; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$t22 = $l2 + 24; $t23 = unpack('P', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
f1780($l1, ($l2 + 24) & 0xFFFFFFFF, $l0);
break 16;
} while (false);
$t24 = $l2 + 20; $t25 = 1; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l2 + 16; $t27 = 1096847; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l2 + 12; $t29 = 2; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l2 + 8; $t31 = 1101469; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l2 + 4; $t33 = 1; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l2; $t35 = 1096847; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = f1842($l2, ($l2 + 24) & 0xFFFFFFFF);
$l0 = $t36;
$t37 = $l2 + 16; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
$t38 = $l2 + 40; $t39 = unpack('P', $__astroPHP_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
__st64($__astroPHP_M, $t38, $t39);
$t40 = $l2 + 8; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
$t41 = $l2 + 32; $t42 = unpack('P', $__astroPHP_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
__st64($__astroPHP_M, $t41, $t42);
$t43 = $l2; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
$t44 = $l2 + 24; $t45 = unpack('P', $__astroPHP_M, $t43)[1]; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
__st64($__astroPHP_M, $t44, $t45);
f1780($l1, ($l2 + 24) & 0xFFFFFFFF, $l0);
break 15;
} while (false);
$t46 = $l2 + 20; $t47 = 1; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l2 + 16; $t49 = 1096847; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l2 + 12; $t51 = 2; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l2 + 8; $t53 = 1101471; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l2 + 4; $t55 = 1; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l2; $t57 = 1096847; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = f1842($l2, ($l2 + 24) & 0xFFFFFFFF);
$l0 = $t58;
$t59 = $l2 + 16; if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
$t60 = $l2 + 40; $t61 = unpack('P', $__astroPHP_M, $t59)[1]; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
__st64($__astroPHP_M, $t60, $t61);
$t62 = $l2 + 8; if ($t62 < 0 || $t62 + 8 > $__astroPHP_N) __oob($t62);
$t63 = $l2 + 32; $t64 = unpack('P', $__astroPHP_M, $t62)[1]; if ($t63 < 0 || $t63 + 8 > $__astroPHP_N) __oob($t63);
__st64($__astroPHP_M, $t63, $t64);
$t65 = $l2; if ($t65 < 0 || $t65 + 8 > $__astroPHP_N) __oob($t65);
$t66 = $l2 + 24; $t67 = unpack('P', $__astroPHP_M, $t65)[1]; if ($t66 < 0 || $t66 + 8 > $__astroPHP_N) __oob($t66);
__st64($__astroPHP_M, $t66, $t67);
f1780($l1, ($l2 + 24) & 0xFFFFFFFF, $l0);
break 14;
} while (false);
$t68 = $l2 + 20; $t69 = 1; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l2 + 16; $t71 = 1096847; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255); $__astroPHP_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroPHP_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroPHP_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l2 + 12; $t73 = 2; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l2 + 8; $t75 = 1101473; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255); $__astroPHP_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroPHP_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroPHP_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l2 + 4; $t77 = 1; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255); $__astroPHP_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroPHP_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroPHP_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l2; $t79 = 1096847; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255); $__astroPHP_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroPHP_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroPHP_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = f1842($l2, ($l2 + 24) & 0xFFFFFFFF);
$l0 = $t80;
$t81 = $l2 + 16; if ($t81 < 0 || $t81 + 8 > $__astroPHP_N) __oob($t81);
$t82 = $l2 + 40; $t83 = unpack('P', $__astroPHP_M, $t81)[1]; if ($t82 < 0 || $t82 + 8 > $__astroPHP_N) __oob($t82);
__st64($__astroPHP_M, $t82, $t83);
$t84 = $l2 + 8; if ($t84 < 0 || $t84 + 8 > $__astroPHP_N) __oob($t84);
$t85 = $l2 + 32; $t86 = unpack('P', $__astroPHP_M, $t84)[1]; if ($t85 < 0 || $t85 + 8 > $__astroPHP_N) __oob($t85);
__st64($__astroPHP_M, $t85, $t86);
$t87 = $l2; if ($t87 < 0 || $t87 + 8 > $__astroPHP_N) __oob($t87);
$t88 = $l2 + 24; $t89 = unpack('P', $__astroPHP_M, $t87)[1]; if ($t88 < 0 || $t88 + 8 > $__astroPHP_N) __oob($t88);
__st64($__astroPHP_M, $t88, $t89);
f1780($l1, ($l2 + 24) & 0xFFFFFFFF, $l0);
break 13;
} while (false);
$t90 = $l2 + 20; $t91 = 1; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$__astroPHP_M[$t90] = chr($t91 & 255); $__astroPHP_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroPHP_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroPHP_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l2 + 16; $t93 = 1096847; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$__astroPHP_M[$t92] = chr($t93 & 255); $__astroPHP_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroPHP_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroPHP_M[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l2 + 12; $t95 = 2; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255); $__astroPHP_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroPHP_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroPHP_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l2 + 8; $t97 = 1101475; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$__astroPHP_M[$t96] = chr($t97 & 255); $__astroPHP_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroPHP_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroPHP_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$t98 = $l2 + 4; $t99 = 1; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$__astroPHP_M[$t98] = chr($t99 & 255); $__astroPHP_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroPHP_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroPHP_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$t100 = $l2; $t101 = 1096847; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$__astroPHP_M[$t100] = chr($t101 & 255); $__astroPHP_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroPHP_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroPHP_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = f1842($l2, ($l2 + 24) & 0xFFFFFFFF);
$l0 = $t102;
$t103 = $l2 + 16; if ($t103 < 0 || $t103 + 8 > $__astroPHP_N) __oob($t103);
$t104 = $l2 + 40; $t105 = unpack('P', $__astroPHP_M, $t103)[1]; if ($t104 < 0 || $t104 + 8 > $__astroPHP_N) __oob($t104);
__st64($__astroPHP_M, $t104, $t105);
$t106 = $l2 + 8; if ($t106 < 0 || $t106 + 8 > $__astroPHP_N) __oob($t106);
$t107 = $l2 + 32; $t108 = unpack('P', $__astroPHP_M, $t106)[1]; if ($t107 < 0 || $t107 + 8 > $__astroPHP_N) __oob($t107);
__st64($__astroPHP_M, $t107, $t108);
$t109 = $l2; if ($t109 < 0 || $t109 + 8 > $__astroPHP_N) __oob($t109);
$t110 = $l2 + 24; $t111 = unpack('P', $__astroPHP_M, $t109)[1]; if ($t110 < 0 || $t110 + 8 > $__astroPHP_N) __oob($t110);
__st64($__astroPHP_M, $t110, $t111);
f1780($l1, ($l2 + 24) & 0xFFFFFFFF, $l0);
break 12;
} while (false);
$t112 = $l2 + 20; $t113 = 1; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255); $__astroPHP_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroPHP_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroPHP_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = $l2 + 16; $t115 = 1096847; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$__astroPHP_M[$t114] = chr($t115 & 255); $__astroPHP_M[$t114 + 1] = chr(($t115 >> 8) & 255); $__astroPHP_M[$t114 + 2] = chr(($t115 >> 16) & 255); $__astroPHP_M[$t114 + 3] = chr(($t115 >> 24) & 255);
$t116 = $l2 + 12; $t117 = 2; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$__astroPHP_M[$t116] = chr($t117 & 255); $__astroPHP_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroPHP_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroPHP_M[$t116 + 3] = chr(($t117 >> 24) & 255);
$t118 = $l2 + 8; $t119 = 1101477; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$__astroPHP_M[$t118] = chr($t119 & 255); $__astroPHP_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroPHP_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroPHP_M[$t118 + 3] = chr(($t119 >> 24) & 255);
$t120 = $l2 + 4; $t121 = 1; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$__astroPHP_M[$t120] = chr($t121 & 255); $__astroPHP_M[$t120 + 1] = chr(($t121 >> 8) & 255); $__astroPHP_M[$t120 + 2] = chr(($t121 >> 16) & 255); $__astroPHP_M[$t120 + 3] = chr(($t121 >> 24) & 255);
$t122 = $l2; $t123 = 1096847; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$__astroPHP_M[$t122] = chr($t123 & 255); $__astroPHP_M[$t122 + 1] = chr(($t123 >> 8) & 255); $__astroPHP_M[$t122 + 2] = chr(($t123 >> 16) & 255); $__astroPHP_M[$t122 + 3] = chr(($t123 >> 24) & 255);
$t124 = f1842($l2, ($l2 + 24) & 0xFFFFFFFF);
$l0 = $t124;
$t125 = $l2 + 16; if ($t125 < 0 || $t125 + 8 > $__astroPHP_N) __oob($t125);
$t126 = $l2 + 40; $t127 = unpack('P', $__astroPHP_M, $t125)[1]; if ($t126 < 0 || $t126 + 8 > $__astroPHP_N) __oob($t126);
__st64($__astroPHP_M, $t126, $t127);
$t128 = $l2 + 8; if ($t128 < 0 || $t128 + 8 > $__astroPHP_N) __oob($t128);
$t129 = $l2 + 32; $t130 = unpack('P', $__astroPHP_M, $t128)[1]; if ($t129 < 0 || $t129 + 8 > $__astroPHP_N) __oob($t129);
__st64($__astroPHP_M, $t129, $t130);
$t131 = $l2; if ($t131 < 0 || $t131 + 8 > $__astroPHP_N) __oob($t131);
$t132 = $l2 + 24; $t133 = unpack('P', $__astroPHP_M, $t131)[1]; if ($t132 < 0 || $t132 + 8 > $__astroPHP_N) __oob($t132);
__st64($__astroPHP_M, $t132, $t133);
f1780($l1, ($l2 + 24) & 0xFFFFFFFF, $l0);
break 11;
} while (false);
$t134 = $l2 + 20; $t135 = 1; if ($t134 < 0 || $t134 + 4 > $__astroPHP_N) __oob($t134);
$__astroPHP_M[$t134] = chr($t135 & 255); $__astroPHP_M[$t134 + 1] = chr(($t135 >> 8) & 255); $__astroPHP_M[$t134 + 2] = chr(($t135 >> 16) & 255); $__astroPHP_M[$t134 + 3] = chr(($t135 >> 24) & 255);
$t136 = $l2 + 16; $t137 = 1096847; if ($t136 < 0 || $t136 + 4 > $__astroPHP_N) __oob($t136);
$__astroPHP_M[$t136] = chr($t137 & 255); $__astroPHP_M[$t136 + 1] = chr(($t137 >> 8) & 255); $__astroPHP_M[$t136 + 2] = chr(($t137 >> 16) & 255); $__astroPHP_M[$t136 + 3] = chr(($t137 >> 24) & 255);
$t138 = $l2 + 12; $t139 = 3; if ($t138 < 0 || $t138 + 4 > $__astroPHP_N) __oob($t138);
$__astroPHP_M[$t138] = chr($t139 & 255); $__astroPHP_M[$t138 + 1] = chr(($t139 >> 8) & 255); $__astroPHP_M[$t138 + 2] = chr(($t139 >> 16) & 255); $__astroPHP_M[$t138 + 3] = chr(($t139 >> 24) & 255);
$t140 = $l2 + 8; $t141 = 1101479; if ($t140 < 0 || $t140 + 4 > $__astroPHP_N) __oob($t140);
$__astroPHP_M[$t140] = chr($t141 & 255); $__astroPHP_M[$t140 + 1] = chr(($t141 >> 8) & 255); $__astroPHP_M[$t140 + 2] = chr(($t141 >> 16) & 255); $__astroPHP_M[$t140 + 3] = chr(($t141 >> 24) & 255);
$t142 = $l2 + 4; $t143 = 1; if ($t142 < 0 || $t142 + 4 > $__astroPHP_N) __oob($t142);
$__astroPHP_M[$t142] = chr($t143 & 255); $__astroPHP_M[$t142 + 1] = chr(($t143 >> 8) & 255); $__astroPHP_M[$t142 + 2] = chr(($t143 >> 16) & 255); $__astroPHP_M[$t142 + 3] = chr(($t143 >> 24) & 255);
$t144 = $l2; $t145 = 1096847; if ($t144 < 0 || $t144 + 4 > $__astroPHP_N) __oob($t144);
$__astroPHP_M[$t144] = chr($t145 & 255); $__astroPHP_M[$t144 + 1] = chr(($t145 >> 8) & 255); $__astroPHP_M[$t144 + 2] = chr(($t145 >> 16) & 255); $__astroPHP_M[$t144 + 3] = chr(($t145 >> 24) & 255);
$t146 = f1842($l2, ($l2 + 24) & 0xFFFFFFFF);
$l0 = $t146;
$t147 = $l2 + 16; if ($t147 < 0 || $t147 + 8 > $__astroPHP_N) __oob($t147);
$t148 = $l2 + 40; $t149 = unpack('P', $__astroPHP_M, $t147)[1]; if ($t148 < 0 || $t148 + 8 > $__astroPHP_N) __oob($t148);
__st64($__astroPHP_M, $t148, $t149);
$t150 = $l2 + 8; if ($t150 < 0 || $t150 + 8 > $__astroPHP_N) __oob($t150);
$t151 = $l2 + 32; $t152 = unpack('P', $__astroPHP_M, $t150)[1]; if ($t151 < 0 || $t151 + 8 > $__astroPHP_N) __oob($t151);
__st64($__astroPHP_M, $t151, $t152);
$t153 = $l2; if ($t153 < 0 || $t153 + 8 > $__astroPHP_N) __oob($t153);
$t154 = $l2 + 24; $t155 = unpack('P', $__astroPHP_M, $t153)[1]; if ($t154 < 0 || $t154 + 8 > $__astroPHP_N) __oob($t154);
__st64($__astroPHP_M, $t154, $t155);
f1780($l1, ($l2 + 24) & 0xFFFFFFFF, $l0);
break 10;
} while (false);
$t156 = $l2 + 20; $t157 = 1; if ($t156 < 0 || $t156 + 4 > $__astroPHP_N) __oob($t156);
$__astroPHP_M[$t156] = chr($t157 & 255); $__astroPHP_M[$t156 + 1] = chr(($t157 >> 8) & 255); $__astroPHP_M[$t156 + 2] = chr(($t157 >> 16) & 255); $__astroPHP_M[$t156 + 3] = chr(($t157 >> 24) & 255);
$t158 = $l2 + 16; $t159 = 1096847; if ($t158 < 0 || $t158 + 4 > $__astroPHP_N) __oob($t158);
$__astroPHP_M[$t158] = chr($t159 & 255); $__astroPHP_M[$t158 + 1] = chr(($t159 >> 8) & 255); $__astroPHP_M[$t158 + 2] = chr(($t159 >> 16) & 255); $__astroPHP_M[$t158 + 3] = chr(($t159 >> 24) & 255);
$t160 = $l2 + 12; $t161 = 3; if ($t160 < 0 || $t160 + 4 > $__astroPHP_N) __oob($t160);
$__astroPHP_M[$t160] = chr($t161 & 255); $__astroPHP_M[$t160 + 1] = chr(($t161 >> 8) & 255); $__astroPHP_M[$t160 + 2] = chr(($t161 >> 16) & 255); $__astroPHP_M[$t160 + 3] = chr(($t161 >> 24) & 255);
$t162 = $l2 + 8; $t163 = 1101482; if ($t162 < 0 || $t162 + 4 > $__astroPHP_N) __oob($t162);
$__astroPHP_M[$t162] = chr($t163 & 255); $__astroPHP_M[$t162 + 1] = chr(($t163 >> 8) & 255); $__astroPHP_M[$t162 + 2] = chr(($t163 >> 16) & 255); $__astroPHP_M[$t162 + 3] = chr(($t163 >> 24) & 255);
$t164 = $l2 + 4; $t165 = 1; if ($t164 < 0 || $t164 + 4 > $__astroPHP_N) __oob($t164);
$__astroPHP_M[$t164] = chr($t165 & 255); $__astroPHP_M[$t164 + 1] = chr(($t165 >> 8) & 255); $__astroPHP_M[$t164 + 2] = chr(($t165 >> 16) & 255); $__astroPHP_M[$t164 + 3] = chr(($t165 >> 24) & 255);
$t166 = $l2; $t167 = 1096847; if ($t166 < 0 || $t166 + 4 > $__astroPHP_N) __oob($t166);
$__astroPHP_M[$t166] = chr($t167 & 255); $__astroPHP_M[$t166 + 1] = chr(($t167 >> 8) & 255); $__astroPHP_M[$t166 + 2] = chr(($t167 >> 16) & 255); $__astroPHP_M[$t166 + 3] = chr(($t167 >> 24) & 255);
$t168 = f1842($l2, ($l2 + 24) & 0xFFFFFFFF);
$l0 = $t168;
$t169 = $l2 + 16; if ($t169 < 0 || $t169 + 8 > $__astroPHP_N) __oob($t169);
$t170 = $l2 + 40; $t171 = unpack('P', $__astroPHP_M, $t169)[1]; if ($t170 < 0 || $t170 + 8 > $__astroPHP_N) __oob($t170);
__st64($__astroPHP_M, $t170, $t171);
$t172 = $l2 + 8; if ($t172 < 0 || $t172 + 8 > $__astroPHP_N) __oob($t172);
$t173 = $l2 + 32; $t174 = unpack('P', $__astroPHP_M, $t172)[1]; if ($t173 < 0 || $t173 + 8 > $__astroPHP_N) __oob($t173);
__st64($__astroPHP_M, $t173, $t174);
$t175 = $l2; if ($t175 < 0 || $t175 + 8 > $__astroPHP_N) __oob($t175);
$t176 = $l2 + 24; $t177 = unpack('P', $__astroPHP_M, $t175)[1]; if ($t176 < 0 || $t176 + 8 > $__astroPHP_N) __oob($t176);
__st64($__astroPHP_M, $t176, $t177);
f1780($l1, ($l2 + 24) & 0xFFFFFFFF, $l0);
break 9;
} while (false);
$t178 = $l2 + 20; $t179 = 1; if ($t178 < 0 || $t178 + 4 > $__astroPHP_N) __oob($t178);
$__astroPHP_M[$t178] = chr($t179 & 255); $__astroPHP_M[$t178 + 1] = chr(($t179 >> 8) & 255); $__astroPHP_M[$t178 + 2] = chr(($t179 >> 16) & 255); $__astroPHP_M[$t178 + 3] = chr(($t179 >> 24) & 255);
$t180 = $l2 + 16; $t181 = 1096847; if ($t180 < 0 || $t180 + 4 > $__astroPHP_N) __oob($t180);
$__astroPHP_M[$t180] = chr($t181 & 255); $__astroPHP_M[$t180 + 1] = chr(($t181 >> 8) & 255); $__astroPHP_M[$t180 + 2] = chr(($t181 >> 16) & 255); $__astroPHP_M[$t180 + 3] = chr(($t181 >> 24) & 255);
$t182 = $l2 + 12; $t183 = 3; if ($t182 < 0 || $t182 + 4 > $__astroPHP_N) __oob($t182);
$__astroPHP_M[$t182] = chr($t183 & 255); $__astroPHP_M[$t182 + 1] = chr(($t183 >> 8) & 255); $__astroPHP_M[$t182 + 2] = chr(($t183 >> 16) & 255); $__astroPHP_M[$t182 + 3] = chr(($t183 >> 24) & 255);
$t184 = $l2 + 8; $t185 = 1101485; if ($t184 < 0 || $t184 + 4 > $__astroPHP_N) __oob($t184);
$__astroPHP_M[$t184] = chr($t185 & 255); $__astroPHP_M[$t184 + 1] = chr(($t185 >> 8) & 255); $__astroPHP_M[$t184 + 2] = chr(($t185 >> 16) & 255); $__astroPHP_M[$t184 + 3] = chr(($t185 >> 24) & 255);
$t186 = $l2 + 4; $t187 = 1; if ($t186 < 0 || $t186 + 4 > $__astroPHP_N) __oob($t186);
$__astroPHP_M[$t186] = chr($t187 & 255); $__astroPHP_M[$t186 + 1] = chr(($t187 >> 8) & 255); $__astroPHP_M[$t186 + 2] = chr(($t187 >> 16) & 255); $__astroPHP_M[$t186 + 3] = chr(($t187 >> 24) & 255);
$t188 = $l2; $t189 = 1096847; if ($t188 < 0 || $t188 + 4 > $__astroPHP_N) __oob($t188);
$__astroPHP_M[$t188] = chr($t189 & 255); $__astroPHP_M[$t188 + 1] = chr(($t189 >> 8) & 255); $__astroPHP_M[$t188 + 2] = chr(($t189 >> 16) & 255); $__astroPHP_M[$t188 + 3] = chr(($t189 >> 24) & 255);
$t190 = f1842($l2, ($l2 + 24) & 0xFFFFFFFF);
$l0 = $t190;
$t191 = $l2 + 16; if ($t191 < 0 || $t191 + 8 > $__astroPHP_N) __oob($t191);
$t192 = $l2 + 40; $t193 = unpack('P', $__astroPHP_M, $t191)[1]; if ($t192 < 0 || $t192 + 8 > $__astroPHP_N) __oob($t192);
__st64($__astroPHP_M, $t192, $t193);
$t194 = $l2 + 8; if ($t194 < 0 || $t194 + 8 > $__astroPHP_N) __oob($t194);
$t195 = $l2 + 32; $t196 = unpack('P', $__astroPHP_M, $t194)[1]; if ($t195 < 0 || $t195 + 8 > $__astroPHP_N) __oob($t195);
__st64($__astroPHP_M, $t195, $t196);
$t197 = $l2; if ($t197 < 0 || $t197 + 8 > $__astroPHP_N) __oob($t197);
$t198 = $l2 + 24; $t199 = unpack('P', $__astroPHP_M, $t197)[1]; if ($t198 < 0 || $t198 + 8 > $__astroPHP_N) __oob($t198);
__st64($__astroPHP_M, $t198, $t199);
f1780($l1, ($l2 + 24) & 0xFFFFFFFF, $l0);
break 8;
} while (false);
$t200 = $l2 + 20; $t201 = 1; if ($t200 < 0 || $t200 + 4 > $__astroPHP_N) __oob($t200);
$__astroPHP_M[$t200] = chr($t201 & 255); $__astroPHP_M[$t200 + 1] = chr(($t201 >> 8) & 255); $__astroPHP_M[$t200 + 2] = chr(($t201 >> 16) & 255); $__astroPHP_M[$t200 + 3] = chr(($t201 >> 24) & 255);
$t202 = $l2 + 16; $t203 = 1096847; if ($t202 < 0 || $t202 + 4 > $__astroPHP_N) __oob($t202);
$__astroPHP_M[$t202] = chr($t203 & 255); $__astroPHP_M[$t202 + 1] = chr(($t203 >> 8) & 255); $__astroPHP_M[$t202 + 2] = chr(($t203 >> 16) & 255); $__astroPHP_M[$t202 + 3] = chr(($t203 >> 24) & 255);
$t204 = $l2 + 12; $t205 = 4; if ($t204 < 0 || $t204 + 4 > $__astroPHP_N) __oob($t204);
$__astroPHP_M[$t204] = chr($t205 & 255); $__astroPHP_M[$t204 + 1] = chr(($t205 >> 8) & 255); $__astroPHP_M[$t204 + 2] = chr(($t205 >> 16) & 255); $__astroPHP_M[$t204 + 3] = chr(($t205 >> 24) & 255);
$t206 = $l2 + 8; $t207 = 1101488; if ($t206 < 0 || $t206 + 4 > $__astroPHP_N) __oob($t206);
$__astroPHP_M[$t206] = chr($t207 & 255); $__astroPHP_M[$t206 + 1] = chr(($t207 >> 8) & 255); $__astroPHP_M[$t206 + 2] = chr(($t207 >> 16) & 255); $__astroPHP_M[$t206 + 3] = chr(($t207 >> 24) & 255);
$t208 = $l2 + 4; $t209 = 1; if ($t208 < 0 || $t208 + 4 > $__astroPHP_N) __oob($t208);
$__astroPHP_M[$t208] = chr($t209 & 255); $__astroPHP_M[$t208 + 1] = chr(($t209 >> 8) & 255); $__astroPHP_M[$t208 + 2] = chr(($t209 >> 16) & 255); $__astroPHP_M[$t208 + 3] = chr(($t209 >> 24) & 255);
$t210 = $l2; $t211 = 1096847; if ($t210 < 0 || $t210 + 4 > $__astroPHP_N) __oob($t210);
$__astroPHP_M[$t210] = chr($t211 & 255); $__astroPHP_M[$t210 + 1] = chr(($t211 >> 8) & 255); $__astroPHP_M[$t210 + 2] = chr(($t211 >> 16) & 255); $__astroPHP_M[$t210 + 3] = chr(($t211 >> 24) & 255);
$t212 = f1842($l2, ($l2 + 24) & 0xFFFFFFFF);
$l0 = $t212;
$t213 = $l2 + 16; if ($t213 < 0 || $t213 + 8 > $__astroPHP_N) __oob($t213);
$t214 = $l2 + 40; $t215 = unpack('P', $__astroPHP_M, $t213)[1]; if ($t214 < 0 || $t214 + 8 > $__astroPHP_N) __oob($t214);
__st64($__astroPHP_M, $t214, $t215);
$t216 = $l2 + 8; if ($t216 < 0 || $t216 + 8 > $__astroPHP_N) __oob($t216);
$t217 = $l2 + 32; $t218 = unpack('P', $__astroPHP_M, $t216)[1]; if ($t217 < 0 || $t217 + 8 > $__astroPHP_N) __oob($t217);
__st64($__astroPHP_M, $t217, $t218);
$t219 = $l2; if ($t219 < 0 || $t219 + 8 > $__astroPHP_N) __oob($t219);
$t220 = $l2 + 24; $t221 = unpack('P', $__astroPHP_M, $t219)[1]; if ($t220 < 0 || $t220 + 8 > $__astroPHP_N) __oob($t220);
__st64($__astroPHP_M, $t220, $t221);
f1780($l1, ($l2 + 24) & 0xFFFFFFFF, $l0);
break 7;
} while (false);
$t222 = $l2 + 20; $t223 = 1; if ($t222 < 0 || $t222 + 4 > $__astroPHP_N) __oob($t222);
$__astroPHP_M[$t222] = chr($t223 & 255); $__astroPHP_M[$t222 + 1] = chr(($t223 >> 8) & 255); $__astroPHP_M[$t222 + 2] = chr(($t223 >> 16) & 255); $__astroPHP_M[$t222 + 3] = chr(($t223 >> 24) & 255);
$t224 = $l2 + 16; $t225 = 1096847; if ($t224 < 0 || $t224 + 4 > $__astroPHP_N) __oob($t224);
$__astroPHP_M[$t224] = chr($t225 & 255); $__astroPHP_M[$t224 + 1] = chr(($t225 >> 8) & 255); $__astroPHP_M[$t224 + 2] = chr(($t225 >> 16) & 255); $__astroPHP_M[$t224 + 3] = chr(($t225 >> 24) & 255);
$t226 = $l2 + 12; $t227 = 2; if ($t226 < 0 || $t226 + 4 > $__astroPHP_N) __oob($t226);
$__astroPHP_M[$t226] = chr($t227 & 255); $__astroPHP_M[$t226 + 1] = chr(($t227 >> 8) & 255); $__astroPHP_M[$t226 + 2] = chr(($t227 >> 16) & 255); $__astroPHP_M[$t226 + 3] = chr(($t227 >> 24) & 255);
$t228 = $l2 + 8; $t229 = 1101492; if ($t228 < 0 || $t228 + 4 > $__astroPHP_N) __oob($t228);
$__astroPHP_M[$t228] = chr($t229 & 255); $__astroPHP_M[$t228 + 1] = chr(($t229 >> 8) & 255); $__astroPHP_M[$t228 + 2] = chr(($t229 >> 16) & 255); $__astroPHP_M[$t228 + 3] = chr(($t229 >> 24) & 255);
$t230 = $l2 + 4; $t231 = 1; if ($t230 < 0 || $t230 + 4 > $__astroPHP_N) __oob($t230);
$__astroPHP_M[$t230] = chr($t231 & 255); $__astroPHP_M[$t230 + 1] = chr(($t231 >> 8) & 255); $__astroPHP_M[$t230 + 2] = chr(($t231 >> 16) & 255); $__astroPHP_M[$t230 + 3] = chr(($t231 >> 24) & 255);
$t232 = $l2; $t233 = 1096847; if ($t232 < 0 || $t232 + 4 > $__astroPHP_N) __oob($t232);
$__astroPHP_M[$t232] = chr($t233 & 255); $__astroPHP_M[$t232 + 1] = chr(($t233 >> 8) & 255); $__astroPHP_M[$t232 + 2] = chr(($t233 >> 16) & 255); $__astroPHP_M[$t232 + 3] = chr(($t233 >> 24) & 255);
$t234 = f1842($l2, ($l2 + 24) & 0xFFFFFFFF);
$l0 = $t234;
$t235 = $l2 + 16; if ($t235 < 0 || $t235 + 8 > $__astroPHP_N) __oob($t235);
$t236 = $l2 + 40; $t237 = unpack('P', $__astroPHP_M, $t235)[1]; if ($t236 < 0 || $t236 + 8 > $__astroPHP_N) __oob($t236);
__st64($__astroPHP_M, $t236, $t237);
$t238 = $l2 + 8; if ($t238 < 0 || $t238 + 8 > $__astroPHP_N) __oob($t238);
$t239 = $l2 + 32; $t240 = unpack('P', $__astroPHP_M, $t238)[1]; if ($t239 < 0 || $t239 + 8 > $__astroPHP_N) __oob($t239);
__st64($__astroPHP_M, $t239, $t240);
$t241 = $l2; if ($t241 < 0 || $t241 + 8 > $__astroPHP_N) __oob($t241);
$t242 = $l2 + 24; $t243 = unpack('P', $__astroPHP_M, $t241)[1]; if ($t242 < 0 || $t242 + 8 > $__astroPHP_N) __oob($t242);
__st64($__astroPHP_M, $t242, $t243);
f1780($l1, ($l2 + 24) & 0xFFFFFFFF, $l0);
break 6;
} while (false);
$t244 = $l2 + 20; $t245 = 1; if ($t244 < 0 || $t244 + 4 > $__astroPHP_N) __oob($t244);
$__astroPHP_M[$t244] = chr($t245 & 255); $__astroPHP_M[$t244 + 1] = chr(($t245 >> 8) & 255); $__astroPHP_M[$t244 + 2] = chr(($t245 >> 16) & 255); $__astroPHP_M[$t244 + 3] = chr(($t245 >> 24) & 255);
$t246 = $l2 + 16; $t247 = 1096847; if ($t246 < 0 || $t246 + 4 > $__astroPHP_N) __oob($t246);
$__astroPHP_M[$t246] = chr($t247 & 255); $__astroPHP_M[$t246 + 1] = chr(($t247 >> 8) & 255); $__astroPHP_M[$t246 + 2] = chr(($t247 >> 16) & 255); $__astroPHP_M[$t246 + 3] = chr(($t247 >> 24) & 255);
$t248 = $l2 + 12; $t249 = 2; if ($t248 < 0 || $t248 + 4 > $__astroPHP_N) __oob($t248);
$__astroPHP_M[$t248] = chr($t249 & 255); $__astroPHP_M[$t248 + 1] = chr(($t249 >> 8) & 255); $__astroPHP_M[$t248 + 2] = chr(($t249 >> 16) & 255); $__astroPHP_M[$t248 + 3] = chr(($t249 >> 24) & 255);
$t250 = $l2 + 8; $t251 = 1101494; if ($t250 < 0 || $t250 + 4 > $__astroPHP_N) __oob($t250);
$__astroPHP_M[$t250] = chr($t251 & 255); $__astroPHP_M[$t250 + 1] = chr(($t251 >> 8) & 255); $__astroPHP_M[$t250 + 2] = chr(($t251 >> 16) & 255); $__astroPHP_M[$t250 + 3] = chr(($t251 >> 24) & 255);
$t252 = $l2 + 4; $t253 = 1; if ($t252 < 0 || $t252 + 4 > $__astroPHP_N) __oob($t252);
$__astroPHP_M[$t252] = chr($t253 & 255); $__astroPHP_M[$t252 + 1] = chr(($t253 >> 8) & 255); $__astroPHP_M[$t252 + 2] = chr(($t253 >> 16) & 255); $__astroPHP_M[$t252 + 3] = chr(($t253 >> 24) & 255);
$t254 = $l2; $t255 = 1096847; if ($t254 < 0 || $t254 + 4 > $__astroPHP_N) __oob($t254);
$__astroPHP_M[$t254] = chr($t255 & 255); $__astroPHP_M[$t254 + 1] = chr(($t255 >> 8) & 255); $__astroPHP_M[$t254 + 2] = chr(($t255 >> 16) & 255); $__astroPHP_M[$t254 + 3] = chr(($t255 >> 24) & 255);
$t256 = f1842($l2, ($l2 + 24) & 0xFFFFFFFF);
$l0 = $t256;
$t257 = $l2 + 16; if ($t257 < 0 || $t257 + 8 > $__astroPHP_N) __oob($t257);
$t258 = $l2 + 40; $t259 = unpack('P', $__astroPHP_M, $t257)[1]; if ($t258 < 0 || $t258 + 8 > $__astroPHP_N) __oob($t258);
__st64($__astroPHP_M, $t258, $t259);
$t260 = $l2 + 8; if ($t260 < 0 || $t260 + 8 > $__astroPHP_N) __oob($t260);
$t261 = $l2 + 32; $t262 = unpack('P', $__astroPHP_M, $t260)[1]; if ($t261 < 0 || $t261 + 8 > $__astroPHP_N) __oob($t261);
__st64($__astroPHP_M, $t261, $t262);
$t263 = $l2; if ($t263 < 0 || $t263 + 8 > $__astroPHP_N) __oob($t263);
$t264 = $l2 + 24; $t265 = unpack('P', $__astroPHP_M, $t263)[1]; if ($t264 < 0 || $t264 + 8 > $__astroPHP_N) __oob($t264);
__st64($__astroPHP_M, $t264, $t265);
f1780($l1, ($l2 + 24) & 0xFFFFFFFF, $l0);
break 5;
} while (false);
$t266 = $l2 + 20; $t267 = 1; if ($t266 < 0 || $t266 + 4 > $__astroPHP_N) __oob($t266);
$__astroPHP_M[$t266] = chr($t267 & 255); $__astroPHP_M[$t266 + 1] = chr(($t267 >> 8) & 255); $__astroPHP_M[$t266 + 2] = chr(($t267 >> 16) & 255); $__astroPHP_M[$t266 + 3] = chr(($t267 >> 24) & 255);
$t268 = $l2 + 16; $t269 = 1096847; if ($t268 < 0 || $t268 + 4 > $__astroPHP_N) __oob($t268);
$__astroPHP_M[$t268] = chr($t269 & 255); $__astroPHP_M[$t268 + 1] = chr(($t269 >> 8) & 255); $__astroPHP_M[$t268 + 2] = chr(($t269 >> 16) & 255); $__astroPHP_M[$t268 + 3] = chr(($t269 >> 24) & 255);
$t270 = $l2 + 12; $t271 = 2; if ($t270 < 0 || $t270 + 4 > $__astroPHP_N) __oob($t270);
$__astroPHP_M[$t270] = chr($t271 & 255); $__astroPHP_M[$t270 + 1] = chr(($t271 >> 8) & 255); $__astroPHP_M[$t270 + 2] = chr(($t271 >> 16) & 255); $__astroPHP_M[$t270 + 3] = chr(($t271 >> 24) & 255);
$t272 = $l2 + 8; $t273 = 1101496; if ($t272 < 0 || $t272 + 4 > $__astroPHP_N) __oob($t272);
$__astroPHP_M[$t272] = chr($t273 & 255); $__astroPHP_M[$t272 + 1] = chr(($t273 >> 8) & 255); $__astroPHP_M[$t272 + 2] = chr(($t273 >> 16) & 255); $__astroPHP_M[$t272 + 3] = chr(($t273 >> 24) & 255);
$t274 = $l2 + 4; $t275 = 1; if ($t274 < 0 || $t274 + 4 > $__astroPHP_N) __oob($t274);
$__astroPHP_M[$t274] = chr($t275 & 255); $__astroPHP_M[$t274 + 1] = chr(($t275 >> 8) & 255); $__astroPHP_M[$t274 + 2] = chr(($t275 >> 16) & 255); $__astroPHP_M[$t274 + 3] = chr(($t275 >> 24) & 255);
$t276 = $l2; $t277 = 1096847; if ($t276 < 0 || $t276 + 4 > $__astroPHP_N) __oob($t276);
$__astroPHP_M[$t276] = chr($t277 & 255); $__astroPHP_M[$t276 + 1] = chr(($t277 >> 8) & 255); $__astroPHP_M[$t276 + 2] = chr(($t277 >> 16) & 255); $__astroPHP_M[$t276 + 3] = chr(($t277 >> 24) & 255);
$t278 = f1842($l2, ($l2 + 24) & 0xFFFFFFFF);
$l0 = $t278;
$t279 = $l2 + 16; if ($t279 < 0 || $t279 + 8 > $__astroPHP_N) __oob($t279);
$t280 = $l2 + 40; $t281 = unpack('P', $__astroPHP_M, $t279)[1]; if ($t280 < 0 || $t280 + 8 > $__astroPHP_N) __oob($t280);
__st64($__astroPHP_M, $t280, $t281);
$t282 = $l2 + 8; if ($t282 < 0 || $t282 + 8 > $__astroPHP_N) __oob($t282);
$t283 = $l2 + 32; $t284 = unpack('P', $__astroPHP_M, $t282)[1]; if ($t283 < 0 || $t283 + 8 > $__astroPHP_N) __oob($t283);
__st64($__astroPHP_M, $t283, $t284);
$t285 = $l2; if ($t285 < 0 || $t285 + 8 > $__astroPHP_N) __oob($t285);
$t286 = $l2 + 24; $t287 = unpack('P', $__astroPHP_M, $t285)[1]; if ($t286 < 0 || $t286 + 8 > $__astroPHP_N) __oob($t286);
__st64($__astroPHP_M, $t286, $t287);
f1780($l1, ($l2 + 24) & 0xFFFFFFFF, $l0);
break 4;
} while (false);
$t288 = $l2 + 20; $t289 = 1; if ($t288 < 0 || $t288 + 4 > $__astroPHP_N) __oob($t288);
$__astroPHP_M[$t288] = chr($t289 & 255); $__astroPHP_M[$t288 + 1] = chr(($t289 >> 8) & 255); $__astroPHP_M[$t288 + 2] = chr(($t289 >> 16) & 255); $__astroPHP_M[$t288 + 3] = chr(($t289 >> 24) & 255);
$t290 = $l2 + 16; $t291 = 1096847; if ($t290 < 0 || $t290 + 4 > $__astroPHP_N) __oob($t290);
$__astroPHP_M[$t290] = chr($t291 & 255); $__astroPHP_M[$t290 + 1] = chr(($t291 >> 8) & 255); $__astroPHP_M[$t290 + 2] = chr(($t291 >> 16) & 255); $__astroPHP_M[$t290 + 3] = chr(($t291 >> 24) & 255);
$t292 = $l2 + 12; $t293 = 3; if ($t292 < 0 || $t292 + 4 > $__astroPHP_N) __oob($t292);
$__astroPHP_M[$t292] = chr($t293 & 255); $__astroPHP_M[$t292 + 1] = chr(($t293 >> 8) & 255); $__astroPHP_M[$t292 + 2] = chr(($t293 >> 16) & 255); $__astroPHP_M[$t292 + 3] = chr(($t293 >> 24) & 255);
$t294 = $l2 + 8; $t295 = 1101498; if ($t294 < 0 || $t294 + 4 > $__astroPHP_N) __oob($t294);
$__astroPHP_M[$t294] = chr($t295 & 255); $__astroPHP_M[$t294 + 1] = chr(($t295 >> 8) & 255); $__astroPHP_M[$t294 + 2] = chr(($t295 >> 16) & 255); $__astroPHP_M[$t294 + 3] = chr(($t295 >> 24) & 255);
$t296 = $l2 + 4; $t297 = 1; if ($t296 < 0 || $t296 + 4 > $__astroPHP_N) __oob($t296);
$__astroPHP_M[$t296] = chr($t297 & 255); $__astroPHP_M[$t296 + 1] = chr(($t297 >> 8) & 255); $__astroPHP_M[$t296 + 2] = chr(($t297 >> 16) & 255); $__astroPHP_M[$t296 + 3] = chr(($t297 >> 24) & 255);
$t298 = $l2; $t299 = 1096847; if ($t298 < 0 || $t298 + 4 > $__astroPHP_N) __oob($t298);
$__astroPHP_M[$t298] = chr($t299 & 255); $__astroPHP_M[$t298 + 1] = chr(($t299 >> 8) & 255); $__astroPHP_M[$t298 + 2] = chr(($t299 >> 16) & 255); $__astroPHP_M[$t298 + 3] = chr(($t299 >> 24) & 255);
$t300 = f1842($l2, ($l2 + 24) & 0xFFFFFFFF);
$l0 = $t300;
$t301 = $l2 + 16; if ($t301 < 0 || $t301 + 8 > $__astroPHP_N) __oob($t301);
$t302 = $l2 + 40; $t303 = unpack('P', $__astroPHP_M, $t301)[1]; if ($t302 < 0 || $t302 + 8 > $__astroPHP_N) __oob($t302);
__st64($__astroPHP_M, $t302, $t303);
$t304 = $l2 + 8; if ($t304 < 0 || $t304 + 8 > $__astroPHP_N) __oob($t304);
$t305 = $l2 + 32; $t306 = unpack('P', $__astroPHP_M, $t304)[1]; if ($t305 < 0 || $t305 + 8 > $__astroPHP_N) __oob($t305);
__st64($__astroPHP_M, $t305, $t306);
$t307 = $l2; if ($t307 < 0 || $t307 + 8 > $__astroPHP_N) __oob($t307);
$t308 = $l2 + 24; $t309 = unpack('P', $__astroPHP_M, $t307)[1]; if ($t308 < 0 || $t308 + 8 > $__astroPHP_N) __oob($t308);
__st64($__astroPHP_M, $t308, $t309);
f1780($l1, ($l2 + 24) & 0xFFFFFFFF, $l0);
break 3;
} while (false);
$t310 = $l2 + 20; $t311 = 1; if ($t310 < 0 || $t310 + 4 > $__astroPHP_N) __oob($t310);
$__astroPHP_M[$t310] = chr($t311 & 255); $__astroPHP_M[$t310 + 1] = chr(($t311 >> 8) & 255); $__astroPHP_M[$t310 + 2] = chr(($t311 >> 16) & 255); $__astroPHP_M[$t310 + 3] = chr(($t311 >> 24) & 255);
$t312 = $l2 + 16; $t313 = 1096847; if ($t312 < 0 || $t312 + 4 > $__astroPHP_N) __oob($t312);
$__astroPHP_M[$t312] = chr($t313 & 255); $__astroPHP_M[$t312 + 1] = chr(($t313 >> 8) & 255); $__astroPHP_M[$t312 + 2] = chr(($t313 >> 16) & 255); $__astroPHP_M[$t312 + 3] = chr(($t313 >> 24) & 255);
$t314 = $l2 + 12; $t315 = 3; if ($t314 < 0 || $t314 + 4 > $__astroPHP_N) __oob($t314);
$__astroPHP_M[$t314] = chr($t315 & 255); $__astroPHP_M[$t314 + 1] = chr(($t315 >> 8) & 255); $__astroPHP_M[$t314 + 2] = chr(($t315 >> 16) & 255); $__astroPHP_M[$t314 + 3] = chr(($t315 >> 24) & 255);
$t316 = $l2 + 8; $t317 = 1101501; if ($t316 < 0 || $t316 + 4 > $__astroPHP_N) __oob($t316);
$__astroPHP_M[$t316] = chr($t317 & 255); $__astroPHP_M[$t316 + 1] = chr(($t317 >> 8) & 255); $__astroPHP_M[$t316 + 2] = chr(($t317 >> 16) & 255); $__astroPHP_M[$t316 + 3] = chr(($t317 >> 24) & 255);
$t318 = $l2 + 4; $t319 = 1; if ($t318 < 0 || $t318 + 4 > $__astroPHP_N) __oob($t318);
$__astroPHP_M[$t318] = chr($t319 & 255); $__astroPHP_M[$t318 + 1] = chr(($t319 >> 8) & 255); $__astroPHP_M[$t318 + 2] = chr(($t319 >> 16) & 255); $__astroPHP_M[$t318 + 3] = chr(($t319 >> 24) & 255);
$t320 = $l2; $t321 = 1096847; if ($t320 < 0 || $t320 + 4 > $__astroPHP_N) __oob($t320);
$__astroPHP_M[$t320] = chr($t321 & 255); $__astroPHP_M[$t320 + 1] = chr(($t321 >> 8) & 255); $__astroPHP_M[$t320 + 2] = chr(($t321 >> 16) & 255); $__astroPHP_M[$t320 + 3] = chr(($t321 >> 24) & 255);
$t322 = f1842($l2, ($l2 + 24) & 0xFFFFFFFF);
$l0 = $t322;
$t323 = $l2 + 16; if ($t323 < 0 || $t323 + 8 > $__astroPHP_N) __oob($t323);
$t324 = $l2 + 40; $t325 = unpack('P', $__astroPHP_M, $t323)[1]; if ($t324 < 0 || $t324 + 8 > $__astroPHP_N) __oob($t324);
__st64($__astroPHP_M, $t324, $t325);
$t326 = $l2 + 8; if ($t326 < 0 || $t326 + 8 > $__astroPHP_N) __oob($t326);
$t327 = $l2 + 32; $t328 = unpack('P', $__astroPHP_M, $t326)[1]; if ($t327 < 0 || $t327 + 8 > $__astroPHP_N) __oob($t327);
__st64($__astroPHP_M, $t327, $t328);
$t329 = $l2; if ($t329 < 0 || $t329 + 8 > $__astroPHP_N) __oob($t329);
$t330 = $l2 + 24; $t331 = unpack('P', $__astroPHP_M, $t329)[1]; if ($t330 < 0 || $t330 + 8 > $__astroPHP_N) __oob($t330);
__st64($__astroPHP_M, $t330, $t331);
f1780($l1, ($l2 + 24) & 0xFFFFFFFF, $l0);
break 2;
} while (false);
$t332 = $l2 + 20; $t333 = 1; if ($t332 < 0 || $t332 + 4 > $__astroPHP_N) __oob($t332);
$__astroPHP_M[$t332] = chr($t333 & 255); $__astroPHP_M[$t332 + 1] = chr(($t333 >> 8) & 255); $__astroPHP_M[$t332 + 2] = chr(($t333 >> 16) & 255); $__astroPHP_M[$t332 + 3] = chr(($t333 >> 24) & 255);
$t334 = $l2 + 16; $t335 = 1096847; if ($t334 < 0 || $t334 + 4 > $__astroPHP_N) __oob($t334);
$__astroPHP_M[$t334] = chr($t335 & 255); $__astroPHP_M[$t334 + 1] = chr(($t335 >> 8) & 255); $__astroPHP_M[$t334 + 2] = chr(($t335 >> 16) & 255); $__astroPHP_M[$t334 + 3] = chr(($t335 >> 24) & 255);
$t336 = $l2 + 12; $t337 = 3; if ($t336 < 0 || $t336 + 4 > $__astroPHP_N) __oob($t336);
$__astroPHP_M[$t336] = chr($t337 & 255); $__astroPHP_M[$t336 + 1] = chr(($t337 >> 8) & 255); $__astroPHP_M[$t336 + 2] = chr(($t337 >> 16) & 255); $__astroPHP_M[$t336 + 3] = chr(($t337 >> 24) & 255);
$t338 = $l2 + 8; $t339 = 1101504; if ($t338 < 0 || $t338 + 4 > $__astroPHP_N) __oob($t338);
$__astroPHP_M[$t338] = chr($t339 & 255); $__astroPHP_M[$t338 + 1] = chr(($t339 >> 8) & 255); $__astroPHP_M[$t338 + 2] = chr(($t339 >> 16) & 255); $__astroPHP_M[$t338 + 3] = chr(($t339 >> 24) & 255);
$t340 = $l2 + 4; $t341 = 1; if ($t340 < 0 || $t340 + 4 > $__astroPHP_N) __oob($t340);
$__astroPHP_M[$t340] = chr($t341 & 255); $__astroPHP_M[$t340 + 1] = chr(($t341 >> 8) & 255); $__astroPHP_M[$t340 + 2] = chr(($t341 >> 16) & 255); $__astroPHP_M[$t340 + 3] = chr(($t341 >> 24) & 255);
$t342 = $l2; $t343 = 1096847; if ($t342 < 0 || $t342 + 4 > $__astroPHP_N) __oob($t342);
$__astroPHP_M[$t342] = chr($t343 & 255); $__astroPHP_M[$t342 + 1] = chr(($t343 >> 8) & 255); $__astroPHP_M[$t342 + 2] = chr(($t343 >> 16) & 255); $__astroPHP_M[$t342 + 3] = chr(($t343 >> 24) & 255);
$t344 = f1842($l2, ($l2 + 24) & 0xFFFFFFFF);
$l0 = $t344;
$t345 = $l2 + 16; if ($t345 < 0 || $t345 + 8 > $__astroPHP_N) __oob($t345);
$t346 = $l2 + 40; $t347 = unpack('P', $__astroPHP_M, $t345)[1]; if ($t346 < 0 || $t346 + 8 > $__astroPHP_N) __oob($t346);
__st64($__astroPHP_M, $t346, $t347);
$t348 = $l2 + 8; if ($t348 < 0 || $t348 + 8 > $__astroPHP_N) __oob($t348);
$t349 = $l2 + 32; $t350 = unpack('P', $__astroPHP_M, $t348)[1]; if ($t349 < 0 || $t349 + 8 > $__astroPHP_N) __oob($t349);
__st64($__astroPHP_M, $t349, $t350);
$t351 = $l2; if ($t351 < 0 || $t351 + 8 > $__astroPHP_N) __oob($t351);
$t352 = $l2 + 24; $t353 = unpack('P', $__astroPHP_M, $t351)[1]; if ($t352 < 0 || $t352 + 8 > $__astroPHP_N) __oob($t352);
__st64($__astroPHP_M, $t352, $t353);
f1780($l1, ($l2 + 24) & 0xFFFFFFFF, $l0);
} while (false);
$__astroPHP_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2361($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l0 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ((unpack('V', $__astroPHP_M, $t1)[1]) === 0);
if ($t2) { break 1; }
f2362(($l0 + 8) & 0xFFFFFFFF, $l1);
return;
} while (false);
f2047($l0, $l1);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2362($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l0; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$t1 = $l2 + 8; $t2 = unpack('P', $__astroPHP_M, $t0)[1]; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
__st64($__astroPHP_M, $t1, $t2);
f1900(($l2 + 8) & 0xFFFFFFFF, $l1);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2363($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l0 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l2 + 8; $t2 = ($l0 + 20) & 0xFFFFFFFF; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0 + 24; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l2 + 12; $t5 = unpack('V', $__astroPHP_M, $t3)[1]; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
f2355(($l2 + 8) & 0xFFFFFFFF, $l1);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2364($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l2 + 20; $t1 = 1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2 + 16; $t3 = 1096847; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l2 + 12; $t5 = 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l2 + 8; $t7 = 1098060; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l2 + 4; $t9 = 1; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l2; $t11 = 1096847; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = f1842($l2, ($l2 + 24) & 0xFFFFFFFF);
$l3 = $t12;
$t13 = $l2 + 16; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$t14 = $l2 + 40; $t15 = unpack('P', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$t16 = $l2 + 8; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$t17 = $l2 + 32; $t18 = unpack('P', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
__st64($__astroPHP_M, $t17, $t18);
$t19 = $l2; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$t20 = $l2 + 24; $t21 = unpack('P', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__st64($__astroPHP_M, $t20, $t21);
f1780($l1, ($l2 + 24) & 0xFFFFFFFF, $l3);
$__astroPHP_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2365($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l2 + 29; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ord($__astroPHP_M[$t1]);
if ($t2) { break 1; }
f2366(($l2 + 8) & 0xFFFFFFFF, $l1);
return;
} while (false);
f1775($l0, $l1);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2366($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f1776($l2, $l1);
$t0 = $l2 + 12; $t1 = 0; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255);
$t2 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l2 + 8; $t4 = unpack('V', $__astroPHP_M, $t2)[1]; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
f1777(($l2 + 8) & 0xFFFFFFFF, 1096708, 3, $l0);
f2110(($l2 + 8) & 0xFFFFFFFF, 1096711, 6, ($l0 + 8) & 0xFFFFFFFF);
$t5 = $l2 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
f1779(unpack('V', $__astroPHP_M, $t5)[1], 125);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

