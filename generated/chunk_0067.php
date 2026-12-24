<?php
namespace AstroValidation;
function f2475($l0, $l1, $l2, $l3) {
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
f2503($l3, $l5);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f2476($l0, $l1, $l2, $l3) {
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
f2522($l3, $l5);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f2477($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l2 = ($l0 + 4) & 0xFFFFFFFF;
do {
$t0 = $l0; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ((ord($__hbM[$t0])) !== 1);
if ($t1) { break 1; }
f2428($l2, $l1);
return;
} while (false);
f2430($l2, $l1);
}

function f2478($l0, $l1, $l2, $l3) {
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
f2527($l3, $l5);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f2479($l0, $l1, $l2, $l3) {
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
f1861($l3, $l5);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f2480($l0, $l1, $l2, $l3) {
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
f2450($l3, $l5);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f2481($l0, $l1, $l2, $l3) {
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
f2482($l3, $l5);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f2482($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l2 = ($l0 + 4) & 0xFFFFFFFF;
do {
do {
do {
do {
$t0 = $l0; if ($t0 + 1 > $__hbN) __oob($t0);
$l0 = ord($__hbM[$t0]);
$t1 = ($l0 + 4294967248) & 0xFFFFFFFF;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 3; } elseif ($t1 === 2) { break 4; } else { break 1; }
} while (false);
do {
do {
$t2 = $l0;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } else { break 1; }
} while (false);
f1951($l2, $l1);
return;
} while (false);
f1971($l2, $l1);
return;
} while (false);
f1974($l2, $l1);
return;
} while (false);
f1975($l2, $l1);
return;
} while (false);
f1976($l2, $l1);
}

function f2483($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l0 = unpack('V', $__hbM, $t0)[1];
f1776($l2, $l1);
$t1 = $l2 + 12; $t2 = 0; if ($t1 + 1 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255);
$t3 = $l2; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l2 + 8; $t5 = unpack('V', $__hbM, $t3)[1]; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
f1793(($l2 + 8) & 0xFFFFFFFF, 1100194, 4, 1105492);
f1930(($l2 + 8) & 0xFFFFFFFF, 1101916, 10, ($l0 + 8) & 0xFFFFFFFF);
$t6 = $l0; if ($t6 + 4 > $__hbN) __oob($t6);
$t7 = $l0 + 4; if ($t7 + 4 > $__hbN) __oob($t7);
f1786(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t6)[1], unpack('V', $__hbM, $t7)[1]);
$t8 = $l2 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
f1779(unpack('V', $__hbM, $t8)[1], 125);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f2484($l0, $l1) {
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
f1793(($l2 + 8) & 0xFFFFFFFF, 1100194, 4, 1105200);
f2010(($l2 + 8) & 0xFFFFFFFF, 1101916, 10, ($l0 + 8) & 0xFFFFFFFF);
f1777(($l2 + 8) & 0xFFFFFFFF, 1105208, 9, ($l0 + 40) & 0xFFFFFFFF);
$t5 = $l0; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l0 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
f1786(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t5)[1], unpack('V', $__hbM, $t6)[1]);
$t7 = $l2 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
f1779(unpack('V', $__hbM, $t7)[1], 125);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f2485($l0, $l1, $l2, $l3) {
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
f2487($l3, $l5);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f2486($l0, $l1, $l2, $l3) {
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
f2456($l3, $l5);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f2487($l0, $l1) {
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
$t0 = $l0; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ord($__hbM[$t0]);
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } elseif ($t1 === 4) { break 5; } else { break 1; }
} while (false);
$t2 = $l2 + 20; $t3 = 1; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l2 + 16; $t5 = 1100303; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l2 + 12; $t7 = 3; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l2 + 8; $t9 = 1105276; if ($t8 + 4 > $__hbN) __oob($t8);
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
break 5;
} while (false);
$t24 = $l2 + 20; $t25 = 1; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l2 + 16; $t27 = 1100303; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l2 + 12; $t29 = 3; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l2 + 8; $t31 = 1105279; if ($t30 + 4 > $__hbN) __oob($t30);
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
break 4;
} while (false);
$t46 = $l2 + 20; $t47 = 1; if ($t46 + 4 > $__hbN) __oob($t46);
$__hbM[$t46] = chr($t47 & 255); $__hbM[$t46 + 1] = chr(($t47 >> 8) & 255); $__hbM[$t46 + 2] = chr(($t47 >> 16) & 255); $__hbM[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l2 + 16; $t49 = 1100303; if ($t48 + 4 > $__hbN) __oob($t48);
$__hbM[$t48] = chr($t49 & 255); $__hbM[$t48 + 1] = chr(($t49 >> 8) & 255); $__hbM[$t48 + 2] = chr(($t49 >> 16) & 255); $__hbM[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l2 + 12; $t51 = 5; if ($t50 + 4 > $__hbN) __oob($t50);
$__hbM[$t50] = chr($t51 & 255); $__hbM[$t50 + 1] = chr(($t51 >> 8) & 255); $__hbM[$t50 + 2] = chr(($t51 >> 16) & 255); $__hbM[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l2 + 8; $t53 = 1103320; if ($t52 + 4 > $__hbN) __oob($t52);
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
break 3;
} while (false);
$t68 = $l2 + 20; $t69 = 1; if ($t68 + 4 > $__hbN) __oob($t68);
$__hbM[$t68] = chr($t69 & 255); $__hbM[$t68 + 1] = chr(($t69 >> 8) & 255); $__hbM[$t68 + 2] = chr(($t69 >> 16) & 255); $__hbM[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l2 + 16; $t71 = 1100303; if ($t70 + 4 > $__hbN) __oob($t70);
$__hbM[$t70] = chr($t71 & 255); $__hbM[$t70 + 1] = chr(($t71 >> 8) & 255); $__hbM[$t70 + 2] = chr(($t71 >> 16) & 255); $__hbM[$t70 + 3] = chr(($t71 >> 24) & 255);
$t72 = $l2 + 12; $t73 = 5; if ($t72 + 4 > $__hbN) __oob($t72);
$__hbM[$t72] = chr($t73 & 255); $__hbM[$t72 + 1] = chr(($t73 >> 8) & 255); $__hbM[$t72 + 2] = chr(($t73 >> 16) & 255); $__hbM[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l2 + 8; $t75 = 1105282; if ($t74 + 4 > $__hbN) __oob($t74);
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
break 2;
} while (false);
$t90 = $l2 + 20; $t91 = 1; if ($t90 + 4 > $__hbN) __oob($t90);
$__hbM[$t90] = chr($t91 & 255); $__hbM[$t90 + 1] = chr(($t91 >> 8) & 255); $__hbM[$t90 + 2] = chr(($t91 >> 16) & 255); $__hbM[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l2 + 16; $t93 = 1100303; if ($t92 + 4 > $__hbN) __oob($t92);
$__hbM[$t92] = chr($t93 & 255); $__hbM[$t92 + 1] = chr(($t93 >> 8) & 255); $__hbM[$t92 + 2] = chr(($t93 >> 16) & 255); $__hbM[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l2 + 12; $t95 = 11; if ($t94 + 4 > $__hbN) __oob($t94);
$__hbM[$t94] = chr($t95 & 255); $__hbM[$t94 + 1] = chr(($t95 >> 8) & 255); $__hbM[$t94 + 2] = chr(($t95 >> 16) & 255); $__hbM[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = $l2 + 8; $t97 = 1105287; if ($t96 + 4 > $__hbN) __oob($t96);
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
} while (false);
$__hbG0 = ($l2 + 48) & 0xFFFFFFFF;
}

function f2488($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l2 + 12; $t1 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
f1787(($l2 + 12) & 0xFFFFFFFF, $l1);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f2489($l0, $l1, $l2, $l3) {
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
f1864($l3, $l5);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f2490($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$l2 = 0;
do {
do {
$t0 = $l0 + 56; if ($t0 + 4 > $__hbN) __oob($t0);
$t1 = ((unpack('V', $__hbM, $t0)[1]) === 0);
if ($t1) { break 1; }
$t2 = $l0 + 52; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = (unpack('V', $__hbM, $t2)[1]); if ($t3 + 4 > $__hbN) __oob($t3);
$l0 = unpack('V', $__hbM, $t3)[1];
break 2;
} while (false);
do {
do {
do {
$t4 = $l0 + 72; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = ((unpack('V', $__hbM, $t4)[1]) === 0);
if ($t5) { break 1; }
$t6 = $l0 + 68; if ($t6 + 4 > $__hbN) __oob($t6);
$l1 = unpack('V', $__hbM, $t6)[1];
$t7 = $l1 + 4; if ($t7 + 4 > $__hbN) __oob($t7);
$l2 = unpack('V', $__hbM, $t7)[1];
$t8 = $l2; if ($t8 + 4 > $__hbN) __oob($t8);
$l0 = unpack('V', $__hbM, $t8)[1];
$t9 = $l1; if ($t9 + 1 > $__hbN) __oob($t9);
$t10 = ((ord($__hbM[$t9])) + 4294967230) & 0xFFFFFFFF;
if ($t10 === 0) { break 2; } elseif ($t10 === 1) { break 3; } else { break 4; }
} while (false);
$t11 = $l0 + 4; if ($t11 + 4 > $__hbN) __oob($t11);
$s0 = unpack('V', $__hbM, $t11)[1];
return $s0;
} while (false);
$t12 = $l2 + 8; if ($t12 + 1 > $__hbN) __oob($t12);
$t13 = ((ord($__hbM[$t12])) !== 65);
if ($t13) { break 2; }
$t14 = $l2 + 12; if ($t14 + 4 > $__hbN) __oob($t14);
$l2 = unpack('V', $__hbM, $t14)[1];
$t15 = $l2 + 12; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = ((unpack('V', $__hbM, $t15)[1]) === 0);
if ($t16) { break 2; }
$t17 = $l2 + 8; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = (unpack('V', $__hbM, $t17)[1]); if ($t18 + 4 > $__hbN) __oob($t18);
$l2 = unpack('V', $__hbM, $t18)[1];
$s0 = (($l0 < $l2)) ? $l0 : $l2;
return $s0;
} while (false);
$t19 = $l2 + 8; if ($t19 + 1 > $__hbN) __oob($t19);
$t20 = ((ord($__hbM[$t19])) !== 34);
if ($t20) { break 1; }
$t21 = $l2 + 12; if ($t21 + 4 > $__hbN) __oob($t21);
$l2 = unpack('V', $__hbM, $t21)[1];
$t22 = $l2 + 12; if ($t22 + 4 > $__hbN) __oob($t22);
$t23 = ((unpack('V', $__hbM, $t22)[1]) === 0);
if ($t23) { break 1; }
$t24 = $l2 + 8; if ($t24 + 4 > $__hbN) __oob($t24);
$t25 = (unpack('V', $__hbM, $t24)[1]); if ($t25 + 4 > $__hbN) __oob($t25);
$l2 = unpack('V', $__hbM, $t25)[1];
$s0 = (($l0 < $l2)) ? $l0 : $l2;
return $s0;
} while (false);
return $l0;
}

function f2491($l0, $l1, $l2, $l3) {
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
f1928($l3, $l5);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f2492($l0, $l1, $l2, $l3) {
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
f1862($l3, $l5);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f2493($l0, $l1, $l2, $l3) {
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
f1922($l3, $l5);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f2494($l0, $l1, $l2, $l3) {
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
f1878($l3, $l5);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f2495($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l0 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l0; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = (unpack('V', $__hbM, $t1)[1]) | (unpack('V', $__hbM, $t2)[1]);
if ($t3) { break 1; }
$l0 = 0;
break 2;
} while (false);
$t4 = $l2 + 12; $t5 = 4; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$l0 = 1100478;
} while (false);
$t6 = $l2 + 8; $t7 = $l0; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
f1800(($l2 + 8) & 0xFFFFFFFF, $l1);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f2496($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0.0;
$l2 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
do {
$t0 = $l0; if ($t0 + 8 > $__hbN) __oob($t0);
$l3 = unpack('e', $__hbM, $t0)[1];
$t1 = __ltu64(((unpack('q', pack('e', $l3))[1]) << (1 & 63)), -9007199254740992);
if ($t1) { break 1; }
$t2 = ($l3 != $l3);
if ($t2) { break 2; }
do {
$t3 = ($l3 == (INF));
if ($t3) { break 1; }
f2874($l1, 1105410, 7);
break 4;
} while (false);
f2874($l1, 1105417, 6);
break 3;
} while (false);
f1768(($l2 + 8) & 0xFFFFFFFF, ($l2 + 23) & 0xFFFFFFFF, $l3);
$t4 = $l2 + 8; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = $l2 + 12; if ($t5 + 4 > $__hbN) __oob($t5);
f2874($l1, unpack('V', $__hbM, $t4)[1], unpack('V', $__hbM, $t5)[1]);
break 2;
} while (false);
f2874($l1, 1100478, 4);
} while (false);
$__hbG0 = ($l2 + 48) & 0xFFFFFFFF;
}

function f2497($l0, $l1) {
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
f2498(unpack('V', $__hbM, $t5)[1], ($l2 + 8) & 0xFFFFFFFF);
$t6 = $l0 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
f1801(unpack('V', $__hbM, $t6)[1], ($l2 + 8) & 0xFFFFFFFF);
$t7 = $l2 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
f1779(unpack('V', $__hbM, $t7)[1], 93);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f2498($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$t0 = $l0 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = ((unpack('V', $__hbM, $t0)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t1 = $l0; if ($t1 + 4 > $__hbN) __oob($t1);
$l0 = unpack('V', $__hbM, $t1)[1];
do {
while (true) {
$t2 = ($l2 === 0);
if ($t2) { break 2; }
f2529($l1, $l0);
$l2 = ($l2 + 4294967288) & 0xFFFFFFFF;
$l0 = ($l0 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
}

function f2499($l0, $l1) {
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
f2500(unpack('V', $__hbM, $t5)[1], ($l2 + 8) & 0xFFFFFFFF);
$t6 = $l0 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
f1803(unpack('V', $__hbM, $t6)[1], ($l2 + 8) & 0xFFFFFFFF);
$t7 = $l2 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
f1779(unpack('V', $__hbM, $t7)[1], 93);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f2500($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$t0 = $l0 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = ((unpack('V', $__hbM, $t0)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t1 = $l0; if ($t1 + 4 > $__hbN) __oob($t1);
$l0 = unpack('V', $__hbM, $t1)[1];
do {
while (true) {
$t2 = ($l2 === 0);
if ($t2) { break 2; }
f2530($l1, $l0);
$l2 = ($l2 + 4294967288) & 0xFFFFFFFF;
$l0 = ($l0 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
}

function f2501($l0, $l1) {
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
f2502(unpack('V', $__hbM, $t5)[1], ($l2 + 8) & 0xFFFFFFFF);
$t6 = $l0 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
f1801(unpack('V', $__hbM, $t6)[1], ($l2 + 8) & 0xFFFFFFFF);
$t7 = $l2 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
f1779(unpack('V', $__hbM, $t7)[1], 93);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f2502($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$t0 = $l0 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = ((unpack('V', $__hbM, $t0)[1]) << (5 & 31)) & 0xFFFFFFFF;
$t1 = $l0; if ($t1 + 4 > $__hbN) __oob($t1);
$l0 = unpack('V', $__hbM, $t1)[1];
do {
while (true) {
$t2 = ($l2 === 0);
if ($t2) { break 2; }
f2531($l1, $l0);
$l2 = ($l2 + 4294967264) & 0xFFFFFFFF;
$l0 = ($l0 + 32) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
}

function f2503($l0, $l1) {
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
f2504(unpack('V', $__hbM, $t5)[1], ($l2 + 8) & 0xFFFFFFFF);
$t6 = $l0 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
f1803(unpack('V', $__hbM, $t6)[1], ($l2 + 8) & 0xFFFFFFFF);
$t7 = $l2 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
f1779(unpack('V', $__hbM, $t7)[1], 93);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f2504($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$t0 = $l0 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = ((unpack('V', $__hbM, $t0)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t1 = $l0; if ($t1 + 4 > $__hbN) __oob($t1);
$l0 = unpack('V', $__hbM, $t1)[1];
do {
while (true) {
$t2 = ($l2 === 0);
if ($t2) { break 2; }
f2534($l1, $l0);
$l2 = ($l2 + 4294967288) & 0xFFFFFFFF;
$l0 = ($l0 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
}

function f2505($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$t0 = $l0 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = __mul32((unpack('V', $__hbM, $t0)[1]), 52);
$t1 = $l0; if ($t1 + 4 > $__hbN) __oob($t1);
$l0 = unpack('V', $__hbM, $t1)[1];
do {
while (true) {
$t2 = ($l2 === 0);
if ($t2) { break 2; }
f2528($l1, $l0);
$l2 = ($l2 + 4294967244) & 0xFFFFFFFF;
$l0 = ($l0 + 52) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
}

function f2506($l0, $l1) {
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
f2505(unpack('V', $__hbM, $t5)[1], ($l2 + 8) & 0xFFFFFFFF);
$t6 = $l0 + 4; if ($t6 + 4 > $__hbN) __oob($t6);
f2507(unpack('V', $__hbM, $t6)[1], ($l2 + 8) & 0xFFFFFFFF);
$t7 = $l2 + 8; if ($t7 + 4 > $__hbN) __oob($t7);
f1779(unpack('V', $__hbM, $t7)[1], 93);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f2507($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$t0 = $l0 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = ((unpack('V', $__hbM, $t0)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t1 = $l0; if ($t1 + 4 > $__hbN) __oob($t1);
$l0 = unpack('V', $__hbM, $t1)[1];
do {
while (true) {
$t2 = ($l2 === 0);
if ($t2) { break 2; }
f1905($l1, $l0);
$l2 = ($l2 + 4294967288) & 0xFFFFFFFF;
$l0 = ($l0 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
}

function f2508($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
do {
$t0 = $l0; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ((ord($__hbM[$t0])) !== 1);
if ($t1) { break 1; }
$t2 = $l2 + 20; $t3 = 1; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l2 + 16; $t5 = 1100303; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l2 + 12; $t7 = 2; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l2 + 8; $t9 = 1105440; if ($t8 + 4 > $__hbN) __oob($t8);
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
break 2;
} while (false);
$t24 = $l2 + 20; $t25 = 1; if ($t24 + 4 > $__hbN) __oob($t24);
$__hbM[$t24] = chr($t25 & 255); $__hbM[$t24 + 1] = chr(($t25 >> 8) & 255); $__hbM[$t24 + 2] = chr(($t25 >> 16) & 255); $__hbM[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l2 + 16; $t27 = 1100303; if ($t26 + 4 > $__hbN) __oob($t26);
$__hbM[$t26] = chr($t27 & 255); $__hbM[$t26 + 1] = chr(($t27 >> 8) & 255); $__hbM[$t26 + 2] = chr(($t27 >> 16) & 255); $__hbM[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l2 + 12; $t29 = 2; if ($t28 + 4 > $__hbN) __oob($t28);
$__hbM[$t28] = chr($t29 & 255); $__hbM[$t28 + 1] = chr(($t29 >> 8) & 255); $__hbM[$t28 + 2] = chr(($t29 >> 16) & 255); $__hbM[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l2 + 8; $t31 = 1105438; if ($t30 + 4 > $__hbN) __oob($t30);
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
} while (false);
$__hbG0 = ($l2 + 48) & 0xFFFFFFFF;
}

