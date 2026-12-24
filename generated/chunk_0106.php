<?php
namespace AstroPHP\Internal\Generated;
function f2949($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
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
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l4 === 0);
if ($t1) { break 1; }
$t2 = ($l2 === 0);
if ($t2) { break 10; }
$t3 = $l0; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l5 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l5 !== 4294967295);
if ($t4) { break 6; }
$l6 = 0;
$l5 = ($l4 + $l2) & 0xFFFFFFFF;
$t5 = (__s32($l5) < __s32(0));
if ($t5) { break 4; }
$t6 = $l0 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l7 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l5;
if ($t7) { break 2; }
$l8 = 1;
break 3;
} while (false);
do {
$t8 = $l0; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l4 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = (__s32($l4) < __s32(1));
if ($t9) { break 1; }
$t10 = $l0 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
f139(unpack('V', $__astroPHP_M, $t10)[1], $l4, 1);
} while (false);
$t11 = $l0 + 4; $t12 = $l1; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0; $t14 = 4294967295; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
break 8;
} while (false);
f142();
$l6 = 1;
$t15 = f138($l5, 1);
$l8 = $t15;
$t16 = ($l8 === 0);
if ($t16) { break 2; }
} while (false);
$l6 = 0;
$t17 = $l3 + 12; $t18 = 0; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l3 + 8; $t20 = $l8; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l3 + 4; $t22 = $l5; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
do {
$t23 = ($l4 <= $l5);
if ($t23) { break 1; }
f2936(($l3 + 4) & 0xFFFFFFFF, 0, $l4);
$t24 = $l3 + 8; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l8 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = $l3 + 12; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l6 = unpack('V', $__astroPHP_M, $t25)[1];
} while (false);
do {
$t26 = ($l4 === 0);
if ($t26) { break 1; }
__copy($__astroPHP_M, ($l8 + $l6) & 0xFFFFFFFF, $l7, $l4);
} while (false);
$l4 = ($l6 + $l4) & 0xFFFFFFFF;
$t27 = $l0 + 8; $t28 = $l4; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l3 + 4; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
$l9 = unpack('P', $__astroPHP_M, $t29)[1];
$t30 = $l0; $t31 = $l9; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
__st64($__astroPHP_M, $t30, $t31);
$t32 = $l3 + 12; $t33 = $l4; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$l5 = ($l9 & 0xFFFFFFFF);
$t34 = ($l5 === 4294967295);
if ($t34) { break 2; }
break 3;
} while (false);
f2937($l6, $l5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t35 = $l4;
if ($t35) { break 1; }
$t36 = $l0; $t37 = 4294967296; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
__st64($__astroPHP_M, $t36, $t37);
$l5 = 0;
$l4 = 0;
break 2;
} while (false);
$t38 = $l0 + 4; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l8 = unpack('V', $__astroPHP_M, $t38)[1];
f142();
$t39 = f138($l4, 1);
$l5 = $t39;
$t40 = ($l5 === 0);
if ($t40) { break 2; }
do {
$t41 = ($l4 === 0);
if ($t41) { break 1; }
__copy($__astroPHP_M, $l5, $l8, $l4);
} while (false);
$t42 = $l0 + 4; $t43 = $l5; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l0; $t45 = $l4; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$l5 = $l4;
$t46 = ($l4 === 4294967295);
if ($t46) { break 3; }
} while (false);
do {
$t47 = ($l2 <= (($l5 - $l4) & 0xFFFFFFFF));
if ($t47) { break 1; }
f2936($l0, $l4, $l2);
$t48 = $l0 + 8; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l4 = unpack('V', $__astroPHP_M, $t48)[1];
} while (false);
do {
$t49 = ($l2 === 0);
if ($t49) { break 1; }
$t50 = $l0 + 4; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
__copy($__astroPHP_M, ((unpack('V', $__astroPHP_M, $t50)[1]) + $l4) & 0xFFFFFFFF, $l1, $l2);
} while (false);
$l2 = ($l4 + $l2) & 0xFFFFFFFF;
break 3;
} while (false);
f2937(1, $l4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2953(1138040, 40, 1138080);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t51 = $l0 + 8; $t52 = $l2; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroPHP_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroPHP_M[$t51 + 3] = chr(($t52 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2950($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
f2982($l0, $l2, $l3, unpack('V', $__astroPHP_M, $t0)[1], unpack('V', $__astroPHP_M, $t1)[1]);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2951($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f2956($l0, 1138164, $l1, $l2);
return $t0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2952($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l8 = 0;
$l9 = 0;
$l8 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l8;
$t0 = $l8 + 4; $t1 = $l2; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l8; $t3 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l8 + 12; $t5 = $l4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l8 + 8; $t7 = $l3; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$l2 = $l0 & 255;
$t8 = $l2 + 1159632; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$t9 = $l8 + 20; $t10 = ord($__astroPHP_M[$t8]); if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1159620; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = $l8 + 16; $t13 = unpack('V', $__astroPHP_M, $t11)[1]; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
do {
$t14 = ($l5 === 0);
if ($t14) { break 1; }
$t15 = $l8 + 28; $t16 = $l6; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l8 + 24; $t18 = $l5; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$l9 = 158 << (32 & 63);
$t19 = $l8 + 56; $t20 = $l9 | ((($l8 + 8) & 0xFFFFFFFF)); if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
$t21 = $l8 + 48; $t22 = $l9 | $l8; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
__st64($__astroPHP_M, $t21, $t22);
$t23 = $l8 + 40; $t24 = (159 << (32 & 63)) | ((($l8 + 24) & 0xFFFFFFFF)); if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
$t25 = $l8 + 32; $t26 = (160 << (32 & 63)) | ((($l8 + 16) & 0xFFFFFFFF)); if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
f2957(1049132, ($l8 + 32) & 0xFFFFFFFF, $l7);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = 158 << (32 & 63);
$t27 = $l8 + 48; $t28 = $l9 | ((($l8 + 8) & 0xFFFFFFFF)); if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
__st64($__astroPHP_M, $t27, $t28);
$t29 = $l8 + 40; $t30 = $l9 | $l8; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
__st64($__astroPHP_M, $t29, $t30);
$t31 = $l8 + 32; $t32 = (160 << (32 & 63)) | ((($l8 + 16) & 0xFFFFFFFF)); if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
__st64($__astroPHP_M, $t31, $t32);
f2957(1049077, ($l8 + 32) & 0xFFFFFFFF, $l7);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2953($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
f2957($l0, (($l1 << (1 & 31)) & 0xFFFFFFFF) | 1, $l2);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2954($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l0 + 8; $t1 = 2047; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
__st64($__astroPHP_M, $t0, $t1);
$l7 = 0;
$t2 = $l0; $t3 = 0; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$l4 = 0;
do {
do {
$t4 = ($l1 < -342);
if ($t4) { break 1; }
$t5 = ($l2 === 0);
if ($t5) { break 1; }
$t6 = ($l1 > 308);
if ($t6) { break 2; }
$l7 = 0;
$l5 = ($l1 & 0xFFFFFFFF);
$l6 = ($l5 << (4 & 31)) & 0xFFFFFFFF;
$t7 = (($l6 + 1154264) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$l8 = __clz64($l2);
$l9 = $l2 << ($l8 & 63);
f3028(($l3 + 16) & 0xFFFFFFFF, unpack('P', $__astroPHP_M, $t7)[1], 0, $l9, 0);
$t8 = $l3 + 16; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l10 = unpack('P', $__astroPHP_M, $t8)[1];
do {
$t9 = $l3 + 24; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l2 = unpack('P', $__astroPHP_M, $t9)[1];
$t10 = (($l2 & 511) !== 511);
if ($t10) { break 1; }
$t11 = (((($l6 + 1148792) & 0xFFFFFFFF) + 5480) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
f3028($l3, unpack('P', $__astroPHP_M, $t11)[1], 0, $l9, 0);
$t12 = $l3 + 8; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$l9 = unpack('P', $__astroPHP_M, $t12)[1];
$l10 = __add64($l9, $l10);
$l2 = __add64((((int)(__ltu64($l10, $l9)))), $l2);
} while (false);
do {
$t13 = __ltu64((__add64($l1, 27)), 83);
if ($t13) { break 1; }
$t14 = ($l10 !== -1);
if ($t14) { break 1; }
$l4 = 4294967295;
break 2;
} while (false);
$l11 = __shru64($l2, 63);
$l12 = __add64($l11, 9);
$l9 = __shru64($l2, $l12);
do {
$l5 = (((((((__s32((__mul32($l5, 217706))) >> (16 & 31)) & 0xFFFFFFFF) - (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF) + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 63) & 0xFFFFFFFF;
$t15 = (__s32($l5) < __s32(4294966274));
if ($t15) { break 1; }
$l1 = (__ltu64((__add64($l1, 4)), 28)) ? ((__ltu64($l10, 2)) ? (((($l9 & 3) === 1)) ? (((($l9 << ($l12 & 63)) === $l2)) ? ($l9 & 72057594037927932) : $l9) : $l9) : $l9) : $l9;
$l1 = __add64(($l1 & 1), $l1);
$l6 = (int)(__ltu64(18014398509481983, $l1));
$l4 = ((($l6) ? 1024 : 1023) + $l5) & 0xFFFFFFFF;
$t16 = ($l4 > 2046);
if ($t16) { break 3; }
$l7 = ($l6) ? 0 : ((__shru64($l1, 1)) & 9218868437227405311);
break 2;
} while (false);
$t17 = ($l5 < 4294966211);
if ($t17) { break 1; }
$l1 = __shru64($l9, (((4294966274 - $l5) & 0xFFFFFFFF)));
$l1 = __add64(($l1 & 1), $l1);
$l4 = (int)(__ltu64(9007199254740991, $l1));
$l7 = __shru64($l1, 1);
} while (false);
$t18 = $l0 + 8; $t19 = $l4; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l0; $t21 = $l7; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__st64($__astroPHP_M, $t20, $t21);
} while (false);
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2955($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = f2979($l1, unpack('V', $__astroPHP_M, $t0)[1], unpack('V', $__astroPHP_M, $t1)[1]);
return $t2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2956($l0, $l1, $l2, $l3) {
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
$l4 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
do {
do {
do {
$t0 = $l3 & 1;
if ($t0) { break 1; }
$t1 = $l2; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l5 = ord($__astroPHP_M[$t1]);
$t2 = $l5;
if ($t2) { break 2; }
$l5 = 0;
break 3;
} while (false);
$t3 = $l1 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
global $__astroPHP_T;
$t4 = ($__astroPHP_T[unpack('V', $__astroPHP_M, $t3)[1]])($l0, $l2, $l3 >> (1 & 31));
$l5 = $t4;
break 2;
} while (false);
$t5 = $l1 + 12; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l6 = unpack('V', $__astroPHP_M, $t5)[1];
$l7 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = ($l2 + 1) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
$t6 = (__s32((__s8_32($l5 & 255))) > __s32(4294967295));
if ($t6) { break 1; }
$l9 = $l5 & 255;
$t7 = ($l9 === 128);
if ($t7) { break 2; }
$t8 = ($l9 !== 192);
if ($t8) { break 4; }
$t9 = $l4 + 4; $t10 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l4; $t12 = $l0; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l4 + 8; $t14 = 1610612768; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$l5 = ($l3 + (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t15 = $l5; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = $l5 + 4; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
global $__astroPHP_T;
$t17 = ($__astroPHP_T[unpack('V', $__astroPHP_M, $t16)[1]])(unpack('V', $__astroPHP_M, $t15)[1], $l4);
$t18 = ($t17 === 0);
if ($t18) { break 3; }
$l5 = 1;
break 7;
} while (false);
do {
$l5 = $l5 & 255;
global $__astroPHP_T;
$t19 = ($__astroPHP_T[$l6])($l0, $l8, $l5);
$t20 = $t19;
if ($t20) { break 1; }
$l2 = ($l8 + $l5) & 0xFFFFFFFF;
break 5;
} while (false);
$l5 = 1;
break 6;
} while (false);
do {
$l5 = ($l2 + 3) & 0xFFFFFFFF;
$t21 = $l2 + 1; if ($t21 < 0 || $t21 + 2 > $__astroPHP_N) __oob($t21);
$l2 = (ord($__astroPHP_M[$t21]) | (ord($__astroPHP_M[$t21 + 1]) << 8));
global $__astroPHP_T;
$t22 = ($__astroPHP_T[$l6])($l0, $l5, $l2);
$t23 = $t22;
if ($t23) { break 1; }
$l2 = ($l5 + $l2) & 0xFFFFFFFF;
break 4;
} while (false);
$l5 = 1;
break 5;
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l2 = $l8;
break 2;
} while (false);
$l10 = 1610612768;
do {
$t24 = (($l5 & 1) === 0);
if ($t24) { break 1; }
$l8 = ($l2 + 5) & 0xFFFFFFFF;
$t25 = $l2 + 1; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l10 = unpack('V', $__astroPHP_M, $t25)[1];
} while (false);
$l9 = 0;
do {
do {
$t26 = $l5 & 2;
if ($t26) { break 1; }
$l11 = 0;
$l2 = $l8;
break 2;
} while (false);
$l2 = ($l8 + 2) & 0xFFFFFFFF;
$t27 = $l8; if ($t27 < 0 || $t27 + 2 > $__astroPHP_N) __oob($t27);
$l11 = (ord($__astroPHP_M[$t27]) | (ord($__astroPHP_M[$t27 + 1]) << 8));
} while (false);
do {
do {
$t28 = $l5 & 4;
if ($t28) { break 1; }
$l8 = $l2;
break 2;
} while (false);
$l8 = ($l2 + 2) & 0xFFFFFFFF;
$t29 = $l2; if ($t29 < 0 || $t29 + 2 > $__astroPHP_N) __oob($t29);
$l9 = (ord($__astroPHP_M[$t29]) | (ord($__astroPHP_M[$t29 + 1]) << 8));
} while (false);
do {
do {
$t30 = $l5 & 8;
if ($t30) { break 1; }
$l2 = $l8;
break 2;
} while (false);
$l2 = ($l8 + 2) & 0xFFFFFFFF;
$t31 = $l8; if ($t31 < 0 || $t31 + 2 > $__astroPHP_N) __oob($t31);
$l7 = (ord($__astroPHP_M[$t31]) | (ord($__astroPHP_M[$t31 + 1]) << 8));
} while (false);
do {
$t32 = (($l5 & 16) === 0);
if ($t32) { break 1; }
$t33 = (($l3 + ((($l11 & 65535) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4; if ($t33 < 0 || $t33 + 2 > $__astroPHP_N) __oob($t33);
$l11 = (ord($__astroPHP_M[$t33]) | (ord($__astroPHP_M[$t33 + 1]) << 8));
} while (false);
do {
$t34 = (($l5 & 32) === 0);
if ($t34) { break 1; }
$t35 = (($l3 + ((($l9 & 65535) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4; if ($t35 < 0 || $t35 + 2 > $__astroPHP_N) __oob($t35);
$l9 = (ord($__astroPHP_M[$t35]) | (ord($__astroPHP_M[$t35 + 1]) << 8));
} while (false);
$t36 = $l4 + 14; $t37 = $l9; if ($t36 < 0 || $t36 + 2 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255);
$t38 = $l4 + 12; $t39 = $l11; if ($t38 < 0 || $t38 + 2 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255);
$t40 = $l4 + 8; $t41 = $l10; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l4 + 4; $t43 = $l1; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l4; $t45 = $l0; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
do {
$l5 = ($l3 + (($l7 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t46 = $l5; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$t47 = $l5 + 4; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
global $__astroPHP_T;
$t48 = ($__astroPHP_T[unpack('V', $__astroPHP_M, $t47)[1]])(unpack('V', $__astroPHP_M, $t46)[1], $l4);
$t49 = ($t48 === 0);
if ($t49) { break 1; }
$l5 = 1;
break 4;
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
} while (false);
$t50 = $l2; if ($t50 < 0 || $t50 + 1 > $__astroPHP_N) __oob($t50);
$l5 = ord($__astroPHP_M[$t50]);
$t51 = $l5;
if ($t51) { continue 1; }
break;
}
$l5 = 0;
} while (false);
$__astroPHP_G0 = ($l4 + 16) & 0xFFFFFFFF;
return $l5;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2957($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l3 + 16; $t1 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 12; $t3 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l3 + 28; $t5 = 1; if ($t4 < 0 || $t4 + 2 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255);
$t6 = $l3 + 24; $t7 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l3 + 20; $t9 = ($l3 + 12) & 0xFFFFFFFF; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
f2912(($l3 + 20) & 0xFFFFFFFF);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2958($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
do {
do {
do {
$t0 = ($l0 > $l2);
if ($t0) { break 1; }
$t1 = ($l1 > $l2);
if ($t1) { break 2; }
$l5 = 7 << (32 & 63);
$t2 = ($l0 <= $l1);
if ($t2) { break 3; }
$t3 = $l4 + 8; $t4 = $l0; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l4 + 12; $t6 = $l1; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 24; $t8 = $l5 | ((($l4 + 12) & 0xFFFFFFFF)); if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
__st64($__astroPHP_M, $t7, $t8);
$t9 = $l4 + 16; $t10 = $l5 | ((($l4 + 8) & 0xFFFFFFFF)); if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
__st64($__astroPHP_M, $t9, $t10);
f2957(1048614, ($l4 + 16) & 0xFFFFFFFF, $l3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t11 = $l4 + 8; $t12 = $l0; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l4 + 12; $t14 = $l2; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$l5 = 7 << (32 & 63);
$t15 = $l4 + 24; $t16 = $l5 | ((($l4 + 12) & 0xFFFFFFFF)); if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
__st64($__astroPHP_M, $t15, $t16);
$t17 = $l4 + 16; $t18 = $l5 | ((($l4 + 8) & 0xFFFFFFFF)); if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
__st64($__astroPHP_M, $t17, $t18);
f2957(1048911, ($l4 + 16) & 0xFFFFFFFF, $l3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t19 = $l4 + 8; $t20 = $l1; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l4 + 12; $t22 = $l2; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$l5 = 7 << (32 & 63);
$t23 = $l4 + 24; $t24 = $l5 | ((($l4 + 12) & 0xFFFFFFFF)); if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
$t25 = $l4 + 16; $t26 = $l5 | ((($l4 + 8) & 0xFFFFFFFF)); if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
f2957(1048968, ($l4 + 16) & 0xFFFFFFFF, $l3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t27 = $l4 + 8; $t28 = $l1; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l4 + 12; $t30 = $l2; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l4 + 24; $t32 = $l5 | ((($l4 + 12) & 0xFFFFFFFF)); if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
__st64($__astroPHP_M, $t31, $t32);
$t33 = $l4 + 16; $t34 = $l5 | ((($l4 + 8) & 0xFFFFFFFF)); if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
__st64($__astroPHP_M, $t33, $t34);
f2957(1048968, ($l4 + 16) & 0xFFFFFFFF, $l3);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2959($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$l3 = ($l2 + 4294967289) & 0xFFFFFFFF;
$l4 = (($l3 > $l2)) ? 0 : $l3;
$l5 = (((($l1 + 3) & 0xFFFFFFFF) & 4294967292) - $l1) & 0xFFFFFFFF;
$l3 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
do {
$t1 = (($l1 + $l3) & 0xFFFFFFFF); if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l6 = ord($__astroPHP_M[$t1]);
$l7 = __s8_32($l6 & 255);
$t2 = (__s32($l7) < __s32(0));
if ($t2) { break 1; }
$t3 = (($l5 - $l3) & 0xFFFFFFFF) & 3;
if ($t3) { break 2; }
$t4 = ($l3 >= $l4);
if ($t4) { break 3; }
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = ($l1 + $l3) & 0xFFFFFFFF;
$t5 = (($l6 + 4) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l6; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ((unpack('V', $__astroPHP_M, $t5)[1]) | (unpack('V', $__astroPHP_M, $t6)[1])) & 2155905152;
if ($t7) { break 4; }
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$t8 = ($l3 < $l4);
if ($t8) { continue 1; }
break 4;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = 1103806595072;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t9 = $l6 + 1143514; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$t10 = ((ord($__astroPHP_M[$t9])) + 4294967294) & 0xFFFFFFFF;
if ($t10 === 0) { break 1; } elseif ($t10 === 1) { break 2; } elseif ($t10 === 2) { break 3; } else { break 8; }
} while (false);
$l6 = ($l3 + 1) & 0xFFFFFFFF;
$t11 = ($l6 < $l2);
if ($t11) { break 3; }
$l9 = 0;
break 7;
} while (false);
$l8 = ($l3 + 1) & 0xFFFFFFFF;
$t12 = ($l8 < $l2);
if ($t12) { break 3; }
$l9 = 0;
break 6;
} while (false);
$l8 = ($l3 + 1) & 0xFFFFFFFF;
$t13 = ($l8 < $l2);
if ($t13) { break 3; }
$l9 = 0;
break 5;
} while (false);
$t14 = (($l1 + $l6) & 0xFFFFFFFF); if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$t15 = (__s32((__s8_32(ord($__astroPHP_M[$t14])))) > __s32(4294967231));
if ($t15) { break 4; }
break 5;
} while (false);
$t16 = (($l1 + $l8) & 0xFFFFFFFF); if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$l8 = __s8_32(ord($__astroPHP_M[$t16]));
do {
do {
do {
$t17 = ($l6 + 4294967072) & 0xFFFFFFFF;
if ($t17 === 0) { break 1; } elseif ($t17 === 1) { break 3; } elseif ($t17 === 2) { break 3; } elseif ($t17 === 3) { break 3; } elseif ($t17 === 4) { break 3; } elseif ($t17 === 5) { break 3; } elseif ($t17 === 6) { break 3; } elseif ($t17 === 7) { break 3; } elseif ($t17 === 8) { break 3; } elseif ($t17 === 9) { break 3; } elseif ($t17 === 10) { break 3; } elseif ($t17 === 11) { break 3; } elseif ($t17 === 12) { break 3; } elseif ($t17 === 13) { break 2; } else { break 3; }
} while (false);
$t18 = (($l8 & 4294967264) === 4294967200);
if ($t18) { break 4; }
break 5;
} while (false);
$t19 = (__s32($l8) > __s32(4294967199));
if ($t19) { break 4; }
break 3;
} while (false);
do {
$t20 = (((($l7 + 31) & 0xFFFFFFFF) & 255) < 12);
if ($t20) { break 1; }
$t21 = (($l7 & 4294967294) !== 4294967278);
if ($t21) { break 4; }
$t22 = (__s32($l8) < __s32(4294967232));
if ($t22) { break 3; }
break 4;
} while (false);
$t23 = (__s32($l8) < __s32(4294967232));
if ($t23) { break 2; }
break 3;
} while (false);
$t24 = (($l1 + $l8) & 0xFFFFFFFF); if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$l8 = __s8_32(ord($__astroPHP_M[$t24]));
do {
do {
do {
do {
$t25 = ($l6 + 4294967056) & 0xFFFFFFFF;
if ($t25 === 0) { break 2; } elseif ($t25 === 1) { break 1; } elseif ($t25 === 2) { break 1; } elseif ($t25 === 3) { break 1; } elseif ($t25 === 4) { break 3; } else { break 1; }
} while (false);
$t26 = (((($l7 + 15) & 0xFFFFFFFF) & 255) > 2);
if ($t26) { break 5; }
$t27 = (__s32($l8) < __s32(4294967232));
if ($t27) { break 3; }
break 5;
} while (false);
$t28 = (((($l8 + 112) & 0xFFFFFFFF) & 255) < 48);
if ($t28) { break 2; }
break 4;
} while (false);
$t29 = (__s32($l8) > __s32(4294967183));
if ($t29) { break 3; }
} while (false);
do {
$l6 = ($l3 + 2) & 0xFFFFFFFF;
$t30 = ($l6 < $l2);
if ($t30) { break 1; }
$l9 = 0;
break 3;
} while (false);
do {
$t31 = (($l1 + $l6) & 0xFFFFFFFF); if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$t32 = (__s32((__s8_32(ord($__astroPHP_M[$t31])))) <= __s32(4294967231));
if ($t32) { break 1; }
$l9 = 2203318222848;
break 3;
} while (false);
$l9 = 0;
$l6 = ($l3 + 3) & 0xFFFFFFFF;
$t33 = ($l6 >= $l2);
if ($t33) { break 2; }
$t34 = (($l1 + $l6) & 0xFFFFFFFF); if ($t34 < 0 || $t34 + 1 > $__astroPHP_N) __oob($t34);
$t35 = (__s32((__s8_32(ord($__astroPHP_M[$t34])))) < __s32(4294967232));
if ($t35) { break 3; }
$l9 = 3302829850624;
break 2;
} while (false);
$l9 = 0;
$l6 = ($l3 + 2) & 0xFFFFFFFF;
$t36 = ($l6 >= $l2);
if ($t36) { break 1; }
$t37 = (($l1 + $l6) & 0xFFFFFFFF); if ($t37 < 0 || $t37 + 1 > $__astroPHP_N) __oob($t37);
$t38 = (__s32((__s8_32(ord($__astroPHP_M[$t37])))) <= __s32(4294967231));
if ($t38) { break 2; }
$l9 = 2203318222848;
} while (false);
$t39 = $l0 + 4; $t40 = $l9 | $l3; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
__st64($__astroPHP_M, $t39, $t40);
$t41 = $l0; $t42 = 1; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
return;
} while (false);
$l3 = ($l6 + 1) & 0xFFFFFFFF;
break 3;
} while (false);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
break 2;
} while (false);
$t43 = ($l3 >= $l2);
if ($t43) { break 1; }
while (true) {
\AstroPHP\Internal\Budget::tick();
$t44 = (($l1 + $l3) & 0xFFFFFFFF); if ($t44 < 0 || $t44 + 1 > $__astroPHP_N) __oob($t44);
$t45 = (__s32((__s8_32(ord($__astroPHP_M[$t44])))) < __s32(0));
if ($t45) { break 2; }
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t46 = ($l2 !== $l3);
if ($t46) { continue 1; }
break 4;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t47 = ($l3 < $l2);
if ($t47) { continue 1; }
break;
}
} while (false);
$t48 = $l0 + 8; $t49 = $l2; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l0 + 4; $t51 = $l1; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l0; $t53 = 0; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2960($l0) {
\AstroPHP\Internal\Budget::enter();
try {
$l1 = 0;
$l1 = 1;
do {
do {
$t0 = ($l0 < 888);
if ($t0) { break 1; }
$t1 = ($l0 < 262142);
if ($t1) { break 2; }
$t2 = ($l0 === 917505);
if ($t2) { break 1; }
$t3 = ((($l0 + 4294049760) & 0xFFFFFFFF) < 96);
if ($t3) { break 1; }
$t4 = ((($l0 + 4294049536) & 0xFFFFFFFF) < 240);
if ($t4) { break 1; }
$t5 = ((($l0 + 4293984256) & 0xFFFFFFFF) < 65534);
if ($t5) { break 1; }
$l1 = (int)(((($l0 + 4293918720) & 0xFFFFFFFF) < 65534));
} while (false);
$s0 = $l1;
return $s0;
} while (false);
$t6 = f2961($l0);
return $t6 ^ 1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2961($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l1 = 0;
$l2 = (($l0 < 111356)) ? 0 : 30;
$t0 = $l2;
$l2 = ($l2 + 15) & 0xFFFFFFFF;
$t1 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1145080; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = (($l0 < ((unpack('V', $__astroPHP_M, $t1)[1]) & 2097151))) ? $t0 : $l2;
$t2 = $l2;
$l2 = ($l2 + 7) & 0xFFFFFFFF;
$t3 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1145080; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l2 = (($l0 < ((unpack('V', $__astroPHP_M, $t3)[1]) & 2097151))) ? $t2 : $l2;
$t4 = $l2;
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$t5 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1145080; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l2 = (($l0 < ((unpack('V', $__astroPHP_M, $t5)[1]) & 2097151))) ? $t4 : $l2;
$t6 = $l2;
$l2 = ($l2 + 2) & 0xFFFFFFFF;
$t7 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1145080; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l2 = (($l0 < ((unpack('V', $__astroPHP_M, $t7)[1]) & 2097151))) ? $t6 : $l2;
$t8 = $l2;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t9 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1145080; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l2 = (($l0 < ((unpack('V', $__astroPHP_M, $t9)[1]) & 2097151))) ? $t8 : $l2;
$t10 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1145080; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l3 = ((unpack('V', $__astroPHP_M, $t10)[1]) << (11 & 31)) & 0xFFFFFFFF;
$l4 = ($l0 << (11 & 31)) & 0xFFFFFFFF;
$l3 = (((((int)(($l3 === $l4))) + ((int)(($l3 < $l4)))) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF;
$l2 = ($l3 << (2 & 31)) & 0xFFFFFFFF;
$l5 = ($l2 + 1145080) & 0xFFFFFFFF;
$t11 = $l2 + 1145080; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l2 = (unpack('V', $__astroPHP_M, $t11)[1]) >> (21 & 31);
$l4 = 1461;
do {
do {
$t12 = ($l3 > 58);
if ($t12) { break 1; }
$t13 = $l5 + 4; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l4 = (unpack('V', $__astroPHP_M, $t13)[1]) >> (21 & 31);
$t14 = ($l3 === 0);
if ($t14) { break 2; }
} while (false);
$t15 = (($l5 + 4294967292) & 0xFFFFFFFF); if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l1 = (unpack('V', $__astroPHP_M, $t15)[1]) & 2097151;
} while (false);
do {
$t16 = ((($l4 + ($l2 ^ 4294967295)) & 0xFFFFFFFF) === 0);
if ($t16) { break 1; }
$l3 = ($l0 - $l1) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l0 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t17 = (($l2 + 1138569) & 0xFFFFFFFF); if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$l0 = ($l0 + (ord($__astroPHP_M[$t17]))) & 0xFFFFFFFF;
$t18 = ($l0 > $l3);
if ($t18) { break 2; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t19 = ($l4 !== $l2);
if ($t19) { continue 1; }
break;
}
} while (false);
return $l2 & 1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2962($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l4 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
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
$t0 = $l1;
if ($t0 === 0) { break 7; } elseif ($t0 === 1) { break 2; } elseif ($t0 === 2) { break 2; } elseif ($t0 === 3) { break 2; } elseif ($t0 === 4) { break 2; } elseif ($t0 === 5) { break 2; } elseif ($t0 === 6) { break 2; } elseif ($t0 === 7) { break 2; } elseif ($t0 === 8) { break 2; } elseif ($t0 === 9) { break 5; } elseif ($t0 === 10) { break 4; } elseif ($t0 === 11) { break 2; } elseif ($t0 === 12) { break 2; } elseif ($t0 === 13) { break 6; } elseif ($t0 === 14) { break 2; } elseif ($t0 === 15) { break 2; } elseif ($t0 === 16) { break 2; } elseif ($t0 === 17) { break 2; } elseif ($t0 === 18) { break 2; } elseif ($t0 === 19) { break 2; } elseif ($t0 === 20) { break 2; } elseif ($t0 === 21) { break 2; } elseif ($t0 === 22) { break 2; } elseif ($t0 === 23) { break 2; } elseif ($t0 === 24) { break 2; } elseif ($t0 === 25) { break 2; } elseif ($t0 === 26) { break 2; } elseif ($t0 === 27) { break 2; } elseif ($t0 === 28) { break 2; } elseif ($t0 === 29) { break 2; } elseif ($t0 === 30) { break 2; } elseif ($t0 === 31) { break 2; } elseif ($t0 === 32) { break 2; } elseif ($t0 === 33) { break 2; } elseif ($t0 === 34) { break 9; } elseif ($t0 === 35) { break 2; } elseif ($t0 === 36) { break 2; } elseif ($t0 === 37) { break 2; } elseif ($t0 === 38) { break 2; } elseif ($t0 === 39) { break 8; } else { break 1; }
} while (false);
$t1 = ($l1 === 92);
if ($t1) { break 2; }
} while (false);
$t2 = ((($l1 + 4294967264) & 0xFFFFFFFF) < 95);
if ($t2) { break 12; }
$t3 = (($l1 & 2097150) === 65438);
if ($t3) { break 12; }
$t4 = ($l1 < 32);
if ($t4) { break 11; }
$t5 = ((($l1 + 4294967169) & 0xFFFFFFFF) < 33);
if ($t5) { break 11; }
$t6 = ((($l1 + 4294909952) & 0xFFFFFFFF) < 6400);
if ($t6) { break 11; }
$t7 = ((($l1 + 4293984256) & 0xFFFFFFFF) < 65534);
if ($t7) { break 11; }
$t8 = ($l1 === 32);
if ($t8) { break 11; }
$t9 = ((($l1 + 4293918720) & 0xFFFFFFFF) < 65534);
if ($t9) { break 11; }
$t10 = ($l1 < 133);
if ($t10) { break 10; }
$t11 = f2963($l1);
$t12 = $t11;
if ($t12) { break 11; }
$t13 = ($l1 < 768);
if ($t13) { break 8; }
$t14 = f2964($l1);
$t15 = ($t14 === 0);
if ($t15) { break 9; }
break 11;
} while (false);
$t16 = $l0 + 2; $t17 = 0; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$t18 = $l0; $t19 = 23644; if ($t18 < 0 || $t18 + 2 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255);
break 13;
} while (false);
$t20 = $l0 + 2; $t21 = 0; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__st64($__astroPHP_M, $t20, $t21);
$t22 = $l0; $t23 = 28252; if ($t22 < 0 || $t22 + 2 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255);
break 12;
} while (false);
$t24 = $l0 + 2; $t25 = 0; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
$t26 = $l0; $t27 = 29788; if ($t26 < 0 || $t26 + 2 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255);
break 11;
} while (false);
$t28 = $l0 + 2; $t29 = 0; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
__st64($__astroPHP_M, $t28, $t29);
$t30 = $l0; $t31 = 29276; if ($t30 < 0 || $t30 + 2 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255);
break 10;
} while (false);
$t32 = $l0 + 2; $t33 = 0; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
__st64($__astroPHP_M, $t32, $t33);
$t34 = $l0; $t35 = 12380; if ($t34 < 0 || $t34 + 2 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255);
break 9;
} while (false);
$t36 = ($l2 === 0);
if ($t36) { break 6; }
$t37 = $l0 + 2; $t38 = 0; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
__st64($__astroPHP_M, $t37, $t38);
$t39 = $l0; $t40 = 10076; if ($t39 < 0 || $t39 + 2 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255);
break 8;
} while (false);
$t41 = $l3;
if ($t41) { break 6; }
break 5;
} while (false);
$t42 = ($l1 < 173);
if ($t42) { break 2; }
} while (false);
$t43 = f2965($l1);
$t44 = $t43;
if ($t44) { break 2; }
$t45 = f2966($l1);
$t46 = $t45;
if ($t46) { break 2; }
} while (false);
$t47 = f2960($l1);
$t48 = $t47;
if ($t48) { break 2; }
} while (false);
$t49 = $l4 + 8; $t50 = 0; if ($t49 < 0 || $t49 + 1 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255);
$t51 = $l4 + 6; $t52 = 0; if ($t51 < 0 || $t51 + 2 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255);
$t53 = ($l1 >> (20 & 31)) + 1142216; if ($t53 < 0 || $t53 + 1 > $__astroPHP_N) __oob($t53);
$t54 = $l4 + 9; $t55 = ord($__astroPHP_M[$t53]); if ($t54 < 0 || $t54 + 1 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255);
$t56 = (($l1 >> (4 & 31)) & 15) + 1142216; if ($t56 < 0 || $t56 + 1 > $__astroPHP_N) __oob($t56);
$t57 = $l4 + 13; $t58 = ord($__astroPHP_M[$t56]); if ($t57 < 0 || $t57 + 1 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255);
$t59 = (($l1 >> (8 & 31)) & 15) + 1142216; if ($t59 < 0 || $t59 + 1 > $__astroPHP_N) __oob($t59);
$t60 = $l4 + 12; $t61 = ord($__astroPHP_M[$t59]); if ($t60 < 0 || $t60 + 1 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255);
$t62 = (($l1 >> (12 & 31)) & 15) + 1142216; if ($t62 < 0 || $t62 + 1 > $__astroPHP_N) __oob($t62);
$t63 = $l4 + 11; $t64 = ord($__astroPHP_M[$t62]); if ($t63 < 0 || $t63 + 1 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255);
$t65 = (($l1 >> (16 & 31)) & 15) + 1142216; if ($t65 < 0 || $t65 + 1 > $__astroPHP_N) __oob($t65);
$t66 = $l4 + 10; $t67 = ord($__astroPHP_M[$t65]); if ($t66 < 0 || $t66 + 1 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255);
$l3 = (__clz32(($l1 | 1))) >> (2 & 31);
$l2 = ((($l4 + 6) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF;
$t68 = $l2; $t69 = 123; if ($t68 < 0 || $t68 + 1 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255);
$t70 = (($l2 + 4294967295) & 0xFFFFFFFF); $t71 = 117; if ($t70 < 0 || $t70 + 1 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255);
$l3 = ($l3 + 4294967294) & 0xFFFFFFFF;
$t72 = (((($l4 + 6) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF); $t73 = 92; if ($t72 < 0 || $t72 + 1 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255);
$t74 = $l4 + 6; if ($t74 < 0 || $t74 + 8 > $__astroPHP_N) __oob($t74);
$t75 = $l0; $t76 = unpack('P', $__astroPHP_M, $t74)[1]; if ($t75 < 0 || $t75 + 8 > $__astroPHP_N) __oob($t75);
__st64($__astroPHP_M, $t75, $t76);
$t77 = $l4 + 15; $t78 = 125; if ($t77 < 0 || $t77 + 1 > $__astroPHP_N) __oob($t77);
$__astroPHP_M[$t77] = chr($t78 & 255);
$t79 = ($l1 & 15) + 1142216; if ($t79 < 0 || $t79 + 1 > $__astroPHP_N) __oob($t79);
$t80 = $l4 + 14; $t81 = ord($__astroPHP_M[$t79]); if ($t80 < 0 || $t80 + 1 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255);
$t82 = $l4 + 14; if ($t82 < 0 || $t82 + 2 > $__astroPHP_N) __oob($t82);
$t83 = $l0 + 8; $t84 = (ord($__astroPHP_M[$t82]) | (ord($__astroPHP_M[$t82 + 1]) << 8)); if ($t83 < 0 || $t83 + 2 > $__astroPHP_N) __oob($t83);
$__astroPHP_M[$t83] = chr($t84 & 255); $__astroPHP_M[$t83 + 1] = chr(($t84 >> 8) & 255);
$l1 = 10;
break 4;
} while (false);
$t85 = $l0; $t86 = $l1; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$__astroPHP_M[$t85] = chr($t86 & 255); $__astroPHP_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroPHP_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroPHP_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$l1 = 129;
$l3 = 128;
break 3;
} while (false);
$t87 = $l0 + 2; $t88 = 0; if ($t87 < 0 || $t87 + 8 > $__astroPHP_N) __oob($t87);
__st64($__astroPHP_M, $t87, $t88);
$t89 = $l0; $t90 = 8796; if ($t89 < 0 || $t89 + 2 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255); $__astroPHP_M[$t89 + 1] = chr(($t90 >> 8) & 255);
} while (false);
$l1 = 2;
$l3 = 0;
} while (false);
$t91 = $l0 + 13; $t92 = $l1; if ($t91 < 0 || $t91 + 1 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255);
$t93 = $l0 + 12; $t94 = $l3; if ($t93 < 0 || $t93 + 1 > $__astroPHP_N) __oob($t93);
$__astroPHP_M[$t93] = chr($t94 & 255);
$__astroPHP_G0 = ($l4 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2963($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l1 = 0;
do {
do {
do {
do {
do {
$l2 = $l0 >> (8 & 31);
$t0 = ($l2 + 4294967274) & 0xFFFFFFFF;
if ($t0 === 0) { break 1; } elseif ($t0 === 1) { break 5; } elseif ($t0 === 2) { break 5; } elseif ($t0 === 3) { break 5; } elseif ($t0 === 4) { break 5; } elseif ($t0 === 5) { break 5; } elseif ($t0 === 6) { break 5; } elseif ($t0 === 7) { break 5; } elseif ($t0 === 8) { break 5; } elseif ($t0 === 9) { break 5; } elseif ($t0 === 10) { break 4; } elseif ($t0 === 11) { break 5; } elseif ($t0 === 12) { break 5; } elseif ($t0 === 13) { break 5; } elseif ($t0 === 14) { break 5; } elseif ($t0 === 15) { break 5; } elseif ($t0 === 16) { break 5; } elseif ($t0 === 17) { break 5; } elseif ($t0 === 18) { break 5; } elseif ($t0 === 19) { break 5; } elseif ($t0 === 20) { break 5; } elseif ($t0 === 21) { break 5; } elseif ($t0 === 22) { break 5; } elseif ($t0 === 23) { break 5; } elseif ($t0 === 24) { break 5; } elseif ($t0 === 25) { break 5; } elseif ($t0 === 26) { break 2; } else { break 3; }
} while (false);
$l1 = (int)(($l0 === 5760));
break 4;
} while (false);
$l1 = (int)(($l0 === 12288));
break 3;
} while (false);
$t1 = $l2;
if ($t1) { break 2; }
$t2 = ($l0 & 255) + 1138313; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l1 = ord($__astroPHP_M[$t2]);
break 2;
} while (false);
$t3 = ($l0 & 255) + 1138313; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l1 = ((ord($__astroPHP_M[$t3])) & 2) >> (1 & 31);
} while (false);
return $l1 & 1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2964($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l1 = 0;
$l2 = (($l0 < 69291)) ? 0 : 16;
$t0 = $l2;
$l2 = $l2 | 8;
$t1 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1145464; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = (($l0 < ((unpack('V', $__astroPHP_M, $t1)[1]) & 2097151))) ? $t0 : $l2;
$t2 = $l2;
$l2 = $l2 | 4;
$t3 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1145464; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l2 = (($l0 < ((unpack('V', $__astroPHP_M, $t3)[1]) & 2097151))) ? $t2 : $l2;
$t4 = $l2;
$l2 = $l2 | 2;
$t5 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1145464; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l2 = (($l0 < ((unpack('V', $__astroPHP_M, $t5)[1]) & 2097151))) ? $t4 : $l2;
$t6 = $l2;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t7 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1145464; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l2 = (($l0 < ((unpack('V', $__astroPHP_M, $t7)[1]) & 2097151))) ? $t6 : $l2;
$t8 = $l2;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t9 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1145464; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l2 = (($l0 < ((unpack('V', $__astroPHP_M, $t9)[1]) & 2097151))) ? $t8 : $l2;
$t10 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1145464; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l3 = ((unpack('V', $__astroPHP_M, $t10)[1]) << (11 & 31)) & 0xFFFFFFFF;
$l4 = ($l0 << (11 & 31)) & 0xFFFFFFFF;
$l3 = (((((int)(($l3 === $l4))) + ((int)(($l3 < $l4)))) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF;
$l2 = ($l3 << (2 & 31)) & 0xFFFFFFFF;
$l5 = ($l2 + 1145464) & 0xFFFFFFFF;
$t11 = $l2 + 1145464; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l2 = (unpack('V', $__astroPHP_M, $t11)[1]) >> (21 & 31);
$l4 = 779;
do {
do {
$t12 = ($l3 > 31);
if ($t12) { break 1; }
$t13 = $l5 + 4; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l4 = (unpack('V', $__astroPHP_M, $t13)[1]) >> (21 & 31);
$t14 = ($l3 === 0);
if ($t14) { break 2; }
} while (false);
$t15 = (($l5 + 4294967292) & 0xFFFFFFFF); if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l1 = (unpack('V', $__astroPHP_M, $t15)[1]) & 2097151;
} while (false);
do {
$t16 = ((($l4 + ($l2 ^ 4294967295)) & 0xFFFFFFFF) === 0);
if ($t16) { break 1; }
$l3 = ($l0 - $l1) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l0 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t17 = (($l2 + 1140957) & 0xFFFFFFFF); if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$l0 = ($l0 + (ord($__astroPHP_M[$t17]))) & 0xFFFFFFFF;
$t18 = ($l0 > $l3);
if ($t18) { break 2; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t19 = ($l4 !== $l2);
if ($t19) { continue 1; }
break;
}
} while (false);
return $l2 & 1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2965($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l1 = 0;
$l2 = (($l0 < 65024)) ? 0 : 6;
$t0 = $l2;
$l2 = ($l2 + 3) & 0xFFFFFFFF;
$t1 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1145596; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = (($l0 < ((unpack('V', $__astroPHP_M, $t1)[1]) & 2097151))) ? $t0 : $l2;
$t2 = $l2;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t3 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1145596; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l2 = (($l0 < ((unpack('V', $__astroPHP_M, $t3)[1]) & 2097151))) ? $t2 : $l2;
$t4 = $l2;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t5 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1145596; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l2 = (($l0 < ((unpack('V', $__astroPHP_M, $t5)[1]) & 2097151))) ? $t4 : $l2;
$t6 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1145596; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l3 = ((unpack('V', $__astroPHP_M, $t6)[1]) << (11 & 31)) & 0xFFFFFFFF;
$l4 = ($l0 << (11 & 31)) & 0xFFFFFFFF;
$l3 = (((((int)(($l3 === $l4))) + ((int)(($l3 < $l4)))) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF;
$l2 = ($l3 << (2 & 31)) & 0xFFFFFFFF;
$l5 = ($l2 + 1145596) & 0xFFFFFFFF;
$t7 = $l2 + 1145596; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l2 = (unpack('V', $__astroPHP_M, $t7)[1]) >> (21 & 31);
$l4 = 35;
do {
do {
$t8 = ($l3 > 10);
if ($t8) { break 1; }
$t9 = $l5 + 4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l4 = (unpack('V', $__astroPHP_M, $t9)[1]) >> (21 & 31);
$t10 = ($l3 === 0);
if ($t10) { break 2; }
} while (false);
$t11 = (($l5 + 4294967292) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l1 = (unpack('V', $__astroPHP_M, $t11)[1]) & 2097151;
} while (false);
do {
$t12 = ((($l4 + ($l2 ^ 4294967295)) & 0xFFFFFFFF) === 0);
if ($t12) { break 1; }
$l3 = ($l0 - $l1) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l0 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t13 = (($l2 + 1141736) & 0xFFFFFFFF); if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$l0 = ($l0 + (ord($__astroPHP_M[$t13]))) & 0xFFFFFFFF;
$t14 = ($l0 > $l3);
if ($t14) { break 2; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t15 = ($l4 !== $l2);
if ($t15) { continue 1; }
break;
}
} while (false);
return $l2 & 1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2966($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l1 = 0;
$l2 = (($l0 < 69821)) ? 0 : 5;
$t0 = $l2;
$l2 = ($l2 + 3) & 0xFFFFFFFF;
$t1 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1145644; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = (($l0 < ((unpack('V', $__astroPHP_M, $t1)[1]) & 2097151))) ? $t0 : $l2;
$t2 = $l2;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t3 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1145644; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l2 = (($l0 < ((unpack('V', $__astroPHP_M, $t3)[1]) & 2097151))) ? $t2 : $l2;
$t4 = $l2;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t5 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1145644; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l2 = (($l0 < ((unpack('V', $__astroPHP_M, $t5)[1]) & 2097151))) ? $t4 : $l2;
$t6 = (($l2 << (2 & 31)) & 0xFFFFFFFF) + 1145644; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l3 = ((unpack('V', $__astroPHP_M, $t6)[1]) << (11 & 31)) & 0xFFFFFFFF;
$l4 = ($l0 << (11 & 31)) & 0xFFFFFFFF;
$l3 = (((((int)(($l3 === $l4))) + ((int)(($l3 < $l4)))) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF;
$l2 = ($l3 << (2 & 31)) & 0xFFFFFFFF;
$l5 = ($l2 + 1145644) & 0xFFFFFFFF;
$t7 = $l2 + 1145644; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l2 = (unpack('V', $__astroPHP_M, $t7)[1]) >> (21 & 31);
$l4 = 43;
do {
do {
$t8 = ($l3 > 9);
if ($t8) { break 1; }
$t9 = $l5 + 4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l4 = (unpack('V', $__astroPHP_M, $t9)[1]) >> (21 & 31);
$t10 = ($l3 === 0);
if ($t10) { break 2; }
} while (false);
$t11 = (($l5 + 4294967292) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l1 = (unpack('V', $__astroPHP_M, $t11)[1]) & 2097151;
} while (false);
do {
$t12 = ((($l4 + ($l2 ^ 4294967295)) & 0xFFFFFFFF) === 0);
if ($t12) { break 1; }
$l3 = ($l0 - $l1) & 0xFFFFFFFF;
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l0 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t13 = (($l2 + 1141771) & 0xFFFFFFFF); if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$l0 = ($l0 + (ord($__astroPHP_M[$t13]))) & 0xFFFFFFFF;
$t14 = ($l0 > $l3);
if ($t14) { break 2; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t15 = ($l4 !== $l2);
if ($t15) { continue 1; }
break;
}
} while (false);
return $l2 & 1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2967($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l3 + 12; $t1 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 8; $t3 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$l4 = 7 << (32 & 63);
$t4 = $l3 + 24; $t5 = $l4 | ((($l3 + 8) & 0xFFFFFFFF)); if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
__st64($__astroPHP_M, $t4, $t5);
$t6 = $l3 + 16; $t7 = $l4 | ((($l3 + 12) & 0xFFFFFFFF)); if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
__st64($__astroPHP_M, $t6, $t7);
f2957(1048693, ($l3 + 16) & 0xFFFFFFFF, $l2);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2968($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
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
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t3 = $l9 & 1;
if ($t3) { break 2; }
do {
do {
$t4 = ($l2 < $l8);
if ($t4) { break 1; }
while (true) {
\AstroPHP\Internal\Budget::tick();
$l9 = ($l1 + $l8) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
$l10 = ($l2 - $l8) & 0xFFFFFFFF;
$t5 = ($l10 > 7);
if ($t5) { break 1; }
$t6 = ($l2 !== $l8);
if ($t6) { break 2; }
$l8 = $l2;
break 8;
} while (false);
$l0 = (($l9 + 3) & 0xFFFFFFFF) & 4294967292;
$t7 = ($l0 === $l9);
if ($t7) { break 2; }
$l0 = ($l0 - $l9) & 0xFFFFFFFF;
$l11 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t8 = (($l9 + $l11) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$t9 = ((ord($__astroPHP_M[$t8])) === 10);
if ($t9) { break 6; }
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$t10 = ($l0 !== $l11);
if ($t10) { continue 1; }
break;
}
$l12 = ($l10 + 4294967288) & 0xFFFFFFFF;
$t11 = ($l0 > $l12);
if ($t11) { break 4; }
break 3;
} while (false);
$l11 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t12 = (($l9 + $l11) & 0xFFFFFFFF); if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$t13 = ((ord($__astroPHP_M[$t12])) === 10);
if ($t13) { break 5; }
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$t14 = ($l10 !== $l11);
if ($t14) { continue 1; }
break;
}
$l8 = $l2;
break 6;
} while (false);
$l12 = ($l10 + 4294967288) & 0xFFFFFFFF;
$l0 = 0;
} while (false);
while (true) {
\AstroPHP\Internal\Budget::tick();
$l11 = ($l9 + $l0) & 0xFFFFFFFF;
$t15 = $l11; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l13 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = (($l11 + 4) & 0xFFFFFFFF); if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l11 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = ((((((16843008 - ($l13 ^ 168430090)) & 0xFFFFFFFF) | $l13) & (((16843008 - ($l11 ^ 168430090)) & 0xFFFFFFFF) | $l11)) & 2155905152) !== 2155905152);
if ($t17) { break 2; }
$l0 = ($l0 + 8) & 0xFFFFFFFF;
$t18 = ($l0 <= $l12);
if ($t18) { continue 1; }
break;
}
} while (false);
do {
$t19 = ($l10 !== $l0);
if ($t19) { break 1; }
$l8 = $l2;
break 4;
} while (false);
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$t20 = (($l9 + $l0) & 0xFFFFFFFF); if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$t21 = ((ord($__astroPHP_M[$t20])) !== 10);
if ($t21) { break 1; }
$l11 = $l0;
break 3;
} while (false);
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$t22 = ($l10 !== $l0);
if ($t22) { continue 1; }
break;
}
$l8 = $l2;
break 3;
} while (false);
$l0 = ($l11 + $l8) & 0xFFFFFFFF;
$l8 = ($l0 + 1) & 0xFFFFFFFF;
do {
$t23 = ($l0 >= $l2);
if ($t23) { break 1; }
$t24 = (($l9 + $l11) & 0xFFFFFFFF); if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$t25 = ((ord($__astroPHP_M[$t24])) !== 10);
if ($t25) { break 1; }
$l9 = 0;
$l10 = $l8;
$l0 = $l8;
break 4;
} while (false);
$t26 = ($l8 <= $l2);
if ($t26) { continue 1; }
break;
}
} while (false);
$t27 = ($l2 === $l7);
if ($t27) { break 3; }
$l9 = 1;
$l10 = $l7;
$l0 = $l2;
} while (false);
do {
do {
$t28 = $l5; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$t29 = ((ord($__astroPHP_M[$t28])) === 0);
if ($t29) { break 1; }
$t30 = $l3 + 12; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
global $__astroPHP_T;
$t31 = ($__astroPHP_T[unpack('V', $__astroPHP_M, $t30)[1]])($l4, 1159302, 4);
$t32 = $t31;
if ($t32) { break 2; }
} while (false);
$l13 = ($l0 - $l7) & 0xFFFFFFFF;
$l11 = 0;
do {
$t33 = ($l0 === $l7);
if ($t33) { break 1; }
$t34 = (((($l1 + $l0) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF); if ($t34 < 0 || $t34 + 1 > $__astroPHP_N) __oob($t34);
$l11 = (int)(((ord($__astroPHP_M[$t34])) === 10));
} while (false);
$l0 = ($l1 + $l7) & 0xFFFFFFFF;
$t35 = $l5; $t36 = $l11; if ($t35 < 0 || $t35 + 1 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255);
$l7 = $l10;
$t37 = $l3 + 12; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
global $__astroPHP_T;
$t38 = ($__astroPHP_T[unpack('V', $__astroPHP_M, $t37)[1]])($l4, $l0, $l13);
$t39 = ($t38 === 0);
if ($t39) { continue 2; }
} while (false);
break;
}
$l6 = 1;
} while (false);
return $l6;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

