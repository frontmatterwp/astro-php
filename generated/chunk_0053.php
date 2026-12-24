<?php
namespace AstroPHP\Internal\Generated;
function f1428($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0.0;
$l2 = ($l0 + $l1) & 0xFFFFFFFF;
$l4 = 0.0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t0 = ($l0 === $l2);
if ($t0) { break 2; }
$t1 = $l0; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l1 = ord($__astroPHP_M[$t1]);
$l3 = ($l0 + 1) & 0xFFFFFFFF;
$l0 = $l3;
$t2 = ($l1 === 95);
if ($t2) { continue 1; }
$t3 = f3027($l4, 2.0, (float)($l1 & 1));
$l4 = $t3;
$l0 = $l3;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l4;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1429($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f539(($l2 + 4) & 0xFFFFFFFF, $l1);
do {
do {
$t0 = $l2 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ((unpack('V', $__astroPHP_M, $t0)[1]) === 0);
if ($t1) { break 1; }
$l1 = 1;
$t2 = $l2 + 12; if ($t2 < 0 || $t2 + 2 > $__astroPHP_N) __oob($t2);
$l3 = (ord($__astroPHP_M[$t2]) | (ord($__astroPHP_M[$t2 + 1]) << 8));
break 2;
} while (false);
do {
$t3 = $l1 + 16; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = ((ord($__astroPHP_M[$t3])) === 0);
if ($t4) { break 1; }
$l1 = 0;
break 2;
} while (false);
$t5 = $l1 + 16; $t6 = 1; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255);
$t7 = $l1 + 14; if ($t7 < 0 || $t7 + 2 > $__astroPHP_N) __oob($t7);
$l3 = (ord($__astroPHP_M[$t7]) | (ord($__astroPHP_M[$t7 + 1]) << 8));
$l1 = (int)(($l3 !== 0));
} while (false);
$t8 = $l0 + 2; $t9 = $l3; if ($t8 < 0 || $t8 + 2 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255);
$t10 = $l0; $t11 = $l1; if ($t10 < 0 || $t10 + 2 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1430($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l0; if ($t0 < 0 || $t0 + 2 > $__astroPHP_N) __oob($t0);
$l0 = (ord($__astroPHP_M[$t0]) | (ord($__astroPHP_M[$t0 + 1]) << 8));
$t1 = $l2 + 24; $t2 = 0; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l2 + 22; $t4 = $l0; if ($t3 < 0 || $t3 + 2 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255);
$t5 = $l2 + 20; $t6 = $l0; if ($t5 < 0 || $t5 + 2 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255);
$t7 = $l2 + 12; $t8 = 17; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
__st64($__astroPHP_M, $t7, $t8);
$t9 = $l2 + 8; $t10 = 1067564; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
f539(($l2 + 36) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF);
$t11 = $l2 + 36; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l0 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = ($l0 === 0);
if ($t12) { break 2; }
$t13 = $l2 + 24; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l3 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = $l2 + 24; $t15 = ($l3 + 1) & 0xFFFFFFFF; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l2 + 40; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l4 = unpack('V', $__astroPHP_M, $t16)[1];
do {
$t17 = ($l3 === 0);
if ($t17) { break 1; }
$t18 = f212($l1, 1087057, 5);
$t19 = $t18;
if ($t19) { break 3; }
} while (false);
f2776(($l2 + 36) & 0xFFFFFFFF, $l0, $l4);
$t20 = $l2 + 32; $t21 = 27; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l2 + 28; $t23 = ($l2 + 36) & 0xFFFFFFFF; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = f212($l1, 1049605, ($l2 + 28) & 0xFFFFFFFF);
$l3 = $t24;
f541(($l2 + 36) & 0xFFFFFFFF);
$t25 = ($l3 === 0);
if ($t25) { continue 1; }
break;
}
} while (false);
$__astroPHP_G0 = ($l2 + 48) & 0xFFFFFFFF;
return (int)(($l0 !== 0));
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1431($l0, $l1, $l2) {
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
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l3 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l3 + 32; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 24; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l2 + 544; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l3 + 36; $t6 = unpack('V', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l1 + 8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l4 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l1 + 12; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l5 = unpack('V', $__astroPHP_M, $t8)[1];
$l6 = ($l4 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t9 = $l3 + 44; $t10 = $l6; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$l7 = ($l2 + 268) & 0xFFFFFFFF;
$l8 = ($l2 + 320) & 0xFFFFFFFF;
$l9 = 0;
$l10 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l9 = ($l9 + 1) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
$t11 = ($l4 === $l6);
if ($t11) { break 1; }
do {
$t12 = $l4; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$l11 = ord($__astroPHP_M[$t12]);
$t13 = ($l11 === 255);
if ($t13) { break 1; }
$t14 = (($l4 + 4) & 0xFFFFFFFF); if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l12 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l11;
if ($t15 === 0) { break 5; } elseif ($t15 === 1) { break 5; } elseif ($t15 === 2) { break 5; } elseif ($t15 === 3) { break 5; } elseif ($t15 === 4) { break 5; } elseif ($t15 === 5) { break 5; } elseif ($t15 === 6) { break 5; } elseif ($t15 === 7) { break 5; } elseif ($t15 === 8) { break 5; } elseif ($t15 === 9) { break 5; } elseif ($t15 === 10) { break 5; } elseif ($t15 === 11) { break 5; } elseif ($t15 === 12) { break 5; } elseif ($t15 === 13) { break 5; } elseif ($t15 === 14) { break 5; } elseif ($t15 === 15) { break 5; } elseif ($t15 === 16) { break 5; } elseif ($t15 === 17) { break 5; } elseif ($t15 === 18) { break 5; } elseif ($t15 === 19) { break 5; } elseif ($t15 === 20) { break 5; } elseif ($t15 === 21) { break 5; } elseif ($t15 === 22) { break 5; } elseif ($t15 === 23) { break 5; } elseif ($t15 === 24) { break 5; } elseif ($t15 === 25) { break 5; } elseif ($t15 === 26) { break 5; } elseif ($t15 === 27) { break 5; } elseif ($t15 === 28) { break 5; } elseif ($t15 === 29) { break 5; } elseif ($t15 === 30) { break 5; } elseif ($t15 === 31) { break 5; } elseif ($t15 === 32) { break 5; } elseif ($t15 === 33) { break 5; } elseif ($t15 === 34) { break 5; } elseif ($t15 === 35) { break 5; } elseif ($t15 === 36) { break 5; } elseif ($t15 === 37) { break 5; } elseif ($t15 === 38) { break 5; } elseif ($t15 === 39) { break 5; } elseif ($t15 === 40) { break 3; } elseif ($t15 === 41) { break 3; } elseif ($t15 === 42) { break 3; } elseif ($t15 === 43) { break 3; } elseif ($t15 === 44) { break 3; } elseif ($t15 === 45) { break 3; } elseif ($t15 === 46) { break 3; } elseif ($t15 === 47) { break 3; } elseif ($t15 === 48) { break 5; } elseif ($t15 === 49) { break 5; } elseif ($t15 === 50) { break 5; } elseif ($t15 === 51) { break 3; } elseif ($t15 === 52) { break 3; } elseif ($t15 === 53) { break 3; } elseif ($t15 === 54) { break 3; } elseif ($t15 === 55) { break 3; } elseif ($t15 === 56) { break 3; } elseif ($t15 === 57) { break 3; } elseif ($t15 === 58) { break 3; } elseif ($t15 === 59) { break 3; } elseif ($t15 === 60) { break 3; } elseif ($t15 === 61) { break 3; } elseif ($t15 === 62) { break 3; } elseif ($t15 === 63) { break 3; } elseif ($t15 === 64) { break 6; } elseif ($t15 === 65) { break 4; } else { break 5; }
} while (false);
$l6 = ($l4 + 16) & 0xFFFFFFFF;
$l5 = ($l9 + 4294967295) & 0xFFFFFFFF;
} while (false);
$t16 = $l3 + 48; $t17 = $l5; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l3 + 40; $t19 = $l6; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
f682(($l3 + 40) & 0xFFFFFFFF);
$t20 = $l3 + 24; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$t21 = $l0 + 8; $t22 = unpack('P', $__astroPHP_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
__st64($__astroPHP_M, $t21, $t22);
$t23 = $l3 + 32; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$t24 = $l0 + 16; $t25 = unpack('P', $__astroPHP_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
$t26 = $l0 + 28; $t27 = 4294967295; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l0 + 24; $t29 = $l10; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l1; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
$t31 = $l0; $t32 = unpack('P', $__astroPHP_M, $t30)[1]; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
__st64($__astroPHP_M, $t31, $t32);
break 7;
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f286(($l3 + 24) & 0xFFFFFFFF, 255, 0);
break 3;
} while (false);
do {
do {
$t33 = $l11;
if ($t33 === 0) { break 2; } elseif ($t33 === 1) { break 2; } elseif ($t33 === 2) { break 2; } elseif ($t33 === 3) { break 2; } elseif ($t33 === 4) { break 2; } elseif ($t33 === 5) { break 2; } elseif ($t33 === 6) { break 2; } elseif ($t33 === 7) { break 2; } elseif ($t33 === 8) { break 2; } elseif ($t33 === 9) { break 2; } elseif ($t33 === 10) { break 2; } elseif ($t33 === 11) { break 2; } elseif ($t33 === 12) { break 2; } elseif ($t33 === 13) { break 2; } elseif ($t33 === 14) { break 2; } elseif ($t33 === 15) { break 2; } elseif ($t33 === 16) { break 2; } elseif ($t33 === 17) { break 2; } elseif ($t33 === 18) { break 2; } elseif ($t33 === 19) { break 2; } elseif ($t33 === 20) { break 2; } elseif ($t33 === 21) { break 2; } elseif ($t33 === 22) { break 2; } elseif ($t33 === 23) { break 2; } elseif ($t33 === 24) { break 2; } elseif ($t33 === 25) { break 2; } elseif ($t33 === 26) { break 2; } elseif ($t33 === 27) { break 2; } elseif ($t33 === 28) { break 2; } elseif ($t33 === 29) { break 2; } elseif ($t33 === 30) { break 2; } elseif ($t33 === 31) { break 2; } elseif ($t33 === 32) { break 2; } elseif ($t33 === 33) { break 2; } elseif ($t33 === 34) { break 2; } elseif ($t33 === 35) { break 2; } elseif ($t33 === 36) { break 2; } elseif ($t33 === 37) { break 2; } elseif ($t33 === 38) { break 2; } elseif ($t33 === 39) { break 2; } elseif ($t33 === 40) { break 1; } elseif ($t33 === 41) { break 1; } elseif ($t33 === 42) { break 1; } elseif ($t33 === 43) { break 1; } elseif ($t33 === 44) { break 1; } elseif ($t33 === 45) { break 1; } elseif ($t33 === 46) { break 1; } elseif ($t33 === 47) { break 1; } elseif ($t33 === 48) { break 2; } elseif ($t33 === 49) { break 2; } elseif ($t33 === 50) { break 2; } else { break 1; }
} while (false);
f2990(1065408, 43, ($l3 + 63) & 0xFFFFFFFF, 1065484, 1068476);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f1436(($l3 + 16) & 0xFFFFFFFF, $l11, $l12, $l2);
$t34 = $l3 + 16; if ($t34 < 0 || $t34 + 1 > $__astroPHP_N) __oob($t34);
$t35 = $l3 + 20; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
f286(($l3 + 24) & 0xFFFFFFFF, ord($__astroPHP_M[$t34]), unpack('V', $__astroPHP_M, $t35)[1]);
break 2;
} while (false);
do {
$t36 = ($l5 === $l9);
if ($t36) { break 1; }
$t37 = $l3 + 48; $t38 = $l9; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l3 + 40; $t40 = ($l4 + 16) & 0xFFFFFFFF; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l12; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$t42 = $l12 + 4; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = f1410(unpack('V', $__astroPHP_M, $t41)[1], unpack('V', $__astroPHP_M, $t42)[1]);
f278($l0, $l2, $t43);
f682(($l3 + 40) & 0xFFFFFFFF);
break 4;
} while (false);
$t44 = $l12 + 4; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l11 = unpack('V', $__astroPHP_M, $t44)[1];
$t45 = $l12; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l10 = unpack('V', $__astroPHP_M, $t45)[1];
$t46 = $l12 + 12; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l13 = unpack('V', $__astroPHP_M, $t46)[1];
$t47 = $l3 + 56; $t48 = $l13; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l12 + 8; if ($t49 < 0 || $t49 + 1 > $__astroPHP_N) __oob($t49);
$l12 = ord($__astroPHP_M[$t49]);
$t50 = $l3 + 52; $t51 = $l12; if ($t50 < 0 || $t50 + 1 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255);
do {
do {
$t52 = f2556(($l3 + 52) & 0xFFFFFFFF);
$t53 = $t52; if ($t53 < 0 || $t53 + 1 > $__astroPHP_N) __oob($t53);
$l14 = ord($__astroPHP_M[$t53]);
$l15 = ($l14 + 4294967273) & 0xFFFFFFFF;
$t54 = ($l15 > 27);
if ($t54) { break 1; }
$t55 = ((1 << ($l15 & 31)) & 0xFFFFFFFF) & 234881025;
if ($t55) { break 2; }
} while (false);
do {
$t56 = ($l14 + 4294967289) & 0xFFFFFFFF;
if ($t56 === 0) { break 2; } elseif ($t56 === 1) { break 1; } elseif ($t56 === 2) { break 1; } elseif ($t56 === 3) { break 2; } else { break 1; }
} while (false);
f2577(($l3 + 8) & 0xFFFFFFFF, ($l3 + 52) & 0xFFFFFFFF);
$t57 = $l3 + 8; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$t58 = $l3 + 12; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$t59 = f1412(unpack('V', $__astroPHP_M, $t57)[1], unpack('V', $__astroPHP_M, $t58)[1]);
f306($l8, $t59);
} while (false);
f946($l3, $l12, $l13, $l2);
$t60 = $l2 + 544; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$t61 = $l3; if ($t61 < 0 || $t61 + 1 > $__astroPHP_N) __oob($t61);
$t62 = $l3 + 4; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$t63 = f756(unpack('V', $__astroPHP_M, $t60)[1], $l10, $l11, ord($__astroPHP_M[$t61]), unpack('V', $__astroPHP_M, $t62)[1]);
$l10 = $t63;
$t64 = f432($l7, $l1);
$l11 = $t64;
$t65 = ($l11 === 0);
if ($t65) { break 1; }
$t66 = $l11; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$t67 = $l11 + 4; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$t68 = f338(unpack('V', $__astroPHP_M, $t66)[1], unpack('V', $__astroPHP_M, $t67)[1]);
f306($l8, $t68);
} while (false);
$l4 = ($l4 + 16) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l3 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1432($l0, $l1, $l2) {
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
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l3 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$l4 = 0;
$t0 = $l3 + 44; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 36; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l2 + 544; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l3 + 48; $t6 = unpack('V', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l1 + 8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l5 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l1 + 12; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l6 = unpack('V', $__astroPHP_M, $t8)[1];
$l7 = ($l5 + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t9 = $l3 + 56; $t10 = $l7; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$l8 = ($l2 + 268) & 0xFFFFFFFF;
$l9 = ($l2 + 320) & 0xFFFFFFFF;
$l10 = 4;
$l11 = 0;
$l12 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l12 = ($l12 + 1) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
do {
$t11 = ($l5 === $l7);
if ($t11) { break 1; }
$t12 = (($l5 + 4) & 0xFFFFFFFF); if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l13 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l5; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$t14 = ((ord($__astroPHP_M[$t13])) === 0);
if ($t14) { break 3; }
$t15 = ($l6 === $l12);
if ($t15) { break 4; }
$t16 = $l3 + 60; $t17 = $l12; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l3 + 52; $t19 = ($l5 + 8) & 0xFFFFFFFF; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l13; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = $l13 + 4; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = f1410(unpack('V', $__astroPHP_M, $t20)[1], unpack('V', $__astroPHP_M, $t21)[1]);
f278($l0, $l2, $t22);
f680(($l3 + 52) & 0xFFFFFFFF);
break 2;
} while (false);
$t23 = $l3 + 60; $t24 = $l6; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l3 + 52; $t26 = $l7; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
f680(($l3 + 52) & 0xFFFFFFFF);
$t27 = $l3 + 36; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
$t28 = $l0 + 8; $t29 = unpack('P', $__astroPHP_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
__st64($__astroPHP_M, $t28, $t29);
$t30 = $l3 + 44; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
$t31 = $l0 + 16; $t32 = unpack('P', $__astroPHP_M, $t30)[1]; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
__st64($__astroPHP_M, $t31, $t32);
$t33 = $l0 + 28; $t34 = 4294967295; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l0 + 24; $t36 = $l4; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l1; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
$t38 = $l0; $t39 = unpack('P', $__astroPHP_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
__st64($__astroPHP_M, $t38, $t39);
} while (false);
$__astroPHP_G0 = ($l3 + 96) & 0xFFFFFFFF;
return;
} while (false);
$t40 = $l13 + 24; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
$t41 = $l3 + 88; $t42 = unpack('P', $__astroPHP_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
__st64($__astroPHP_M, $t41, $t42);
$t43 = $l13 + 16; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
$t44 = $l3 + 80; $t45 = unpack('P', $__astroPHP_M, $t43)[1]; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
__st64($__astroPHP_M, $t44, $t45);
$t46 = $l13 + 8; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
$t47 = $l3 + 72; $t48 = unpack('P', $__astroPHP_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
__st64($__astroPHP_M, $t47, $t48);
$t49 = $l13; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
$t50 = $l3 + 64; $t51 = unpack('P', $__astroPHP_M, $t49)[1]; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
__st64($__astroPHP_M, $t50, $t51);
f1439(($l3 + 24) & 0xFFFFFFFF, ($l3 + 64) & 0xFFFFFFFF, $l2);
$t52 = $l3 + 28; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l13 = unpack('V', $__astroPHP_M, $t52)[1];
$t53 = $l3 + 24; if ($t53 < 0 || $t53 + 1 > $__astroPHP_N) __oob($t53);
$l14 = ord($__astroPHP_M[$t53]);
do {
$t54 = $l3 + 44; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = ($l11 !== (unpack('V', $__astroPHP_M, $t54)[1]));
if ($t55) { break 1; }
$t56 = f292(($l3 + 36) & 0xFFFFFFFF, $l11, 1);
$t57 = (($t56 & 255) !== 2);
if ($t57) { break 4; }
$t58 = $l3 + 36; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l10 = unpack('V', $__astroPHP_M, $t58)[1];
$t59 = $l3 + 40; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l11 = unpack('V', $__astroPHP_M, $t59)[1];
} while (false);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l15 = ($l10 + (($l11 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t60 = $l15 + 4; $t61 = $l13; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l15; $t63 = $l14 & 1; if ($t62 < 0 || $t62 + 1 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255);
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$t64 = $l3 + 40; $t65 = $l11; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
continue 4;
} while (false);
$t66 = $l13 + 4; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$l4 = unpack('V', $__astroPHP_M, $t66)[1];
$t67 = $l13; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$l14 = unpack('V', $__astroPHP_M, $t67)[1];
$t68 = $l13 + 12; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$l15 = unpack('V', $__astroPHP_M, $t68)[1];
$t69 = $l3 + 68; $t70 = $l15; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l13 + 8; if ($t71 < 0 || $t71 + 1 > $__astroPHP_N) __oob($t71);
$l13 = ord($__astroPHP_M[$t71]);
$t72 = $l3 + 64; $t73 = $l13; if ($t72 < 0 || $t72 + 1 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255);
do {
$t74 = f2556(($l3 + 64) & 0xFFFFFFFF);
$t75 = $t74; if ($t75 < 0 || $t75 + 1 > $__astroPHP_N) __oob($t75);
$l16 = ord($__astroPHP_M[$t75]);
$t76 = ((($l16 + 4294967248) & 0xFFFFFFFF) < 3);
if ($t76) { break 1; }
$t77 = ($l16 === 7);
if ($t77) { break 1; }
f2577(($l3 + 16) & 0xFFFFFFFF, ($l3 + 64) & 0xFFFFFFFF);
$t78 = $l3 + 16; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$t79 = $l3 + 20; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$t80 = f1412(unpack('V', $__astroPHP_M, $t78)[1], unpack('V', $__astroPHP_M, $t79)[1]);
f306($l9, $t80);
} while (false);
do {
$t81 = f432($l8, $l1);
$l16 = $t81;
$t82 = ($l16 === 0);
if ($t82) { break 1; }
$t83 = $l16; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$t84 = $l16 + 4; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$t85 = f338(unpack('V', $__astroPHP_M, $t83)[1], unpack('V', $__astroPHP_M, $t84)[1]);
f306($l9, $t85);
} while (false);
f946(($l3 + 8) & 0xFFFFFFFF, $l13, $l15, $l2);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l12 = ($l12 + 1) & 0xFFFFFFFF;
$t86 = $l2 + 544; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$t87 = $l3 + 8; if ($t87 < 0 || $t87 + 1 > $__astroPHP_N) __oob($t87);
$t88 = $l3 + 12; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$t89 = f756(unpack('V', $__astroPHP_M, $t86)[1], $l14, $l4, ord($__astroPHP_M[$t87]), unpack('V', $__astroPHP_M, $t88)[1]);
$l4 = $t89;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
break;
}
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1433($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
$t0 = ($l3 === $l2);
if ($t0) { break 1; }
$l3 = ($l3 - $l2) & 0xFFFFFFFF;
$l2 = ($l0 + (__mul32($l2, 24))) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t1 = ($l3 === 0);
if ($t1) { break 2; }
do {
$t2 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = ((unpack('V', $__astroPHP_M, $t2)[1]) === 4294967295);
if ($t3) { break 1; }
f26($l2);
} while (false);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l2 = ($l2 + 24) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1434($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l0 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = $l1 + 12; $t3 = unpack('V', $__astroPHP_M, $t1)[1]; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l1 + 8; $t6 = unpack('V', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
f555(($l1 + 8) & 0xFFFFFFFF);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1435($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
do {
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = ((unpack('V', $__astroPHP_M, $t2)[1]) === 4294967295);
if ($t3) { break 1; }
f392($l0, $l3, $l2);
return;
} while (false);
$t4 = $l0 + 8; $t5 = $l2; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0 + 4; $t7 = $l3; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0; $t9 = 4294967295; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1436($l0, $l1, $l2, $l3) {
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
$l4 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
do {
do {
do {
$t0 = (($l1 & 255) !== 12);
if ($t0) { break 1; }
do {
$t1 = $l2 + 28; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ((ord($__astroPHP_M[$t1])) === 0);
if ($t2) { break 1; }
$t3 = $l2; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l2 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = f1413(unpack('V', $__astroPHP_M, $t3)[1], unpack('V', $__astroPHP_M, $t4)[1]);
f306(($l3 + 320) & 0xFFFFFFFF, $t5);
} while (false);
$t6 = $l2 + 20; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l5 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l2 + 16; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l6 = ord($__astroPHP_M[$t7]);
$t8 = $l2 + 12; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l7 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l2 + 8; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$l8 = ord($__astroPHP_M[$t9]);
$t10 = $l2 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l9 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = $l2; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l10 = unpack('V', $__astroPHP_M, $t11)[1];
do {
do {
$t12 = $l3 + 544; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l3 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l3 + 8; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l1 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = $l1 + 16; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l2 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = ($l2 < 28);
if ($t15) { break 1; }
$l2 = (($l2 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t16 = $l1; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = ($l2 < (unpack('V', $__astroPHP_M, $t16)[1]));
if ($t17) { break 1; }
$t18 = $l1 + 16; $t19 = $l2; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
break 2;
} while (false);
$t20 = f2853($l3, 4, 28);
$l2 = $t20;
$t21 = ($l2 === 0);
if ($t21) { break 3; }
} while (false);
$t22 = $l2 + 24; $t23 = 4294967295; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l2 + 20; $t25 = $l5; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l2 + 16; $t27 = $l6; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255);
$t28 = $l2 + 12; $t29 = $l7; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l2 + 8; $t31 = $l8; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255);
$t32 = $l2 + 4; $t33 = $l9; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l2; $t35 = $l10; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$l1 = 16;
break 3;
} while (false);
f946(($l4 + 8) & 0xFFFFFFFF, $l1, $l2, $l3);
$t36 = $l4 + 12; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l2 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = $l4 + 8; if ($t37 < 0 || $t37 + 1 > $__astroPHP_N) __oob($t37);
$l1 = ord($__astroPHP_M[$t37]);
break 2;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t38 = $l0; $t39 = $l1; if ($t38 < 0 || $t38 + 1 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255);
$t40 = $l0 + 4; $t41 = $l2; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$__astroPHP_G0 = ($l4 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1437($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = (unpack('V', $__astroPHP_M, $t0)[1]); if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l0 = ord($__astroPHP_M[$t1]);
$t2 = f2980($l1, ($l0) ? 1087193 : 1087181, ($l0) ? 12 : 5);
return $t2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1438($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = (unpack('V', $__astroPHP_M, $t0)[1]); if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l0 = ord($__astroPHP_M[$t1]);
$t2 = f2980($l1, ($l0) ? 1087186 : 1087181, ($l0) ? 7 : 5);
return $t2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1439($l0, $l1, $l2) {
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
$l3 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
do {
$t0 = $l1 + 30; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ord($__astroPHP_M[$t0]);
if ($t1) { break 1; }
$t2 = $l1 + 16; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = $l1 + 20; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
f1436(($l3 + 8) & 0xFFFFFFFF, ord($__astroPHP_M[$t2]), unpack('V', $__astroPHP_M, $t3)[1], $l2);
$t4 = $l1 + 31; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$l4 = ord($__astroPHP_M[$t4]);
$t5 = $l1 + 12; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l5 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l1 + 8; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l6 = ord($__astroPHP_M[$t6]);
$t7 = $l1 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l7 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l1; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l8 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l3 + 12; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l9 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l3 + 8; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$l10 = ord($__astroPHP_M[$t10]);
do {
do {
$t11 = $l2 + 544; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l11 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = $l11 + 8; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l2 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l2 + 16; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l1 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = ($l1 < 32);
if ($t14) { break 1; }
$l1 = (($l1 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t15 = $l2; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = ($l1 < (unpack('V', $__astroPHP_M, $t15)[1]));
if ($t16) { break 1; }
$t17 = $l2 + 16; $t18 = $l1; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
break 2;
} while (false);
$t19 = f2853($l11, 4, 32);
$l1 = $t19;
$t20 = ($l1 === 0);
if ($t20) { break 4; }
} while (false);
$t21 = $l1 + 28; $t22 = $l4; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255);
$t23 = $l1 + 24; $t24 = 4294967295; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l1 + 20; $t26 = $l9; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l1 + 16; $t28 = $l10; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255);
$t29 = $l1 + 12; $t30 = $l5; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l1 + 8; $t32 = $l6; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255);
$t33 = $l1 + 4; $t34 = $l7; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l1; $t36 = $l8; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$l2 = 1;
break 2;
} while (false);
do {
$t37 = $l1 + 8; if ($t37 < 0 || $t37 + 1 > $__astroPHP_N) __oob($t37);
$t38 = ((ord($__astroPHP_M[$t37])) !== 64);
if ($t38) { break 1; }
$t39 = $l1 + 12; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l4 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = $l4 + 8; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
$t41 = $l3 + 16; $t42 = unpack('P', $__astroPHP_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
__st64($__astroPHP_M, $t41, $t42);
$t43 = $l4 + 16; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = $l3 + 24; $t45 = unpack('V', $__astroPHP_M, $t43)[1]; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l4 + 4; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l5 = unpack('V', $__astroPHP_M, $t46)[1];
$t47 = $l4; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l4 = unpack('V', $__astroPHP_M, $t47)[1];
f429(($l3 + 32) & 0xFFFFFFFF, ($l2 + 252) & 0xFFFFFFFF, $l1);
$t48 = $l3 + 60; if ($t48 < 0 || $t48 + 1 > $__astroPHP_N) __oob($t48);
$l6 = ord($__astroPHP_M[$t48]);
$t49 = $l3 + 48; if ($t49 < 0 || $t49 + 1 > $__astroPHP_N) __oob($t49);
$l7 = ord($__astroPHP_M[$t49]);
$t50 = $l3 + 52; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l8 = unpack('V', $__astroPHP_M, $t50)[1];
$t51 = $l1 + 4; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l9 = unpack('V', $__astroPHP_M, $t51)[1];
$t52 = $l1; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l10 = unpack('V', $__astroPHP_M, $t52)[1];
do {
do {
$t53 = $l2 + 544; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$l11 = unpack('V', $__astroPHP_M, $t53)[1];
$t54 = $l11 + 8; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$l2 = unpack('V', $__astroPHP_M, $t54)[1];
$t55 = $l2 + 16; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l1 = unpack('V', $__astroPHP_M, $t55)[1];
$t56 = ($l1 < 48);
if ($t56) { break 1; }
$l1 = (($l1 + 4294967248) & 0xFFFFFFFF) & 4294967292;
$t57 = $l2; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$t58 = ($l1 < (unpack('V', $__astroPHP_M, $t57)[1]));
if ($t58) { break 1; }
$t59 = $l2 + 16; $t60 = $l1; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255); $__astroPHP_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroPHP_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroPHP_M[$t59 + 3] = chr(($t60 >> 24) & 255);
break 2;
} while (false);
$t61 = f2853($l11, 4, 48);
$l1 = $t61;
$t62 = ($l1 === 0);
if ($t62) { break 4; }
} while (false);
$t63 = $l1 + 12; $t64 = $l5; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l1 + 8; $t66 = $l4; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l1 + 4; $t68 = $l9; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroPHP_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroPHP_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l1; $t70 = $l10; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l3 + 16; if ($t71 < 0 || $t71 + 8 > $__astroPHP_N) __oob($t71);
$t72 = $l1 + 16; $t73 = unpack('P', $__astroPHP_M, $t71)[1]; if ($t72 < 0 || $t72 + 8 > $__astroPHP_N) __oob($t72);
__st64($__astroPHP_M, $t72, $t73);
$t74 = $l3 + 24; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$t75 = $l1 + 24; $t76 = unpack('V', $__astroPHP_M, $t74)[1]; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255); $__astroPHP_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroPHP_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroPHP_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l1 + 44; $t78 = 4294967295; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$__astroPHP_M[$t77] = chr($t78 & 255); $__astroPHP_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroPHP_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroPHP_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = $l1 + 40; $t80 = $l8; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$__astroPHP_M[$t79] = chr($t80 & 255); $__astroPHP_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroPHP_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroPHP_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l1 + 36; $t82 = (($l6 === 255)) ? 4294967295 : $l7; if ($t81 < 0 || $t81 + 1 > $__astroPHP_N) __oob($t81);
$__astroPHP_M[$t81] = chr($t82 & 255);
$t83 = $l1 + 28; $t84 = 4294967295; if ($t83 < 0 || $t83 + 8 > $__astroPHP_N) __oob($t83);
__st64($__astroPHP_M, $t83, $t84);
$l2 = 0;
break 2;
} while (false);
f256($l3, $l2);
$t85 = $l3 + 4; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$l1 = unpack('V', $__astroPHP_M, $t85)[1];
$t86 = $l3; if ($t86 < 0 || $t86 + 1 > $__astroPHP_N) __oob($t86);
$l2 = ord($__astroPHP_M[$t86]);
} while (false);
$t87 = $l0 + 4; $t88 = $l1; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$__astroPHP_M[$t87] = chr($t88 & 255); $__astroPHP_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroPHP_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroPHP_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = $l0; $t90 = $l2 & 1; if ($t89 < 0 || $t89 + 1 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255);
$__astroPHP_G0 = ($l3 + 64) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1440($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l2 + 12; $t1 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = f2977($l1, 1087076, 15, 1087091, 4, ($l2 + 12) & 0xFFFFFFFF, 1087060);
$l0 = $t2;
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1441($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l2 + 12; $t1 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = f2977($l1, 1087112, 16, 1087091, 4, ($l2 + 12) & 0xFFFFFFFF, 1087096);
$l0 = $t2;
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1442($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ((unpack('V', $__astroPHP_M, $t0)[1]) === 4294967294);
if ($t1) { break 1; }
f1435($l0, $l1);
return;
} while (false);
$t2 = $l0; $t3 = 4294967294; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1443($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l2 + 12; $t1 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = f2976($l1, 1087144, 15, ($l2 + 12) & 0xFFFFFFFF, 1087128);
$l0 = $t2;
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1444($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
$t0 = ($l1 < 128);
if ($t0) { break 1; }
$t1 = $l2 + 12; $t2 = 0; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
f395($l2, $l1, ($l2 + 12) & 0xFFFFFFFF);
$t3 = $l2; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l3 = unpack('V', $__astroPHP_M, $t3)[1];
do {
$t4 = $l0 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l0 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l4 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l2 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l1 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = ((((unpack('V', $__astroPHP_M, $t4)[1]) - $l4) & 0xFFFFFFFF) >= $l1);
if ($t7) { break 1; }
f2851($l0, $l1);
$t8 = $l0 + 4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l4 = unpack('V', $__astroPHP_M, $t8)[1];
} while (false);
do {
$t9 = ($l1 === 0);
if ($t9) { break 1; }
__copy($__astroPHP_M, $l4, $l3, $l1);
} while (false);
$t10 = $l0 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = $l0 + 4; $t12 = ((unpack('V', $__astroPHP_M, $t10)[1]) + $l1) & 0xFFFFFFFF; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
break 2;
} while (false);
do {
$t13 = $l0 + 4; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l4 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = $l0 + 8; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = ($l4 !== (unpack('V', $__astroPHP_M, $t14)[1]));
if ($t15) { break 1; }
f2856($l0);
$t16 = $l0 + 4; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l4 = unpack('V', $__astroPHP_M, $t16)[1];
} while (false);
$t17 = $l4; $t18 = $l1; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255);
$t19 = $l0 + 4; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = $l0 + 4; $t21 = ((unpack('V', $__astroPHP_M, $t19)[1]) + 1) & 0xFFFFFFFF; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return 0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1445($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ((((unpack('V', $__astroPHP_M, $t0)[1]) - $l3) & 0xFFFFFFFF) >= $l2);
if ($t2) { break 1; }
f2851($l0, $l2);
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l3 = unpack('V', $__astroPHP_M, $t3)[1];
} while (false);
do {
$t4 = ($l2 === 0);
if ($t4) { break 1; }
__copy($__astroPHP_M, $l3, $l1, $l2);
} while (false);
$t5 = $l0 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l0 + 4; $t7 = ((unpack('V', $__astroPHP_M, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
return 0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1446($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f2980($l1, 1087304, 5);
return $t0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1447($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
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
f2840($l0, $l3);
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
f217($l1, ((unpack('V', $__astroPHP_M, $t3)[1]) + $l2) & 0xFFFFFFFF);
$t4 = $l0 + 8; $t5 = ($l3 + $l2) & 0xFFFFFFFF; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
return 0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1448($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
f239($l0, $l1, $l2);
return 0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1449($l0, $l1) {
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
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
f122($l2, $l4, 4, 24);
$l5 = __mul32($l4, 24);
$l1 = 0;
$t2 = $l2 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l6 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l2; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l7 = unpack('V', $__astroPHP_M, $t3)[1];
$l8 = $l7;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t4 = ($l8 === 0);
if ($t4) { break 2; }
$t5 = ($l5 === $l1);
if ($t5) { break 2; }
do {
do {
$l9 = ($l3 + $l1) & 0xFFFFFFFF;
$t6 = $l9; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ((unpack('V', $__astroPHP_M, $t6)[1]) === 4294967295);
if ($t7) { break 1; }
f2945(($l2 + 20) & 0xFFFFFFFF, $l9);
break 2;
} while (false);
$t8 = $l2 + 20; $t9 = 4294967295; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
} while (false);
$t10 = (($l9 + 12) & 0xFFFFFFFF); if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$l12 = unpack('P', $__astroPHP_M, $t10)[1];
$t11 = (($l9 + 20) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$l10 = ord($__astroPHP_M[$t11]);
$t12 = $l2 + 28; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l11 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l2 + 16; $t14 = $l11; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l2 + 20; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$l13 = unpack('P', $__astroPHP_M, $t15)[1];
$t16 = $l2 + 8; $t17 = $l13; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$l9 = ($l6 + $l1) & 0xFFFFFFFF;
$t18 = $l9 + 8; $t19 = $l11; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l9; $t21 = $l13; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__st64($__astroPHP_M, $t20, $t21);
$t22 = (($l9 + 20) & 0xFFFFFFFF); $t23 = $l10; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255);
$t24 = (($l9 + 12) & 0xFFFFFFFF); $t25 = $l12; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
$l8 = ($l8 + 4294967295) & 0xFFFFFFFF;
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t26 = $l0 + 8; $t27 = $l4; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l0 + 4; $t29 = $l6; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l0; $t31 = $l7; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1450($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f2980($l1, 1087336, 11);
return $t0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1451($l0) {
\AstroPHP\Internal\Budget::enter();
try {

} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1452($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f2979($l1, 1087347, 2);
return $t0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1453($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l2 + 12; $t1 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = f2976($l1, 1087368, 17, ($l2 + 12) & 0xFFFFFFFF, 1087352);
$l0 = $t2;
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1454($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
do {
$t0 = ($l2 > 3);
if ($t0) { break 1; }
$l3 = 1;
do {
$t1 = ($l2 <= 1);
if ($t1) { break 1; }
$t2 = $l0; if ($t2 < 0 || $t2 + 2 > $__astroPHP_N) __oob($t2);
$t3 = $l1; if ($t3 < 0 || $t3 + 2 > $__astroPHP_N) __oob($t3);
$t4 = (((ord($__astroPHP_M[$t2]) | (ord($__astroPHP_M[$t2 + 1]) << 8))) !== ((ord($__astroPHP_M[$t3]) | (ord($__astroPHP_M[$t3 + 1]) << 8))));
if ($t4) { break 3; }
$l2 = ($l2 + 4294967294) & 0xFFFFFFFF;
$l1 = ($l1 + 2) & 0xFFFFFFFF;
$l0 = ($l0 + 2) & 0xFFFFFFFF;
} while (false);
$t5 = ($l2 === 0);
if ($t5) { break 3; }
$t6 = $l0; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$t7 = $l1; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$s0 = (int)(((ord($__astroPHP_M[$t6])) === (ord($__astroPHP_M[$t7]))));
return $s0;
} while (false);
$t8 = $l0; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = ((unpack('V', $__astroPHP_M, $t8)[1]) === (unpack('V', $__astroPHP_M, $t9)[1]));
if ($t10) { break 3; }
} while (false);
$l3 = 0;
} while (false);
$s0 = $l3;
return $s0;
} while (false);
$l2 = ($l2 + 4294967292) & 0xFFFFFFFF;
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$l0 = ($l0 + 4) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1455($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
$t0 = ($l2 >= $l3);
if ($t0) { break 1; }
f2957(1090074, 19, $l4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1 = $l0 + 4; $t2 = $l3; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0; $t4 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 12; $t6 = ($l2 - $l3) & 0xFFFFFFFF; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0 + 8; $t8 = ($l1 + $l3) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1456($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
do {
do {
$t0 = ($l5 > $l3);
if ($t0) { break 1; }
$l6 = ($l2 + $l3) & 0xFFFFFFFF;
$l7 = ($l2 + $l5) & 0xFFFFFFFF;
$l3 = 0;
$l8 = $l2;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$t1 = ($l8 < $l7);
if ($t1) { break 1; }
$l9 = ($l6 - $l5) & 0xFFFFFFFF;
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l10 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l6 = unpack('V', $__astroPHP_M, $t3)[1];
$l8 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = ($l2 + $l8) & 0xFFFFFFFF;
do {
$t4 = ($l6 !== $l3);
if ($t4) { break 1; }
$t5 = f1454($l1, $l4, $l5);
$t6 = ($t5 === 0);
if ($t6) { break 1; }
$l3 = 1;
break 6;
} while (false);
$t7 = ($l1 >= $l9);
if ($t7) { break 4; }
$t8 = $l1; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$t9 = (($l7 + $l8) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$l3 = ((((($l3 - (__mul32($l10, (ord($__astroPHP_M[$t8]))))) & 0xFFFFFFFF) << (1 & 31)) & 0xFFFFFFFF) + (ord($__astroPHP_M[$t9]))) & 0xFFFFFFFF;
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t10 = $l8; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$l3 = ((($l3 << (1 & 31)) & 0xFFFFFFFF) + (ord($__astroPHP_M[$t10]))) & 0xFFFFFFFF;
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = 0;
} while (false);
$t11 = $l0 + 4; $t12 = $l8; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0; $t14 = $l3; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

