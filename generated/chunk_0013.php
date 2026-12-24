<?php
namespace AstroPHP\Internal\Generated;
function f409($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l14 = 0;
$l15 = 0;
do {
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l14 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l14 + 16; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l15 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l15 < 48);
if ($t2) { break 1; }
$l15 = (($l15 + 4294967248) & 0xFFFFFFFF) & 4294967292;
$t3 = $l14; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ($l15 < (unpack('V', $__astroPHP_M, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l14 + 16; $t6 = $l15; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l0, 4, 48);
$l15 = $t7;
$t8 = $l15;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l15 + 4; $t10 = $l2; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l15; $t12 = $l1; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l15 + 46; $t14 = $l13; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255);
$t15 = $l15 + 45; $t16 = $l12; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255);
$t17 = $l15 + 44; $t18 = $l11; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255);
$t19 = $l15 + 43; $t20 = $l10; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255);
$t21 = $l15 + 42; $t22 = $l9; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255);
$t23 = $l15 + 41; $t24 = $l8; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255);
$t25 = $l15 + 40; $t26 = $l3; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255);
$t27 = $l15 + 36; $t28 = 4294967295; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l15 + 32; $t30 = $l7; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l15 + 28; $t32 = $l6; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l15 + 24; $t34 = $l5; if ($t33 < 0 || $t33 + 1 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255);
$t35 = $l4; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
$t36 = $l15 + 8; $t37 = unpack('P', $__astroPHP_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
__st64($__astroPHP_M, $t36, $t37);
$t38 = $l4 + 8; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
$t39 = $l15 + 16; $t40 = unpack('P', $__astroPHP_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
__st64($__astroPHP_M, $t39, $t40);
return $l15;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f410($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l4 = 0;
$l5 = 0;
do {
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l4 + 16; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l5 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l5 < 28);
if ($t2) { break 1; }
$l5 = (($l5 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t3 = $l4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ($l5 < (unpack('V', $__astroPHP_M, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l4 + 16; $t6 = $l5; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l0, 4, 28);
$l5 = $t7;
$t8 = $l5;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l5 + 4; $t10 = $l2; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l5; $t12 = $l1; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l5 + 20; $t14 = 4294967295; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$t15 = $l3; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$t16 = $l5 + 8; $t17 = unpack('P', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$t18 = $l3 + 8; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l5 + 16; $t20 = unpack('V', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
return $l5;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f411($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l7 = 0;
$l8 = 0;
do {
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l7 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l7 + 16; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l8 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l8 < 40);
if ($t2) { break 1; }
$l8 = (($l8 + 4294967256) & 0xFFFFFFFF) & 4294967292;
$t3 = $l7; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ($l8 < (unpack('V', $__astroPHP_M, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l7 + 16; $t6 = $l8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l0, 4, 40);
$l8 = $t7;
$t8 = $l8;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l8 + 16; $t10 = $l5; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l8 + 12; $t12 = $l4; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l8 + 8; $t14 = $l3; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255);
$t15 = $l8 + 4; $t16 = $l2; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l8; $t18 = $l1; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l8 + 36; $t20 = 4294967295; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l6; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$t22 = $l8 + 20; $t23 = unpack('P', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
$t24 = $l6 + 8; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$t25 = $l8 + 28; $t26 = unpack('P', $__astroPHP_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
return $l8;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f412($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$t0 = f413($l3, $l4);
$l5 = $t0;
do {
do {
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l6 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l6 + 16; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l7 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l7 < 28);
if ($t3) { break 1; }
$l7 = (($l7 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t4 = $l6; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ($l7 < (unpack('V', $__astroPHP_M, $t4)[1]));
if ($t5) { break 1; }
$t6 = $l6 + 16; $t7 = $l7; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
break 2;
} while (false);
$t8 = f2853($l0, 4, 28);
$l7 = $t8;
$t9 = $l7;
if ($t9) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t10 = $l7 + 20; $t11 = 4294967295; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l7 + 16; $t13 = $l5; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l7 + 12; $t15 = $l4; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l7 + 8; $t17 = $l3; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l7 + 4; $t19 = $l2; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l7; $t21 = $l1; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
return $l7;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f413($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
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
$t10 = (($l0 + ($l1 >> (1 & 31))) & 0xFFFFFFFF); if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$t11 = $l0; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$t12 = (((($l0 + $l1) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF); if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$l1 = ((((ord($__astroPHP_M[$t10])) << (8 & 31)) & 0xFFFFFFFF) | (((ord($__astroPHP_M[$t11])) << (16 & 31)) & 0xFFFFFFFF)) | (ord($__astroPHP_M[$t12]));
$l4 = __mul64((($l1 ^ 2246822507)), (($l1 ^ 2654435769)));
$s0 = (((__shru64($l4, 32)) ^ $l4) & 0xFFFFFFFF);
return $s0;
} while (false);
$t13 = f1406($l0, $l1, 0);
$l2 = $t13;
$t14 = f1406($l0, $l1, ($l1 + 4294967292) & 0xFFFFFFFF);
$l4 = __mul64((($t14 ^ 2246822507)), (($l2 ^ 2654435769)));
return (((__shru64($l4, 32)) ^ $l4) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f414($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l8 = 0;
$l9 = 0;
do {
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l8 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l8 + 16; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l9 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l9 < 76);
if ($t2) { break 1; }
$l9 = (($l9 + 4294967220) & 0xFFFFFFFF) & 4294967292;
$t3 = $l8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ($l9 < (unpack('V', $__astroPHP_M, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l8 + 16; $t6 = $l9; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l0, 4, 76);
$l9 = $t7;
$t8 = $l9;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l9 + 12; $t10 = $l4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l9 + 8; $t12 = $l3; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255);
$t13 = $l9 + 4; $t14 = $l2; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l9; $t16 = $l1; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l9 + 72; $t18 = $l7; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255);
$t19 = $l9 + 64; $t20 = -4294967296; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
$t21 = $l5; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$t22 = $l9 + 16; $t23 = unpack('P', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
$t24 = $l5 + 8; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$t25 = $l9 + 24; $t26 = unpack('P', $__astroPHP_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
$t27 = $l6; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
$t28 = $l9 + 32; $t29 = unpack('P', $__astroPHP_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
__st64($__astroPHP_M, $t28, $t29);
$t30 = $l6 + 8; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
$t31 = $l9 + 40; $t32 = unpack('P', $__astroPHP_M, $t30)[1]; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
__st64($__astroPHP_M, $t31, $t32);
$t33 = $l6 + 16; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
$t34 = $l9 + 48; $t35 = unpack('P', $__astroPHP_M, $t33)[1]; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
__st64($__astroPHP_M, $t34, $t35);
$t36 = $l6 + 24; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
$t37 = $l9 + 56; $t38 = unpack('P', $__astroPHP_M, $t36)[1]; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
__st64($__astroPHP_M, $t37, $t38);
return $l9;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f415($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = f334($l1, $l2);
$l5 = $t1;
f416(($l3 + 24) & 0xFFFFFFFF, $l1);
$t2 = $l3 + 28; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l6 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l3 + 24; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l7 = ord($__astroPHP_M[$t3]);
do {
do {
$t4 = $l5;
if ($t4) { break 1; }
$t5 = $l1 + 296; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$t6 = (($l2 & 255) !== ((ord($__astroPHP_M[$t5])) & 255));
if ($t6) { break 2; }
} while (false);
$t7 = $l1 + 544; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
f417(($l3 + 32) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t7)[1], $l7, $l6);
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$t8 = f334($l1, $l2);
$t9 = $t8;
if ($t9) { break 1; }
$t10 = $l1 + 548; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l6 = unpack('V', $__astroPHP_M, $t10)[1];
do {
do {
$l2 = $l2 & 255;
$t11 = ($l2 === 92);
if ($t11) { break 1; }
$t12 = ($l2 === 119);
if ($t12) { break 2; }
f2953(1063889, 40, 1063932);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t13 = $l1 + 544; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
f418(($l3 + 8) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t13)[1], $l4, $l6, ($l3 + 32) & 0xFFFFFFFF);
$l7 = 21;
$t14 = $l3 + 12; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l6 = unpack('V', $__astroPHP_M, $t14)[1];
break 4;
} while (false);
$t15 = $l1 + 544; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
f419(($l3 + 16) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t15)[1], $l4, $l6, ($l3 + 32) & 0xFFFFFFFF);
$l7 = 33;
$t16 = $l3 + 20; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l6 = unpack('V', $__astroPHP_M, $t16)[1];
break 3;
} while (false);
f416($l3, $l1);
$t17 = $l3; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$t18 = $l3 + 4; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
f286(($l3 + 32) & 0xFFFFFFFF, ord($__astroPHP_M[$t17]), unpack('V', $__astroPHP_M, $t18)[1]);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t19 = $l0; $t20 = $l7; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255);
$t21 = $l0 + 4; $t22 = $l6; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$__astroPHP_G0 = ($l3 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f416($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l3 = ord($__astroPHP_M[$t0]);
$t1 = ($l3 + 4294967239) & 0xFFFFFFFF;
if ($t1 === 0) { break 3; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 2; } elseif ($t1 === 3) { break 4; } else { break 1; }
} while (false);
$t2 = ($l3 === 65);
if ($t2) { break 4; }
$t3 = ($l3 === 74);
if ($t3) { break 5; }
} while (false);
$t4 = $l1 + 553; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$l4 = ord($__astroPHP_M[$t4]);
$t5 = $l1 + 553; $t6 = $l4 & 223; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255);
f1204(($l2 + 8) & 0xFFFFFFFF, $l1);
$t7 = $l2 + 12; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l3 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l2 + 8; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$l5 = ord($__astroPHP_M[$t8]);
$t9 = $l1 + 553; $t10 = $l4; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255);
break 5;
} while (false);
f1160(($l2 + 16) & 0xFFFFFFFF, $l1);
$l5 = 20;
$t11 = $l2 + 20; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l3 = unpack('V', $__astroPHP_M, $t11)[1];
break 4;
} while (false);
f1178(($l2 + 24) & 0xFFFFFFFF, $l1, 0);
$l5 = 29;
$t12 = $l2 + 28; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l3 = unpack('V', $__astroPHP_M, $t12)[1];
break 3;
} while (false);
f1178(($l2 + 32) & 0xFFFFFFFF, $l1, 2);
$l5 = 29;
$t13 = $l2 + 36; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l3 = unpack('V', $__astroPHP_M, $t13)[1];
break 2;
} while (false);
f1178(($l2 + 40) & 0xFFFFFFFF, $l1, 1);
$l5 = 29;
$t14 = $l2 + 44; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l3 = unpack('V', $__astroPHP_M, $t14)[1];
} while (false);
$t15 = $l0; $t16 = $l5; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255);
$t17 = $l0 + 4; $t18 = $l3; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f417($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l4 = 0;
$l5 = 0;
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l4 + 16; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l5 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l5 < 8);
if ($t2) { break 1; }
$l5 = (($l5 + 4294967288) & 0xFFFFFFFF) & 4294967292;
$t3 = $l4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ($l5 < (unpack('V', $__astroPHP_M, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l4 + 16; $t6 = $l5; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l1, 4, 8);
$l5 = $t7;
$t8 = $l5;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l5 + 4; $t10 = $l3; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0 + 12; $t12 = $l1; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0 + 4; $t14 = 4294967297; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$t15 = $l0; $t16 = $l5; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l5; $t18 = $l2 & 255; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f418($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l5 = 0;
$l6 = 0;
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l5 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l5 + 16; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l6 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l6 < 28);
if ($t2) { break 1; }
$l6 = (($l6 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t3 = $l5; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ($l6 < (unpack('V', $__astroPHP_M, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l5 + 16; $t6 = $l6; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l1, 4, 28);
$l6 = $t7;
$t8 = $l6;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l6 + 4; $t10 = $l3; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l6; $t12 = $l2; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l6 + 24; $t14 = 4294967295; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$t16 = $l6 + 8; $t17 = unpack('P', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$t18 = $l4 + 8; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$t19 = $l6 + 16; $t20 = unpack('P', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
$t21 = $l0 + 4; $t22 = $l6; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l0; $t24 = 21; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f419($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l5 = 0;
$l6 = 0;
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l5 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l5 + 16; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l6 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l6 < 28);
if ($t2) { break 1; }
$l6 = (($l6 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t3 = $l5; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ($l6 < (unpack('V', $__astroPHP_M, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l5 + 16; $t6 = $l6; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l1, 4, 28);
$l6 = $t7;
$t8 = $l6;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l6 + 4; $t10 = $l3; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l6; $t12 = $l2; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l6 + 24; $t14 = 4294967295; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$t16 = $l6 + 8; $t17 = unpack('P', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$t18 = $l4 + 8; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$t19 = $l6 + 16; $t20 = unpack('P', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
$t21 = $l0 + 4; $t22 = $l6; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l0; $t24 = 33; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f420($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = f334($l1, $l2);
$l5 = $t1;
f421(($l3 + 24) & 0xFFFFFFFF, $l1);
$t2 = $l3 + 28; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l6 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l3 + 24; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l7 = ord($__astroPHP_M[$t3]);
do {
do {
$t4 = $l5;
if ($t4) { break 1; }
$t5 = $l1 + 296; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$t6 = (($l2 & 255) !== ((ord($__astroPHP_M[$t5])) & 255));
if ($t6) { break 2; }
} while (false);
$t7 = $l1 + 544; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
f417(($l3 + 32) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t7)[1], $l7, $l6);
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$t8 = f334($l1, $l2);
$t9 = $t8;
if ($t9) { break 1; }
$t10 = $l1 + 548; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l6 = unpack('V', $__astroPHP_M, $t10)[1];
do {
do {
$l2 = $l2 & 255;
$t11 = ($l2 === 92);
if ($t11) { break 1; }
$t12 = ($l2 === 119);
if ($t12) { break 2; }
f2953(1063889, 40, 1063932);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t13 = $l1 + 544; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
f418(($l3 + 8) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t13)[1], $l4, $l6, ($l3 + 32) & 0xFFFFFFFF);
$l7 = 21;
$t14 = $l3 + 12; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l6 = unpack('V', $__astroPHP_M, $t14)[1];
break 4;
} while (false);
$t15 = $l1 + 544; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
f419(($l3 + 16) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t15)[1], $l4, $l6, ($l3 + 32) & 0xFFFFFFFF);
$l7 = 33;
$t16 = $l3 + 20; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l6 = unpack('V', $__astroPHP_M, $t16)[1];
break 3;
} while (false);
f421($l3, $l1);
$t17 = $l3; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$t18 = $l3 + 4; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
f286(($l3 + 32) & 0xFFFFFFFF, ord($__astroPHP_M[$t17]), unpack('V', $__astroPHP_M, $t18)[1]);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t19 = $l0; $t20 = $l7; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255);
$t21 = $l0 + 4; $t22 = $l6; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$__astroPHP_G0 = ($l3 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f421($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f415(($l2 + 8) & 0xFFFFFFFF, $l1, 92);
$t0 = $l2 + 8; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l1 = ord($__astroPHP_M[$t0]);
$t1 = $l2 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = $l0 + 4; $t3 = unpack('V', $__astroPHP_M, $t1)[1]; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0; $t5 = $l1; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f422($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l4 = 0;
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l3 + 16; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l4 < 12);
if ($t2) { break 1; }
$l4 = (($l4 + 4294967284) & 0xFFFFFFFF) & 4294967292;
$t3 = $l3; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ($l4 < (unpack('V', $__astroPHP_M, $t3)[1]));
if ($t4) { break 1; }
$t5 = $l3 + 16; $t6 = $l4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$t7 = f2853($l1, 4, 12);
$l4 = $t7;
$t8 = $l4;
if ($t8) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t9 = $l0 + 12; $t10 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0 + 4; $t12 = 4294967297; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
__st64($__astroPHP_M, $t11, $t12);
$t13 = $l0; $t14 = $l4; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l2 + 8; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = $l4 + 8; $t17 = unpack('V', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l2; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$t19 = $l4; $t20 = unpack('P', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f423($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
do {
do {
$t0 = $l0 + 544; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l3 + 16; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l0 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l0 < 24);
if ($t3) { break 1; }
$l0 = (($l0 + 4294967272) & 0xFFFFFFFF) & 4294967292;
$t4 = $l3; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ($l0 < (unpack('V', $__astroPHP_M, $t4)[1]));
if ($t5) { break 1; }
$t6 = $l3 + 16; $t7 = $l0; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
break 2;
} while (false);
$t8 = f2853($l2, 4, 24);
$l0 = $t8;
$t9 = $l0;
if ($t9) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t10 = $l1 + 16; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$t11 = $l0 + 16; $t12 = unpack('P', $__astroPHP_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
__st64($__astroPHP_M, $t11, $t12);
$t13 = $l1 + 8; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$t14 = $l0 + 8; $t15 = unpack('P', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$t16 = $l1; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$t17 = $l0; $t18 = unpack('P', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
__st64($__astroPHP_M, $t17, $t18);
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f424($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
do {
do {
$t0 = $l0 + 544; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l3 + 16; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l0 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l0 < 44);
if ($t3) { break 1; }
$l0 = (($l0 + 4294967252) & 0xFFFFFFFF) & 4294967292;
$t4 = $l3; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ($l0 < (unpack('V', $__astroPHP_M, $t4)[1]));
if ($t5) { break 1; }
$t6 = $l3 + 16; $t7 = $l0; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
break 2;
} while (false);
$t8 = f2853($l2, 4, 44);
$l0 = $t8;
$t9 = $l0;
if ($t9) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__copy($__astroPHP_M, $l0, $l1, 44);
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f425($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
do {
do {
$t0 = $l0 + 544; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l3 + 16; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l0 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l0 < 20);
if ($t3) { break 1; }
$l0 = (($l0 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t4 = $l3; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ($l0 < (unpack('V', $__astroPHP_M, $t4)[1]));
if ($t5) { break 1; }
$t6 = $l3 + 16; $t7 = $l0; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
break 2;
} while (false);
$t8 = f2853($l2, 4, 20);
$l0 = $t8;
$t9 = $l0;
if ($t9) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t10 = $l1 + 16; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = $l0 + 16; $t12 = unpack('V', $__astroPHP_M, $t10)[1]; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l1 + 8; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$t14 = $l0 + 8; $t15 = unpack('P', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$t16 = $l1; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$t17 = $l0; $t18 = unpack('P', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
__st64($__astroPHP_M, $t17, $t18);
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f426($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
do {
do {
$t0 = $l0 + 544; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l3 + 16; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l0 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l0 < 28);
if ($t3) { break 1; }
$l0 = (($l0 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t4 = $l3; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ($l0 < (unpack('V', $__astroPHP_M, $t4)[1]));
if ($t5) { break 1; }
$t6 = $l3 + 16; $t7 = $l0; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
break 2;
} while (false);
$t8 = f2853($l2, 4, 28);
$l0 = $t8;
$t9 = $l0;
if ($t9) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t10 = $l1 + 24; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = $l0 + 24; $t12 = unpack('V', $__astroPHP_M, $t10)[1]; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l1 + 16; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$t14 = $l0 + 16; $t15 = unpack('P', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$t16 = $l1 + 8; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$t17 = $l0 + 8; $t18 = unpack('P', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
__st64($__astroPHP_M, $t17, $t18);
$t19 = $l1; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$t20 = $l0; $t21 = unpack('P', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__st64($__astroPHP_M, $t20, $t21);
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f427($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f2621(($l1 + 16) & 0xFFFFFFFF, $l2);
f428($l0, $l1, $t0, $l2);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f428($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l4 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l4 + 52; $t1 = $l3; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 60; $t3 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$l9 = __mul64(((__shru64($l2, 25)) & 127), 72340172838076673);
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l5 = unpack('V', $__astroPHP_M, $t4)[1];
$l3 = $l5 & (($l2 & 0xFFFFFFFF));
$t5 = $l4 + 56; $t6 = ($l4 + 52) & 0xFFFFFFFF; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l1; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l6 = unpack('V', $__astroPHP_M, $t7)[1];
$l7 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t8 = (($l6 + $l3) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l10 = unpack('P', $__astroPHP_M, $t8)[1];
$l2 = $l10 ^ $l9;
$l2 = (($l2 ^ -1) & (__add64($l2, -72340172838076673))) & -9187201950435737472;
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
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
__copy($__astroPHP_M, $l0, ($l4 + 12) & 0xFFFFFFFF, 36);
break 2;
} while (false);
$t12 = ((($l10 & ($l10 << (1 & 63))) & -9187201950435737472) === 0);
if ($t12) { break 2; }
$t13 = $l0 + 32; $t14 = 255; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255);
} while (false);
$__astroPHP_G0 = ($l4 + 64) & 0xFFFFFFFF;
return;
} while (false);
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$l3 = (($l3 + $l7) & 0xFFFFFFFF) & $l5;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f429($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l3 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
f427(($l3 + 12) & 0xFFFFFFFF, $l1, $l2);
do {
do {
$t0 = $l3 + 44; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) === 255);
if ($t1) { break 1; }
$t2 = $l3 + 40; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$t3 = $l0 + 24; $t4 = unpack('P', $__astroPHP_M, $t2)[1]; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
__st64($__astroPHP_M, $t3, $t4);
$t5 = $l3 + 32; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$t6 = $l0 + 16; $t7 = unpack('P', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
__st64($__astroPHP_M, $t6, $t7);
$t8 = $l3 + 24; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$t9 = $l0 + 8; $t10 = unpack('P', $__astroPHP_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
__st64($__astroPHP_M, $t9, $t10);
$t11 = $l3 + 16; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$t12 = $l0; $t13 = unpack('P', $__astroPHP_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
break 2;
} while (false);
$t14 = $l0 + 28; $t15 = 255; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255);
} while (false);
$__astroPHP_G0 = ($l3 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f430($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = f1460();
$t1 = $l1 + 15; $t2 = $t0; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255);
f431($l0, ($l1 + 15) & 0xFFFFFFFF, 1064924, 2);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f431($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l4 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
do {
do {
do {
do {
do {
do {
$t0 = ($l3 === 0);
if ($t0) { break 1; }
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l5 = ord($__astroPHP_M[$t1]);
$t2 = $l2; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l6 = ord($__astroPHP_M[$t2]);
$t3 = $l4 + 16; $t4 = 1; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$l7 = ($l2 + $l3) & 0xFFFFFFFF;
$t5 = $l4 + 12; $t6 = $l7; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 8; $t8 = $l2; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$l1 = 1;
$l8 = 1;
$l9 = $l6;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
$t9 = $l1;
if ($t9) { break 1; }
f2805($l4, ($l4 + 8) & 0xFFFFFFFF);
$t10 = $l4 + 1; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$l10 = ord($__astroPHP_M[$t10]);
$t11 = $l4; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$l11 = ord($__astroPHP_M[$t11]);
break 2;
} while (false);
$t12 = $l4 + 16; $t13 = 0; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l4 + 8; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l11 = unpack('V', $__astroPHP_M, $t14)[1];
$l12 = ($l11 + $l1) & 0xFFFFFFFF;
$t15 = $l4 + 12; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l10 = unpack('V', $__astroPHP_M, $t15)[1];
$l13 = ($l10 - $l11) & 0xFFFFFFFF;
$l11 = (int)(($l1 < $l13));
$t16 = $l4 + 8; $t17 = ($l11) ? (($l12 + 1) & 0xFFFFFFFF) : $l10; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = ($l1 >= $l13);
if ($t18) { break 1; }
$t19 = $l12; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$l10 = ord($__astroPHP_M[$t19]);
} while (false);
do {
$t20 = (($l11 & 1) === 0);
if ($t20) { break 1; }
$l9 = ((($l9 << (1 & 31)) & 0xFFFFFFFF) + ($l10 & 255)) & 0xFFFFFFFF;
$l8 = ($l8 << (1 & 31)) & 0xFFFFFFFF;
$t21 = $l4 + 16; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l1 = unpack('V', $__astroPHP_M, $t21)[1];
continue 2;
} while (false);
break;
}
$l14 = 1;
$t22 = ($l3 === 1);
if ($t22) { break 2; }
$l15 = 0;
$t23 = $l4 + 78; $t24 = 0; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255);
$t25 = $l2 + 1; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$l1 = ord($__astroPHP_M[$t25]);
$t26 = $l4 + 64; $t27 = 1; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255);
do {
do {
$t28 = f1469(($l4 + 79) & 0xFFFFFFFF, $l1);
$t29 = f1469(($l4 + 79) & 0xFFFFFFFF, $l6);
$t30 = (($t28 & 255) < ($t29 & 255));
if ($t30) { break 1; }
$l11 = $l6;
$l6 = $l1;
$l16 = 0;
break 2;
} while (false);
$l14 = 0;
$t31 = $l4 + 64; $t32 = 0; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255);
$l16 = 1;
$t33 = $l4 + 78; $t34 = 1; if ($t33 < 0 || $t33 + 1 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255);
$l11 = $l1;
} while (false);
$l17 = 2;
$l10 = 255;
$l1 = $l2;
$l12 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l18 = $l11;
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
$t35 = (($l12 & 1) === 0);
if ($t35) { break 1; }
$t36 = ($l10 === 0);
if ($t36) { break 4; }
$t37 = ($l1 === $l7);
if ($t37) { break 4; }
$l10 = ($l10 + 4294967295) & 0xFFFFFFFF;
$l13 = $l15;
break 2;
} while (false);
$t38 = ($l10 <= $l17);
if ($t38) { break 3; }
$t39 = ($l17 >= (($l7 - $l1) & 0xFFFFFFFF));
if ($t39) { break 3; }
$l13 = ($l17 + $l15) & 0xFFFFFFFF;
$l1 = ($l1 + $l17) & 0xFFFFFFFF;
$l10 = ($l10 + ($l17 ^ 4294967295)) & 0xFFFFFFFF;
} while (false);
$t40 = $l1; if ($t40 < 0 || $t40 + 1 > $__astroPHP_N) __oob($t40);
$l11 = ord($__astroPHP_M[$t40]);
$l15 = ($l13 + 1) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t41 = f1469(($l4 + 79) & 0xFFFFFFFF, $l11);
$t42 = f1469(($l4 + 79) & 0xFFFFFFFF, $l18);
$t43 = (($t41 & 255) < ($t42 & 255));
if ($t43) { break 3; }
$l17 = 0;
$l12 = 1;
$t44 = (($l11 & 255) === ($l18 & 255));
if ($t44) { continue 1; }
$t45 = f1469(($l4 + 79) & 0xFFFFFFFF, $l11);
$t46 = f1469(($l4 + 79) & 0xFFFFFFFF, $l6);
$t47 = (($t45 & 255) >= ($t46 & 255));
if ($t47) { continue 1; }
$t48 = ($l13 >= 256);
if ($t48) { break 10; }
$t49 = $l4 + 64; $t50 = $l13; if ($t49 < 0 || $t49 + 1 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255);
$l17 = 0;
$l12 = 1;
$l6 = $l11;
$l14 = $l13;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t51 = (($l16 & 255) !== ($l14 & 255));
if ($t51) { break 2; }
f434(1, ($l4 + 78) & 0xFFFFFFFF, ($l4 + 64) & 0xFFFFFFFF, 0, $l4, 1064184);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t52 = $l4 + 64; $t53 = $l16; if ($t52 < 0 || $t52 + 1 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255);
$t54 = ($l13 >= 256);
if ($t54) { break 6; }
$t55 = $l4 + 78; $t56 = $l13; if ($t55 < 0 || $t55 + 1 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255);
$l17 = 0;
$l12 = 1;
$l6 = $l18;
$l14 = $l16;
$l16 = $l13;
continue 2;
} while (false);
break;
}
do {
$t57 = (($l5 & 1) === 0);
if ($t57) { break 1; }
$l1 = $l16 & 255;
$t58 = ($l3 <= $l1);
if ($t58) { break 7; }
do {
do {
do {
$t59 = (($l2 + $l1) & 0xFFFFFFFF); if ($t59 < 0 || $t59 + 1 > $__astroPHP_N) __oob($t59);
$l11 = ord($__astroPHP_M[$t59]);
$t60 = f1469(($l4 + 79) & 0xFFFFFFFF, $l11);
$t61 = (($t60 & 255) > 250);
if ($t61) { break 1; }
$l10 = $l14 & 255;
$t62 = ($l3 > $l10);
if ($t62) { break 2; }
f2967($l10, $l3, 1067372);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t63 = $l4 + 64; $t64 = 0; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
break 2;
} while (false);
$t65 = $l4 + 73; $t66 = $l16; if ($t65 < 0 || $t65 + 1 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255);
$t67 = $l4 + 72; $t68 = $l11; if ($t67 < 0 || $t67 + 1 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255);
$t69 = $l4 + 64; $t70 = 15; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = (($l2 + $l10) & 0xFFFFFFFF); if ($t71 < 0 || $t71 + 1 > $__astroPHP_N) __oob($t71);
$t72 = $l4 + 68; $t73 = ((((ord($__astroPHP_M[$t71])) << (24 & 31)) & 0xFFFFFFFF) | ((($l11 << (16 & 31)) & 0xFFFFFFFF) | (($l10 << (8 & 31)) & 0xFFFFFFFF))) | $l1; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
} while (false);
f435(($l4 + 8) & 0xFFFFFFFF, $l2, $l3, $l9, $l8, ($l4 + 64) & 0xFFFFFFFF);
break 4;
} while (false);
$t74 = $l4 + 64; $t75 = 0; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255); $__astroPHP_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroPHP_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroPHP_M[$t74 + 3] = chr(($t75 >> 24) & 255);
f435(($l4 + 8) & 0xFFFFFFFF, $l2, $l3, $l9, $l8, ($l4 + 64) & 0xFFFFFFFF);
break 3;
} while (false);
$t76 = $l4 + 48; $t77 = 4294967296; if ($t76 < 0 || $t76 + 8 > $__astroPHP_N) __oob($t76);
__st64($__astroPHP_M, $t76, $t77);
$t78 = $l4 + 56; $t79 = 16; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255); $__astroPHP_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroPHP_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroPHP_M[$t78 + 3] = chr(($t79 >> 24) & 255);
break 2;
} while (false);
$t80 = $l4 + 52; $t81 = $l8; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255); $__astroPHP_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroPHP_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroPHP_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l4 + 48; $t83 = $l9; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255); $__astroPHP_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroPHP_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroPHP_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l4 + 8; $t85 = $l6; if ($t84 < 0 || $t84 + 1 > $__astroPHP_N) __oob($t84);
$__astroPHP_M[$t84] = chr($t85 & 255);
$t86 = $l4 + 56; $t87 = 17; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$__astroPHP_M[$t86] = chr($t87 & 255); $__astroPHP_M[$t86 + 1] = chr(($t87 >> 8) & 255); $__astroPHP_M[$t86 + 2] = chr(($t87 >> 16) & 255); $__astroPHP_M[$t86 + 3] = chr(($t87 >> 24) & 255);
} while (false);
$t88 = $l0 + 64; $t89 = $l3; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255); $__astroPHP_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroPHP_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroPHP_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l0 + 60; $t91 = $l2; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$__astroPHP_M[$t90] = chr($t91 & 255); $__astroPHP_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroPHP_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroPHP_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l0 + 56; $t93 = 0; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$__astroPHP_M[$t92] = chr($t93 & 255); $__astroPHP_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroPHP_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroPHP_M[$t92 + 3] = chr(($t93 >> 24) & 255);
__copy($__astroPHP_M, $l0, ($l4 + 8) & 0xFFFFFFFF, 56);
$__astroPHP_G0 = ($l4 + 80) & 0xFFFFFFFF;
return;
} while (false);
$t94 = $l4 + 8; $t95 = 2; if ($t94 < 0 || $t94 + 1 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255);
f2990(1065408, 43, ($l4 + 8) & 0xFFFFFFFF, 1065516, 1064216);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t96 = $l4 + 8; $t97 = 2; if ($t96 < 0 || $t96 + 1 > $__astroPHP_N) __oob($t96);
$__astroPHP_M[$t96] = chr($t97 & 255);
f2990(1065408, 43, ($l4 + 8) & 0xFFFFFFFF, 1065516, 1064200);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2967($l1, $l3, 1063948);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f432($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
$t0 = $l0 + 12; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = unpack('V', $__astroPHP_M, $t0)[1];
if ($t1) { break 1; }
$l0 = 0;
break 2;
} while (false);
$t2 = f2621(($l0 + 16) & 0xFFFFFFFF, $l1);
$l7 = $t2;
$t3 = $l2 + 4; $t4 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l2 + 12; $t6 = $l0; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$l8 = __mul64(((__shru64($l7, 25)) & 127), 72340172838076673);
$t7 = $l0 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l3 = unpack('V', $__astroPHP_M, $t7)[1];
$l4 = $l3 & (($l7 & 0xFFFFFFFF));
$t8 = $l2 + 8; $t9 = ($l2 + 4) & 0xFFFFFFFF; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l1 = unpack('V', $__astroPHP_M, $t10)[1];
$l5 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t11 = (($l1 + $l4) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$l9 = unpack('P', $__astroPHP_M, $t11)[1];
$l7 = $l9 ^ $l8;
$l7 = (($l7 ^ -1) & (__add64($l7, -72340172838076673))) & -9187201950435737472;
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l0 = (int)(($l7 === 0));
$t12 = $l0;
if ($t12) { break 2; }
$l6 = ((((((__ctz64($l7)) & 0xFFFFFFFF)) >> (3 & 31)) + $l4) & 0xFFFFFFFF) & $l3;
$t13 = f433(($l2 + 8) & 0xFFFFFFFF, $l6);
$t14 = $t13;
if ($t14) { break 3; }
$l7 = (__add64($l7, -1)) & $l7;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t15 = ((($l9 & ($l9 << (1 & 63))) & -9187201950435737472) === 0);
if ($t15) { break 2; }
} while (false);
$l0 = ($l0) ? 0 : (((($l0) ? 0 : (($l1 + (__mul32(((0 - $l6) & 0xFFFFFFFF), 12))) & 0xFFFFFFFF)) + 4294967288) & 0xFFFFFFFF);
break 3;
} while (false);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l4 = (($l4 + $l5) & 0xFFFFFFFF) & $l3;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f433($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = (unpack('V', $__astroPHP_M, $t1)[1]); if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = f694(unpack('V', $__astroPHP_M, $t0)[1], ((((unpack('V', $__astroPHP_M, $t2)[1]) + (__mul32(((0 - $l1) & 0xFFFFFFFF), 12))) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF);
return $t3;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f434($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l6 = 0;
$l6 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l6;
$t0 = $l6 + 12; $t1 = $l2; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 8; $t3 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
f2952($l0, ($l6 + 8) & 0xFFFFFFFF, 1064324, ($l6 + 12) & 0xFFFFFFFF, 1064324, $l3, $l4, $l5);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

