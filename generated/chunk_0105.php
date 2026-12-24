<?php
namespace AstroPHP\Internal\Generated;
function f2927($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ((unpack('V', $__astroPHP_M, $t0)[1]) !== 4294967295);
if ($t1) { break 1; }
$t2 = $l1 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l2 + 24; $t4 = 0; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l2 + 16; $t6 = 4294967296; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
__st64($__astroPHP_M, $t5, $t6);
$t7 = $l3; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l3 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l3; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l3 + 4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = f2956(($l2 + 16) & 0xFFFFFFFF, 1137608, unpack('V', $__astroPHP_M, $t8)[1], unpack('V', $__astroPHP_M, $t9)[1]);
$t11 = $l2 + 24; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l3 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = $l2 + 8; $t13 = $l3; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l2 + 16; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
$l4 = unpack('P', $__astroPHP_M, $t14)[1];
$t15 = $l2; $t16 = $l4; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
__st64($__astroPHP_M, $t15, $t16);
$t17 = $l1 + 8; $t18 = $l3; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l1; $t20 = $l4; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
} while (false);
$t21 = $l1 + 8; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l3 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = $l1 + 8; $t23 = 0; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l1; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$l4 = unpack('P', $__astroPHP_M, $t24)[1];
$t25 = $l1; $t26 = 4294967296; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
$t27 = $l2 + 24; $t28 = $l3; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l2 + 16; $t30 = $l4; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
__st64($__astroPHP_M, $t29, $t30);
f142();
do {
$t31 = f138(12, 4);
$l1 = $t31;
$t32 = $l1;
if ($t32) { break 1; }
f2941(4, 12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t33 = $l2 + 24; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = $l1 + 8; $t35 = unpack('V', $__astroPHP_M, $t33)[1]; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l2 + 16; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
$t37 = $l1; $t38 = unpack('P', $__astroPHP_M, $t36)[1]; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
__st64($__astroPHP_M, $t37, $t38);
$t39 = $l0 + 4; $t40 = 1137924; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l0; $t42 = $l1; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2928($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l0; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2929($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f2956($l0, 1137608, $l1, $l2);
return $t0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2930($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
f2906();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2931($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l4 = 0;
do {
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$t1 = 0 + 1160373; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l3 = ord($__astroPHP_M[$t1]);
$t2 = 0 + 1160373; $t3 = 1; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255);
$l4 = 1160384;
$t4 = (1179648 <= 1160384);
if ($t4) { break 1; }
$t5 = ($l2 > ((1179648 - 1160384) & 0xFFFFFFFF));
if ($t5) { break 1; }
$t6 = $l3 & 255;
if ($t6) { break 1; }
$l2 = (1179648 - 1160384) & 0xFFFFFFFF;
break 2;
} while (false);
$l4 = 0;
do {
$l2 = (($l2 >> (16 & 31)) + ((int)((($l2 & 65535) !== 0)))) & 0xFFFFFFFF;
$t7 = __grow($__astroPHP_M, $l2);
$l3 = $t7;
$t8 = ($l3 !== 4294967295);
if ($t8) { break 1; }
$l2 = 0;
break 2;
} while (false);
$l2 = ($l2 << (16 & 31)) & 0xFFFFFFFF;
$l4 = ($l3 << (16 & 31)) & 0xFFFFFFFF;
$l2 = (($l4 === ((0 - $l2) & 0xFFFFFFFF))) ? (($l2 + 4294967280) & 0xFFFFFFFF) : $l2;
} while (false);
$t9 = $l0 + 8; $t10 = 0; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0 + 4; $t12 = $l2; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0; $t14 = $l4; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2932($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
$l4 = 0;
$l4 = 0;
do {
$t0 = ($l1 < $l3);
if ($t0) { break 1; }
$t1 = f3023($l2, $l0, $l3);
$l4 = (int)(($t1 === 0));
} while (false);
return $l4;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2933($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
f2957(1137996, 57, 1138024);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1 = $l0; $t2 = 0; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2934($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
f2941($l2, $l3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1 = $l0 + 4; $t2 = $l3; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0; $t4 = $l2; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2935($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
return (((unpack('V', $__astroPHP_M, $t0)[1]) - (unpack('V', $__astroPHP_M, $t1)[1])) & 0xFFFFFFFF) >> (2 & 31);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2936($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
$l1 = ($l2 + $l1) & 0xFFFFFFFF;
$t0 = ($l1 >= $l2);
if ($t0) { break 1; }
f2937(0, 0);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l2;
$l2 = ($l2 << (1 & 31)) & 0xFFFFFFFF;
$l2 = (($l2 > $l1)) ? $l2 : $l1;
$l2 = (($l2 > 8)) ? $l2 : 8;
f2938(($l3 + 4) & 0xFFFFFFFF, $t3, unpack('V', $__astroPHP_M, $t2)[1], $l2);
do {
$t4 = $l3 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ((unpack('V', $__astroPHP_M, $t4)[1]) !== 1);
if ($t5) { break 1; }
$t6 = $l3 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = $l3 + 12; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
f2937(unpack('V', $__astroPHP_M, $t6)[1], unpack('V', $__astroPHP_M, $t7)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t8 = $l3 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l1 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l0; $t10 = $l2; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0 + 4; $t12 = $l1; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2937($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
do {
$t0 = ($l0 === 0);
if ($t0) { break 1; }
f2941($l0, $l1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2943();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2938($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
do {
$t0 = (__s32($l3) >= __s32(0));
if ($t0) { break 1; }
$l1 = 1;
$l2 = 4;
$l3 = 0;
break 2;
} while (false);
do {
do {
do {
do {
$t1 = ($l1 === 0);
if ($t1) { break 1; }
$t2 = f140($l2, $l1, 1, $l3);
$l1 = $t2;
break 2;
} while (false);
do {
$t3 = $l3;
if ($t3) { break 1; }
$l1 = 1;
break 3;
} while (false);
f142();
$t4 = f138($l3, 1);
$l1 = $t4;
} while (false);
$t5 = $l1;
if ($t5) { break 1; }
$l1 = 1;
$t6 = $l0 + 4; $t7 = 1; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
break 2;
} while (false);
$t8 = $l0 + 4; $t9 = $l1; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$l1 = 0;
} while (false);
$l2 = 8;
} while (false);
$t10 = (($l0 + $l2) & 0xFFFFFFFF); $t11 = $l3; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0; $t13 = $l1; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2939($l0, $l1, $l2) {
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
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$l4 = 0;
do {
$t0 = (__s32($l2) < __s32(0));
if ($t0) { break 1; }
do {
do {
do {
do {
$t1 = $l2;
if ($t1) { break 1; }
$l5 = 0;
$l6 = 1;
break 2;
} while (false);
f142();
$l4 = 1;
$t2 = f138($l2, 1);
$l6 = $t2;
$t3 = ($l6 === 0);
if ($t3) { break 4; }
$l7 = $l6;
$l5 = 0;
$l8 = $l2;
$l4 = $l1;
do {
$t4 = ($l2 < 16);
if ($t4) { break 1; }
$l5 = $l2 & 2147483632;
$l9 = 0;
$l8 = $l2;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = ($l6 + $l9) & 0xFFFFFFFF;
do {
$l4 = ($l1 + $l9) & 0xFFFFFFFF;
$t5 = (($l4 + 1) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$l10 = __s8_32(ord($__astroPHP_M[$t5]));
$t6 = $l4; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l11 = __s8_32(ord($__astroPHP_M[$t6]));
$t7 = (($l4 + 2) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l12 = __s8_32(ord($__astroPHP_M[$t7]));
$t8 = (($l4 + 3) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$l13 = __s8_32(ord($__astroPHP_M[$t8]));
$t9 = (($l4 + 4) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$l14 = __s8_32(ord($__astroPHP_M[$t9]));
$t10 = (($l4 + 5) & 0xFFFFFFFF); if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$l15 = __s8_32(ord($__astroPHP_M[$t10]));
$t11 = (($l4 + 6) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$l16 = __s8_32(ord($__astroPHP_M[$t11]));
$t12 = (($l4 + 7) & 0xFFFFFFFF); if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$l17 = __s8_32(ord($__astroPHP_M[$t12]));
$t13 = (($l4 + 8) & 0xFFFFFFFF); if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$l18 = __s8_32(ord($__astroPHP_M[$t13]));
$t14 = (($l4 + 9) & 0xFFFFFFFF); if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$l19 = __s8_32(ord($__astroPHP_M[$t14]));
$t15 = (($l4 + 10) & 0xFFFFFFFF); if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$l20 = __s8_32(ord($__astroPHP_M[$t15]));
$t16 = (($l4 + 11) & 0xFFFFFFFF); if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$l21 = __s8_32(ord($__astroPHP_M[$t16]));
$t17 = (($l4 + 12) & 0xFFFFFFFF); if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$l22 = __s8_32(ord($__astroPHP_M[$t17]));
$t18 = (($l4 + 13) & 0xFFFFFFFF); if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$l23 = __s8_32(ord($__astroPHP_M[$t18]));
$t19 = (($l4 + 14) & 0xFFFFFFFF); if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$l24 = __s8_32(ord($__astroPHP_M[$t19]));
$t20 = (($l4 + 15) & 0xFFFFFFFF); if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$l25 = __s8_32(ord($__astroPHP_M[$t20]));
$t21 = ((((((((((((((((((((((((((((((((((($l10 ^ 4294967295) & 128) >> (7 & 31)) + ((($l11 ^ 4294967295) & 128) >> (7 & 31))) & 0xFFFFFFFF) + ((($l12 ^ 4294967295) & 128) >> (7 & 31))) & 0xFFFFFFFF) + ((($l13 ^ 4294967295) & 128) >> (7 & 31))) & 0xFFFFFFFF) + ((($l14 ^ 4294967295) & 128) >> (7 & 31))) & 0xFFFFFFFF) + ((($l15 ^ 4294967295) & 128) >> (7 & 31))) & 0xFFFFFFFF) + ((($l16 ^ 4294967295) & 128) >> (7 & 31))) & 0xFFFFFFFF) + ((($l17 ^ 4294967295) & 128) >> (7 & 31))) & 0xFFFFFFFF) + ((($l18 ^ 4294967295) & 128) >> (7 & 31))) & 0xFFFFFFFF) + ((($l19 ^ 4294967295) & 128) >> (7 & 31))) & 0xFFFFFFFF) + ((($l20 ^ 4294967295) & 128) >> (7 & 31))) & 0xFFFFFFFF) + ((($l21 ^ 4294967295) & 128) >> (7 & 31))) & 0xFFFFFFFF) + ((($l22 ^ 4294967295) & 128) >> (7 & 31))) & 0xFFFFFFFF) + ((($l23 ^ 4294967295) & 128) >> (7 & 31))) & 0xFFFFFFFF) + ((($l24 ^ 4294967295) & 128) >> (7 & 31))) & 0xFFFFFFFF) + ((($l25 ^ 4294967295) & 128) >> (7 & 31))) & 0xFFFFFFFF) & 255) === 16);
if ($t21) { break 1; }
$l5 = $l9;
break 3;
} while (false);
$t22 = (($l7 + 15) & 0xFFFFFFFF); $t23 = (((((($l25 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? 32 : 0) | $l25; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255);
$t24 = (($l7 + 14) & 0xFFFFFFFF); $t25 = (((((($l24 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? 32 : 0) | $l24; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255);
$t26 = (($l7 + 13) & 0xFFFFFFFF); $t27 = (((((($l23 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? 32 : 0) | $l23; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255);
$t28 = (($l7 + 12) & 0xFFFFFFFF); $t29 = (((((($l22 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? 32 : 0) | $l22; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255);
$t30 = (($l7 + 11) & 0xFFFFFFFF); $t31 = (((((($l21 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? 32 : 0) | $l21; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255);
$t32 = (($l7 + 10) & 0xFFFFFFFF); $t33 = (((((($l20 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? 32 : 0) | $l20; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255);
$t34 = (($l7 + 9) & 0xFFFFFFFF); $t35 = (((((($l19 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? 32 : 0) | $l19; if ($t34 < 0 || $t34 + 1 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255);
$t36 = (($l7 + 8) & 0xFFFFFFFF); $t37 = (((((($l18 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? 32 : 0) | $l18; if ($t36 < 0 || $t36 + 1 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255);
$t38 = (($l7 + 7) & 0xFFFFFFFF); $t39 = (((((($l17 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? 32 : 0) | $l17; if ($t38 < 0 || $t38 + 1 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255);
$t40 = (($l7 + 6) & 0xFFFFFFFF); $t41 = (((((($l16 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? 32 : 0) | $l16; if ($t40 < 0 || $t40 + 1 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255);
$t42 = (($l7 + 5) & 0xFFFFFFFF); $t43 = (((((($l15 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? 32 : 0) | $l15; if ($t42 < 0 || $t42 + 1 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255);
$t44 = (($l7 + 4) & 0xFFFFFFFF); $t45 = (((((($l14 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? 32 : 0) | $l14; if ($t44 < 0 || $t44 + 1 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255);
$t46 = (($l7 + 3) & 0xFFFFFFFF); $t47 = (((((($l13 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? 32 : 0) | $l13; if ($t46 < 0 || $t46 + 1 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255);
$t48 = (($l7 + 2) & 0xFFFFFFFF); $t49 = (((((($l12 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? 32 : 0) | $l12; if ($t48 < 0 || $t48 + 1 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255);
$t50 = (($l7 + 1) & 0xFFFFFFFF); $t51 = (((((($l10 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? 32 : 0) | $l10; if ($t50 < 0 || $t50 + 1 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255);
$t52 = $l7; $t53 = (((((($l11 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? 32 : 0) | $l11; if ($t52 < 0 || $t52 + 1 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255);
$l9 = ($l9 + 16) & 0xFFFFFFFF;
$l8 = ($l8 + 4294967280) & 0xFFFFFFFF;
$t54 = ($l8 > 15);
if ($t54) { continue 1; }
break;
}
$t55 = ($l2 === $l9);
if ($t55) { break 2; }
$l4 = ($l1 + $l9) & 0xFFFFFFFF;
$l7 = ($l6 + $l9) & 0xFFFFFFFF;
} while (false);
$l10 = (0 - $l5) & 0xFFFFFFFF;
$l5 = ($l8 + $l5) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t56 = $l4; if ($t56 < 0 || $t56 + 1 > $__astroPHP_N) __oob($t56);
$l9 = __s8_32(ord($__astroPHP_M[$t56]));
$t57 = (__s32($l9) < __s32(0));
if ($t57) { break 3; }
$t58 = $l7; $t59 = (((((($l9 + 4294967231) & 0xFFFFFFFF) & 255) < 26)) ? 32 : 0) | $l9; if ($t58 < 0 || $t58 + 1 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255);
$l10 = ($l10 + 4294967295) & 0xFFFFFFFF;
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l8 = ($l8 + 4294967295) & 0xFFFFFFFF;
$t60 = $l8;
if ($t60) { continue 1; }
break;
}
} while (false);
$t61 = $l3 + 16; $t62 = $l5; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l3 + 12; $t64 = $l6; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l3 + 8; $t66 = $l2; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
break 2;
} while (false);
$t67 = $l3 + 12; $t68 = $l6; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroPHP_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroPHP_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l3 + 8; $t70 = $l2; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$l11 = 0;
$l7 = (0 - $l10) & 0xFFFFFFFF;
$t71 = $l3 + 16; $t72 = $l7; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255); $__astroPHP_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroPHP_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroPHP_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = ($l8 === 0);
if ($t73) { break 1; }
$l12 = ($l4 + $l8) & 0xFFFFFFFF;
$l16 = (0 - $l10) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
$t74 = $l4; if ($t74 < 0 || $t74 + 1 > $__astroPHP_N) __oob($t74);
$l8 = __s8_32(ord($__astroPHP_M[$t74]));
$t75 = (__s32($l8) > __s32(4294967295));
if ($t75) { break 1; }
$t76 = $l4 + 1; if ($t76 < 0 || $t76 + 1 > $__astroPHP_N) __oob($t76);
$l9 = (ord($__astroPHP_M[$t76])) & 63;
$l10 = $l8 & 31;
do {
do {
$t77 = ($l8 > 4294967263);
if ($t77) { break 1; }
$l8 = (($l10 << (6 & 31)) & 0xFFFFFFFF) | $l9;
$l9 = ($l4 + 2) & 0xFFFFFFFF;
break 2;
} while (false);
$t78 = $l4 + 2; if ($t78 < 0 || $t78 + 1 > $__astroPHP_N) __oob($t78);
$l9 = (($l9 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroPHP_M[$t78])) & 63);
do {
$t79 = ($l8 >= 4294967280);
if ($t79) { break 1; }
$l8 = $l9 | (($l10 << (12 & 31)) & 0xFFFFFFFF);
$l9 = ($l4 + 3) & 0xFFFFFFFF;
break 2;
} while (false);
$t80 = $l4 + 3; if ($t80 < 0 || $t80 + 1 > $__astroPHP_N) __oob($t80);
$l8 = ((($l9 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroPHP_M[$t80])) & 63)) | ((($l10 << (18 & 31)) & 0xFFFFFFFF) & 1835008);
$l9 = ($l4 + 4) & 0xFFFFFFFF;
} while (false);
$l4 = ((($l11 - $l4) & 0xFFFFFFFF) + $l9) & 0xFFFFFFFF;
do {
$t81 = ($l8 === 931);
if ($t81) { break 1; }
$l11 = $l4;
$l4 = $l9;
break 3;
} while (false);
$t82 = f2940($l1, $l2, ($l16 + $l11) & 0xFFFFFFFF);
$l8 = $t82;
do {
$t83 = $l3 + 8; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$t84 = ((((unpack('V', $__astroPHP_M, $t83)[1]) - $l7) & 0xFFFFFFFF) > 1);
if ($t84) { break 1; }
f2936(($l3 + 8) & 0xFFFFFFFF, $l7, 2);
} while (false);
$t85 = $l3 + 12; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$l6 = unpack('V', $__astroPHP_M, $t85)[1];
$l10 = ($l6 + $l7) & 0xFFFFFFFF;
$t86 = $l10 + 1; $t87 = $l8 & 131; if ($t86 < 0 || $t86 + 1 > $__astroPHP_N) __oob($t86);
$__astroPHP_M[$t86] = chr($t87 & 255);
$t88 = $l10; $t89 = 207; if ($t88 < 0 || $t88 + 1 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255);
$l7 = ($l7 + 2) & 0xFFFFFFFF;
$t90 = $l3 + 16; $t91 = $l7; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$__astroPHP_M[$t90] = chr($t91 & 255); $__astroPHP_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroPHP_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroPHP_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$l11 = $l4;
$l4 = $l9;
break 3;
} while (false);
$l8 = $l8 & 255;
$t92 = ($l11 - $l4) & 0xFFFFFFFF;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l11 = ($t92 + $l4) & 0xFFFFFFFF;
$l4 = $l4;
} while (false);
f2998(($l3 + 20) & 0xFFFFFFFF, $l8);
do {
do {
$t93 = $l3 + 24; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$l8 = unpack('V', $__astroPHP_M, $t93)[1];
$t94 = $l8;
if ($t94) { break 1; }
do {
do {
$t95 = $l3 + 20; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$l8 = unpack('V', $__astroPHP_M, $t95)[1];
$l13 = (int)(($l8 < 128));
$t96 = ($l13 === 0);
if ($t96) { break 1; }
$l9 = 1;
break 2;
} while (false);
do {
$t97 = ($l8 >= 2048);
if ($t97) { break 1; }
$l9 = 2;
break 2;
} while (false);
$l9 = (($l8 < 65536)) ? 3 : 4;
} while (false);
do {
$t98 = $l3 + 8; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$t99 = ($l9 <= (((unpack('V', $__astroPHP_M, $t98)[1]) - $l7) & 0xFFFFFFFF));
if ($t99) { break 1; }
f2936(($l3 + 8) & 0xFFFFFFFF, $l7, $l9);
$t100 = $l3 + 12; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$l6 = unpack('V', $__astroPHP_M, $t100)[1];
} while (false);
$l10 = ($l6 + $l7) & 0xFFFFFFFF;
do {
do {
$t101 = $l13;
if ($t101) { break 1; }
$l13 = ($l8 & 63) | 4294967168;
$l14 = $l8 >> (6 & 31);
$t102 = ($l8 >= 2048);
if ($t102) { break 2; }
$t103 = $l10 + 1; $t104 = $l13; if ($t103 < 0 || $t103 + 1 > $__astroPHP_N) __oob($t103);
$__astroPHP_M[$t103] = chr($t104 & 255);
$t105 = $l10; $t106 = $l14 | 192; if ($t105 < 0 || $t105 + 1 > $__astroPHP_N) __oob($t105);
$__astroPHP_M[$t105] = chr($t106 & 255);
break 4;
} while (false);
$t107 = $l10; $t108 = $l8; if ($t107 < 0 || $t107 + 1 > $__astroPHP_N) __oob($t107);
$__astroPHP_M[$t107] = chr($t108 & 255);
break 3;
} while (false);
$l15 = $l8 >> (12 & 31);
$l14 = ($l14 & 63) | 4294967168;
do {
$t109 = ($l8 > 65535);
if ($t109) { break 1; }
$t110 = $l10 + 2; $t111 = $l13; if ($t110 < 0 || $t110 + 1 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255);
$t112 = $l10 + 1; $t113 = $l14; if ($t112 < 0 || $t112 + 1 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255);
$t114 = $l10; $t115 = $l15 | 224; if ($t114 < 0 || $t114 + 1 > $__astroPHP_N) __oob($t114);
$__astroPHP_M[$t114] = chr($t115 & 255);
break 3;
} while (false);
$t116 = $l10 + 3; $t117 = $l13; if ($t116 < 0 || $t116 + 1 > $__astroPHP_N) __oob($t116);
$__astroPHP_M[$t116] = chr($t117 & 255);
$t118 = $l10 + 2; $t119 = $l14; if ($t118 < 0 || $t118 + 1 > $__astroPHP_N) __oob($t118);
$__astroPHP_M[$t118] = chr($t119 & 255);
$t120 = $l10 + 1; $t121 = ($l15 & 63) | 4294967168; if ($t120 < 0 || $t120 + 1 > $__astroPHP_N) __oob($t120);
$__astroPHP_M[$t120] = chr($t121 & 255);
$t122 = $l10; $t123 = ($l8 >> (18 & 31)) | 4294967280; if ($t122 < 0 || $t122 + 1 > $__astroPHP_N) __oob($t122);
$__astroPHP_M[$t122] = chr($t123 & 255);
break 2;
} while (false);
$t124 = $l3 + 20; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$l9 = unpack('V', $__astroPHP_M, $t124)[1];
do {
do {
do {
do {
do {
$t125 = $l3 + 28; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$l10 = unpack('V', $__astroPHP_M, $t125)[1];
$t126 = $l10;
if ($t126) { break 1; }
do {
do {
$l13 = (int)(($l9 < 128));
$t127 = ($l13 === 0);
if ($t127) { break 1; }
$l10 = 1;
break 2;
} while (false);
do {
$t128 = ($l9 >= 2048);
if ($t128) { break 1; }
$l10 = 2;
break 2;
} while (false);
$l10 = (($l9 < 65536)) ? 3 : 4;
} while (false);
do {
$t129 = $l3 + 8; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$t130 = ($l10 <= (((unpack('V', $__astroPHP_M, $t129)[1]) - $l7) & 0xFFFFFFFF));
if ($t130) { break 1; }
f2936(($l3 + 8) & 0xFFFFFFFF, $l7, $l10);
$t131 = $l3 + 12; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
$l6 = unpack('V', $__astroPHP_M, $t131)[1];
} while (false);
$l6 = ($l6 + $l7) & 0xFFFFFFFF;
$t132 = $l13;
if ($t132) { break 2; }
$l13 = ($l9 & 63) | 4294967168;
$l14 = $l9 >> (6 & 31);
do {
$t133 = ($l9 >= 2048);
if ($t133) { break 1; }
$t134 = $l6 + 1; $t135 = $l13; if ($t134 < 0 || $t134 + 1 > $__astroPHP_N) __oob($t134);
$__astroPHP_M[$t134] = chr($t135 & 255);
$t136 = $l6; $t137 = $l14 | 192; if ($t136 < 0 || $t136 + 1 > $__astroPHP_N) __oob($t136);
$__astroPHP_M[$t136] = chr($t137 & 255);
break 6;
} while (false);
$l15 = $l9 >> (12 & 31);
$l14 = ($l14 & 63) | 4294967168;
do {
$t138 = ($l9 > 65535);
if ($t138) { break 1; }
$t139 = $l6 + 2; $t140 = $l13; if ($t139 < 0 || $t139 + 1 > $__astroPHP_N) __oob($t139);
$__astroPHP_M[$t139] = chr($t140 & 255);
$t141 = $l6 + 1; $t142 = $l14; if ($t141 < 0 || $t141 + 1 > $__astroPHP_N) __oob($t141);
$__astroPHP_M[$t141] = chr($t142 & 255);
$t143 = $l6; $t144 = $l15 | 224; if ($t143 < 0 || $t143 + 1 > $__astroPHP_N) __oob($t143);
$__astroPHP_M[$t143] = chr($t144 & 255);
break 6;
} while (false);
$t145 = $l6 + 3; $t146 = $l13; if ($t145 < 0 || $t145 + 1 > $__astroPHP_N) __oob($t145);
$__astroPHP_M[$t145] = chr($t146 & 255);
$t147 = $l6 + 2; $t148 = $l14; if ($t147 < 0 || $t147 + 1 > $__astroPHP_N) __oob($t147);
$__astroPHP_M[$t147] = chr($t148 & 255);
$t149 = $l6 + 1; $t150 = ($l15 & 63) | 4294967168; if ($t149 < 0 || $t149 + 1 > $__astroPHP_N) __oob($t149);
$__astroPHP_M[$t149] = chr($t150 & 255);
$t151 = $l6; $t152 = ($l9 >> (18 & 31)) | 4294967280; if ($t151 < 0 || $t151 + 1 > $__astroPHP_N) __oob($t151);
$__astroPHP_M[$t151] = chr($t152 & 255);
break 5;
} while (false);
do {
do {
$l14 = (int)(($l9 < 128));
$t153 = ($l14 === 0);
if ($t153) { break 1; }
$l13 = 1;
break 2;
} while (false);
do {
$t154 = ($l9 >= 2048);
if ($t154) { break 1; }
$l13 = 2;
break 2;
} while (false);
$l13 = (($l9 < 65536)) ? 3 : 4;
} while (false);
do {
$t155 = $l3 + 8; if ($t155 < 0 || $t155 + 4 > $__astroPHP_N) __oob($t155);
$t156 = ($l13 <= (((unpack('V', $__astroPHP_M, $t155)[1]) - $l7) & 0xFFFFFFFF));
if ($t156) { break 1; }
f2936(($l3 + 8) & 0xFFFFFFFF, $l7, $l13);
$t157 = $l3 + 12; if ($t157 < 0 || $t157 + 4 > $__astroPHP_N) __oob($t157);
$l6 = unpack('V', $__astroPHP_M, $t157)[1];
} while (false);
$l6 = ($l6 + $l7) & 0xFFFFFFFF;
$t158 = $l14;
if ($t158) { break 2; }
$l14 = ($l9 & 63) | 4294967168;
$l15 = $l9 >> (6 & 31);
do {
$t159 = ($l9 >= 2048);
if ($t159) { break 1; }
$t160 = $l6 + 1; $t161 = $l14; if ($t160 < 0 || $t160 + 1 > $__astroPHP_N) __oob($t160);
$__astroPHP_M[$t160] = chr($t161 & 255);
$t162 = $l6; $t163 = $l15 | 192; if ($t162 < 0 || $t162 + 1 > $__astroPHP_N) __oob($t162);
$__astroPHP_M[$t162] = chr($t163 & 255);
break 4;
} while (false);
$l17 = $l9 >> (12 & 31);
$l15 = ($l15 & 63) | 4294967168;
do {
$t164 = ($l9 > 65535);
if ($t164) { break 1; }
$t165 = $l6 + 2; $t166 = $l14; if ($t165 < 0 || $t165 + 1 > $__astroPHP_N) __oob($t165);
$__astroPHP_M[$t165] = chr($t166 & 255);
$t167 = $l6 + 1; $t168 = $l15; if ($t167 < 0 || $t167 + 1 > $__astroPHP_N) __oob($t167);
$__astroPHP_M[$t167] = chr($t168 & 255);
$t169 = $l6; $t170 = $l17 | 224; if ($t169 < 0 || $t169 + 1 > $__astroPHP_N) __oob($t169);
$__astroPHP_M[$t169] = chr($t170 & 255);
break 4;
} while (false);
$t171 = $l6 + 3; $t172 = $l14; if ($t171 < 0 || $t171 + 1 > $__astroPHP_N) __oob($t171);
$__astroPHP_M[$t171] = chr($t172 & 255);
$t173 = $l6 + 2; $t174 = $l15; if ($t173 < 0 || $t173 + 1 > $__astroPHP_N) __oob($t173);
$__astroPHP_M[$t173] = chr($t174 & 255);
$t175 = $l6 + 1; $t176 = ($l17 & 63) | 4294967168; if ($t175 < 0 || $t175 + 1 > $__astroPHP_N) __oob($t175);
$__astroPHP_M[$t175] = chr($t176 & 255);
$t177 = $l6; $t178 = ($l9 >> (18 & 31)) | 4294967280; if ($t177 < 0 || $t177 + 1 > $__astroPHP_N) __oob($t177);
$__astroPHP_M[$t177] = chr($t178 & 255);
break 3;
} while (false);
$t179 = $l6; $t180 = $l9; if ($t179 < 0 || $t179 + 1 > $__astroPHP_N) __oob($t179);
$__astroPHP_M[$t179] = chr($t180 & 255);
break 3;
} while (false);
$t181 = $l6; $t182 = $l9; if ($t181 < 0 || $t181 + 1 > $__astroPHP_N) __oob($t181);
$__astroPHP_M[$t181] = chr($t182 & 255);
} while (false);
$l7 = ($l13 + $l7) & 0xFFFFFFFF;
$t183 = $l3 + 16; $t184 = $l7; if ($t183 < 0 || $t183 + 4 > $__astroPHP_N) __oob($t183);
$__astroPHP_M[$t183] = chr($t184 & 255); $__astroPHP_M[$t183 + 1] = chr(($t184 >> 8) & 255); $__astroPHP_M[$t183 + 2] = chr(($t184 >> 16) & 255); $__astroPHP_M[$t183 + 3] = chr(($t184 >> 24) & 255);
do {
do {
$l14 = (int)(($l8 < 128));
$t185 = ($l14 === 0);
if ($t185) { break 1; }
$l9 = 1;
break 2;
} while (false);
do {
$t186 = ($l8 >= 2048);
if ($t186) { break 1; }
$l9 = 2;
break 2;
} while (false);
$l9 = (($l8 < 65536)) ? 3 : 4;
} while (false);
do {
$t187 = $l3 + 8; if ($t187 < 0 || $t187 + 4 > $__astroPHP_N) __oob($t187);
$t188 = ($l9 <= (((unpack('V', $__astroPHP_M, $t187)[1]) - $l7) & 0xFFFFFFFF));
if ($t188) { break 1; }
f2936(($l3 + 8) & 0xFFFFFFFF, $l7, $l9);
} while (false);
$t189 = $l3 + 12; if ($t189 < 0 || $t189 + 4 > $__astroPHP_N) __oob($t189);
$l6 = unpack('V', $__astroPHP_M, $t189)[1];
$l13 = ($l6 + $l7) & 0xFFFFFFFF;
do {
do {
$t190 = $l14;
if ($t190) { break 1; }
$l14 = ($l8 & 63) | 4294967168;
$l15 = $l8 >> (6 & 31);
do {
$t191 = ($l8 >= 2048);
if ($t191) { break 1; }
$t192 = $l13 + 1; $t193 = $l14; if ($t192 < 0 || $t192 + 1 > $__astroPHP_N) __oob($t192);
$__astroPHP_M[$t192] = chr($t193 & 255);
$t194 = $l13; $t195 = $l15 | 192; if ($t194 < 0 || $t194 + 1 > $__astroPHP_N) __oob($t194);
$__astroPHP_M[$t194] = chr($t195 & 255);
break 3;
} while (false);
$l17 = $l8 >> (12 & 31);
$l15 = ($l15 & 63) | 4294967168;
do {
$t196 = ($l8 > 65535);
if ($t196) { break 1; }
$t197 = $l13 + 2; $t198 = $l14; if ($t197 < 0 || $t197 + 1 > $__astroPHP_N) __oob($t197);
$__astroPHP_M[$t197] = chr($t198 & 255);
$t199 = $l13 + 1; $t200 = $l15; if ($t199 < 0 || $t199 + 1 > $__astroPHP_N) __oob($t199);
$__astroPHP_M[$t199] = chr($t200 & 255);
$t201 = $l13; $t202 = $l17 | 224; if ($t201 < 0 || $t201 + 1 > $__astroPHP_N) __oob($t201);
$__astroPHP_M[$t201] = chr($t202 & 255);
break 3;
} while (false);
$t203 = $l13 + 3; $t204 = $l14; if ($t203 < 0 || $t203 + 1 > $__astroPHP_N) __oob($t203);
$__astroPHP_M[$t203] = chr($t204 & 255);
$t205 = $l13 + 2; $t206 = $l15; if ($t205 < 0 || $t205 + 1 > $__astroPHP_N) __oob($t205);
$__astroPHP_M[$t205] = chr($t206 & 255);
$t207 = $l13 + 1; $t208 = ($l17 & 63) | 4294967168; if ($t207 < 0 || $t207 + 1 > $__astroPHP_N) __oob($t207);
$__astroPHP_M[$t207] = chr($t208 & 255);
$t209 = $l13; $t210 = ($l8 >> (18 & 31)) | 4294967280; if ($t209 < 0 || $t209 + 1 > $__astroPHP_N) __oob($t209);
$__astroPHP_M[$t209] = chr($t210 & 255);
break 2;
} while (false);
$t211 = $l13; $t212 = $l8; if ($t211 < 0 || $t211 + 1 > $__astroPHP_N) __oob($t211);
$__astroPHP_M[$t211] = chr($t212 & 255);
} while (false);
$l7 = ($l9 + $l7) & 0xFFFFFFFF;
$t213 = $l3 + 16; $t214 = $l7; if ($t213 < 0 || $t213 + 4 > $__astroPHP_N) __oob($t213);
$__astroPHP_M[$t213] = chr($t214 & 255); $__astroPHP_M[$t213 + 1] = chr(($t214 >> 8) & 255); $__astroPHP_M[$t213 + 2] = chr(($t214 >> 16) & 255); $__astroPHP_M[$t213 + 3] = chr(($t214 >> 24) & 255);
do {
do {
$l13 = (int)(($l10 < 128));
$t215 = ($l13 === 0);
if ($t215) { break 1; }
$l8 = 1;
break 2;
} while (false);
do {
$t216 = ($l10 >= 2048);
if ($t216) { break 1; }
$l8 = 2;
break 2;
} while (false);
$l8 = (($l10 < 65536)) ? 3 : 4;
} while (false);
do {
$t217 = $l3 + 8; if ($t217 < 0 || $t217 + 4 > $__astroPHP_N) __oob($t217);
$t218 = ($l8 <= (((unpack('V', $__astroPHP_M, $t217)[1]) - $l7) & 0xFFFFFFFF));
if ($t218) { break 1; }
f2936(($l3 + 8) & 0xFFFFFFFF, $l7, $l8);
$t219 = $l3 + 12; if ($t219 < 0 || $t219 + 4 > $__astroPHP_N) __oob($t219);
$l6 = unpack('V', $__astroPHP_M, $t219)[1];
} while (false);
$l9 = ($l6 + $l7) & 0xFFFFFFFF;
do {
do {
$t220 = $l13;
if ($t220) { break 1; }
$l13 = ($l10 & 63) | 4294967168;
$l14 = $l10 >> (6 & 31);
do {
$t221 = ($l10 >= 2048);
if ($t221) { break 1; }
$t222 = $l9 + 1; $t223 = $l13; if ($t222 < 0 || $t222 + 1 > $__astroPHP_N) __oob($t222);
$__astroPHP_M[$t222] = chr($t223 & 255);
$t224 = $l9; $t225 = $l14 | 192; if ($t224 < 0 || $t224 + 1 > $__astroPHP_N) __oob($t224);
$__astroPHP_M[$t224] = chr($t225 & 255);
break 3;
} while (false);
$l15 = $l10 >> (12 & 31);
$l14 = ($l14 & 63) | 4294967168;
do {
$t226 = ($l10 > 65535);
if ($t226) { break 1; }
$t227 = $l9 + 2; $t228 = $l13; if ($t227 < 0 || $t227 + 1 > $__astroPHP_N) __oob($t227);
$__astroPHP_M[$t227] = chr($t228 & 255);
$t229 = $l9 + 1; $t230 = $l14; if ($t229 < 0 || $t229 + 1 > $__astroPHP_N) __oob($t229);
$__astroPHP_M[$t229] = chr($t230 & 255);
$t231 = $l9; $t232 = $l15 | 224; if ($t231 < 0 || $t231 + 1 > $__astroPHP_N) __oob($t231);
$__astroPHP_M[$t231] = chr($t232 & 255);
break 3;
} while (false);
$t233 = $l9 + 3; $t234 = $l13; if ($t233 < 0 || $t233 + 1 > $__astroPHP_N) __oob($t233);
$__astroPHP_M[$t233] = chr($t234 & 255);
$t235 = $l9 + 2; $t236 = $l14; if ($t235 < 0 || $t235 + 1 > $__astroPHP_N) __oob($t235);
$__astroPHP_M[$t235] = chr($t236 & 255);
$t237 = $l9 + 1; $t238 = ($l15 & 63) | 4294967168; if ($t237 < 0 || $t237 + 1 > $__astroPHP_N) __oob($t237);
$__astroPHP_M[$t237] = chr($t238 & 255);
$t239 = $l9; $t240 = ($l10 >> (18 & 31)) | 4294967280; if ($t239 < 0 || $t239 + 1 > $__astroPHP_N) __oob($t239);
$__astroPHP_M[$t239] = chr($t240 & 255);
break 2;
} while (false);
$t241 = $l9; $t242 = $l10; if ($t241 < 0 || $t241 + 1 > $__astroPHP_N) __oob($t241);
$__astroPHP_M[$t241] = chr($t242 & 255);
} while (false);
$l7 = ($l8 + $l7) & 0xFFFFFFFF;
$t243 = $l3 + 16; $t244 = $l7; if ($t243 < 0 || $t243 + 4 > $__astroPHP_N) __oob($t243);
$__astroPHP_M[$t243] = chr($t244 & 255); $__astroPHP_M[$t243 + 1] = chr(($t244 >> 8) & 255); $__astroPHP_M[$t243 + 2] = chr(($t244 >> 16) & 255); $__astroPHP_M[$t243 + 3] = chr(($t244 >> 24) & 255);
break 3;
} while (false);
$l7 = ($l10 + $l7) & 0xFFFFFFFF;
$t245 = $l3 + 16; $t246 = $l7; if ($t245 < 0 || $t245 + 4 > $__astroPHP_N) __oob($t245);
$__astroPHP_M[$t245] = chr($t246 & 255); $__astroPHP_M[$t245 + 1] = chr(($t246 >> 8) & 255); $__astroPHP_M[$t245 + 2] = chr(($t246 >> 16) & 255); $__astroPHP_M[$t245 + 3] = chr(($t246 >> 24) & 255);
do {
do {
$l13 = (int)(($l8 < 128));
$t247 = ($l13 === 0);
if ($t247) { break 1; }
$l9 = 1;
break 2;
} while (false);
do {
$t248 = ($l8 >= 2048);
if ($t248) { break 1; }
$l9 = 2;
break 2;
} while (false);
$l9 = (($l8 < 65536)) ? 3 : 4;
} while (false);
do {
$t249 = $l3 + 8; if ($t249 < 0 || $t249 + 4 > $__astroPHP_N) __oob($t249);
$t250 = ($l9 <= (((unpack('V', $__astroPHP_M, $t249)[1]) - $l7) & 0xFFFFFFFF));
if ($t250) { break 1; }
f2936(($l3 + 8) & 0xFFFFFFFF, $l7, $l9);
} while (false);
$t251 = $l3 + 12; if ($t251 < 0 || $t251 + 4 > $__astroPHP_N) __oob($t251);
$l6 = unpack('V', $__astroPHP_M, $t251)[1];
$l10 = ($l6 + $l7) & 0xFFFFFFFF;
do {
do {
$t252 = $l13;
if ($t252) { break 1; }
$l13 = ($l8 & 63) | 4294967168;
$l14 = $l8 >> (6 & 31);
do {
$t253 = ($l8 >= 2048);
if ($t253) { break 1; }
$t254 = $l10 + 1; $t255 = $l13; if ($t254 < 0 || $t254 + 1 > $__astroPHP_N) __oob($t254);
$__astroPHP_M[$t254] = chr($t255 & 255);
$t256 = $l10; $t257 = $l14 | 192; if ($t256 < 0 || $t256 + 1 > $__astroPHP_N) __oob($t256);
$__astroPHP_M[$t256] = chr($t257 & 255);
break 3;
} while (false);
$l15 = $l8 >> (12 & 31);
$l14 = ($l14 & 63) | 4294967168;
do {
$t258 = ($l8 > 65535);
if ($t258) { break 1; }
$t259 = $l10 + 2; $t260 = $l13; if ($t259 < 0 || $t259 + 1 > $__astroPHP_N) __oob($t259);
$__astroPHP_M[$t259] = chr($t260 & 255);
$t261 = $l10 + 1; $t262 = $l14; if ($t261 < 0 || $t261 + 1 > $__astroPHP_N) __oob($t261);
$__astroPHP_M[$t261] = chr($t262 & 255);
$t263 = $l10; $t264 = $l15 | 224; if ($t263 < 0 || $t263 + 1 > $__astroPHP_N) __oob($t263);
$__astroPHP_M[$t263] = chr($t264 & 255);
break 3;
} while (false);
$t265 = $l10 + 3; $t266 = $l13; if ($t265 < 0 || $t265 + 1 > $__astroPHP_N) __oob($t265);
$__astroPHP_M[$t265] = chr($t266 & 255);
$t267 = $l10 + 2; $t268 = $l14; if ($t267 < 0 || $t267 + 1 > $__astroPHP_N) __oob($t267);
$__astroPHP_M[$t267] = chr($t268 & 255);
$t269 = $l10 + 1; $t270 = ($l15 & 63) | 4294967168; if ($t269 < 0 || $t269 + 1 > $__astroPHP_N) __oob($t269);
$__astroPHP_M[$t269] = chr($t270 & 255);
$t271 = $l10; $t272 = ($l8 >> (18 & 31)) | 4294967280; if ($t271 < 0 || $t271 + 1 > $__astroPHP_N) __oob($t271);
$__astroPHP_M[$t271] = chr($t272 & 255);
break 2;
} while (false);
$t273 = $l10; $t274 = $l8; if ($t273 < 0 || $t273 + 1 > $__astroPHP_N) __oob($t273);
$__astroPHP_M[$t273] = chr($t274 & 255);
} while (false);
$l7 = ($l9 + $l7) & 0xFFFFFFFF;
$t275 = $l3 + 16; $t276 = $l7; if ($t275 < 0 || $t275 + 4 > $__astroPHP_N) __oob($t275);
$__astroPHP_M[$t275] = chr($t276 & 255); $__astroPHP_M[$t275 + 1] = chr(($t276 >> 8) & 255); $__astroPHP_M[$t275 + 2] = chr(($t276 >> 16) & 255); $__astroPHP_M[$t275 + 3] = chr(($t276 >> 24) & 255);
break 2;
} while (false);
$l7 = ($l9 + $l7) & 0xFFFFFFFF;
$t277 = $l3 + 16; $t278 = $l7; if ($t277 < 0 || $t277 + 4 > $__astroPHP_N) __oob($t277);
$__astroPHP_M[$t277] = chr($t278 & 255); $__astroPHP_M[$t277 + 1] = chr(($t278 >> 8) & 255); $__astroPHP_M[$t277 + 2] = chr(($t278 >> 16) & 255); $__astroPHP_M[$t277 + 3] = chr(($t278 >> 24) & 255);
} while (false);
$t279 = ($l4 !== $l12);
if ($t279) { continue 1; }
break;
}
} while (false);
$t280 = $l3 + 16; if ($t280 < 0 || $t280 + 4 > $__astroPHP_N) __oob($t280);
$t281 = $l0 + 8; $t282 = unpack('V', $__astroPHP_M, $t280)[1]; if ($t281 < 0 || $t281 + 4 > $__astroPHP_N) __oob($t281);
$__astroPHP_M[$t281] = chr($t282 & 255); $__astroPHP_M[$t281 + 1] = chr(($t282 >> 8) & 255); $__astroPHP_M[$t281 + 2] = chr(($t282 >> 16) & 255); $__astroPHP_M[$t281 + 3] = chr(($t282 >> 24) & 255);
$t283 = $l3 + 8; if ($t283 < 0 || $t283 + 8 > $__astroPHP_N) __oob($t283);
$t284 = $l0; $t285 = unpack('P', $__astroPHP_M, $t283)[1]; if ($t284 < 0 || $t284 + 8 > $__astroPHP_N) __oob($t284);
__st64($__astroPHP_M, $t284, $t285);
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
return;
} while (false);
f2937($l4, $l2);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2940($l0, $l1, $l2) {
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
$l3 = 963;
do {
do {
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
do {
do {
$t1 = ($l2 < $l1);
if ($t1) { break 1; }
$t2 = ($l2 === $l1);
if ($t2) { break 2; }
break 5;
} while (false);
$t3 = (($l0 + $l2) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = (__s32((__s8_32(ord($__astroPHP_M[$t3])))) < __s32(4294967232));
if ($t4) { break 4; }
} while (false);
$l4 = ($l0 + $l2) & 0xFFFFFFFF;
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
do {
do {
do {
$l5 = ($l4 + 4294967295) & 0xFFFFFFFF;
$t5 = $l5; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$l6 = __s8_32(ord($__astroPHP_M[$t5]));
$t6 = (__s32($l6) > __s32(4294967295));
if ($t6) { break 1; }
do {
do {
$l7 = ($l4 + 4294967294) & 0xFFFFFFFF;
$t7 = $l7; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l5 = ord($__astroPHP_M[$t7]);
$l8 = __s8_32($l5 & 255);
$t8 = (__s32($l8) < __s32(4294967232));
if ($t8) { break 1; }
$l5 = $l5 & 31;
$l4 = $l7;
break 2;
} while (false);
do {
do {
$l7 = ($l4 + 4294967293) & 0xFFFFFFFF;
$t9 = $l7; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$l5 = ord($__astroPHP_M[$t9]);
$l9 = __s8_32($l5 & 255);
$t10 = (__s32($l9) <= __s32(4294967231));
if ($t10) { break 1; }
$l5 = $l5 & 15;
$l4 = $l7;
break 2;
} while (false);
$l4 = ($l4 + 4294967292) & 0xFFFFFFFF;
$t11 = $l4; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$l5 = ((((ord($__astroPHP_M[$t11])) & 7) << (6 & 31)) & 0xFFFFFFFF) | ($l9 & 63);
} while (false);
$l5 = (($l5 << (6 & 31)) & 0xFFFFFFFF) | ($l8 & 63);
} while (false);
$l6 = (($l5 << (6 & 31)) & 0xFFFFFFFF) | ($l6 & 63);
$t12 = ($l5 >= 2);
if ($t12) { break 2; }
$l5 = $l4;
} while (false);
$l4 = ($l6 + 4294967257) & 0xFFFFFFFF;
$t13 = ($l4 <= 19);
if ($t13) { break 2; }
break 3;
} while (false);
$t14 = ($l6 <= 167);
if ($t14) { break 3; }
$t15 = f2999($l6);
$t16 = $t15;
if ($t16) { break 4; }
break 3;
} while (false);
$t17 = ((((1 << ($l4 & 31)) & 0xFFFFFFFF) & 524417) === 0);
if ($t17) { break 1; }
$l4 = $l5;
break 3;
} while (false);
$l4 = $l5;
$t18 = ($l6 + 4294967202) & 0xFFFFFFFF;
if ($t18 === 0) { break 2; } elseif ($t18 === 1) { break 1; } elseif ($t18 === 2) { break 2; } else { break 1; }
} while (false);
do {
$t19 = (((($l6 & 2097119) + 4294967231) & 0xFFFFFFFF) < 26);
if ($t19) { break 1; }
$t20 = ($l6 < 170);
if ($t20) { break 6; }
$t21 = f3001($l6);
$t22 = $t21;
if ($t22) { break 1; }
$t23 = f3002($l6);
$t24 = $t23;
if ($t24) { break 1; }
$t25 = ($l6 < 453);
if ($t25) { break 6; }
$t26 = f3000($l6);
$t27 = ($t26 === 0);
if ($t27) { break 6; }
} while (false);
$l4 = ($l2 + 2) & 0xFFFFFFFF;
$t28 = ($l4 === 0);
if ($t28) { break 4; }
$t29 = ($l4 < $l1);
if ($t29) { break 3; }
$t30 = ($l4 === $l1);
if ($t30) { break 4; }
break 6;
} while (false);
$t31 = ($l0 !== $l4);
if ($t31) { continue 1; }
break 4;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t32 = (($l0 + $l4) & 0xFFFFFFFF); if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$t33 = (__s32((__s8_32(ord($__astroPHP_M[$t32])))) < __s32(4294967232));
if ($t33) { break 3; }
} while (false);
$l3 = 962;
$t34 = ($l4 === $l1);
if ($t34) { break 1; }
$l7 = ($l0 + $l1) & 0xFFFFFFFF;
$l4 = ($l0 + $l4) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
do {
$t35 = $l4; if ($t35 < 0 || $t35 + 1 > $__astroPHP_N) __oob($t35);
$l6 = __s8_32(ord($__astroPHP_M[$t35]));
$t36 = (__s32($l6) <= __s32(4294967295));
if ($t36) { break 1; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l6 = $l6 & 255;
break 2;
} while (false);
$t37 = $l4 + 1; if ($t37 < 0 || $t37 + 1 > $__astroPHP_N) __oob($t37);
$l5 = (ord($__astroPHP_M[$t37])) & 63;
$l0 = $l6 & 31;
do {
do {
$t38 = ($l6 > 4294967263);
if ($t38) { break 1; }
$l6 = (($l0 << (6 & 31)) & 0xFFFFFFFF) | $l5;
$l4 = ($l4 + 2) & 0xFFFFFFFF;
break 2;
} while (false);
$t39 = $l4 + 2; if ($t39 < 0 || $t39 + 1 > $__astroPHP_N) __oob($t39);
$l5 = (($l5 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroPHP_M[$t39])) & 63);
do {
$t40 = ($l6 >= 4294967280);
if ($t40) { break 1; }
$l6 = $l5 | (($l0 << (12 & 31)) & 0xFFFFFFFF);
$l4 = ($l4 + 3) & 0xFFFFFFFF;
break 2;
} while (false);
$t41 = $l4 + 3; if ($t41 < 0 || $t41 + 1 > $__astroPHP_N) __oob($t41);
$l6 = ((($l5 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroPHP_M[$t41])) & 63)) | ((($l0 << (18 & 31)) & 0xFFFFFFFF) & 1835008);
$l4 = ($l4 + 4) & 0xFFFFFFFF;
} while (false);
$t42 = ($l6 < 128);
if ($t42) { break 1; }
$t43 = ($l6 <= 167);
if ($t43) { break 2; }
$t44 = f2999($l6);
$t45 = $t44;
if ($t45) { break 3; }
break 2;
} while (false);
do {
$l5 = ($l6 + 4294967257) & 0xFFFFFFFF;
$t46 = ($l5 > 19);
if ($t46) { break 1; }
$t47 = ((1 << ($l5 & 31)) & 0xFFFFFFFF) & 524417;
if ($t47) { break 3; }
} while (false);
$t48 = ($l6 + 4294967202) & 0xFFFFFFFF;
if ($t48 === 0) { break 2; } elseif ($t48 === 1) { break 1; } elseif ($t48 === 2) { break 2; } else { break 1; }
} while (false);
do {
$t49 = (((($l6 & 2097119) + 4294967231) & 0xFFFFFFFF) < 26);
if ($t49) { break 1; }
$t50 = ($l6 < 170);
if ($t50) { break 4; }
$t51 = f3001($l6);
$t52 = $t51;
if ($t52) { break 1; }
$t53 = f3002($l6);
$t54 = $t53;
if ($t54) { break 1; }
$t55 = ($l6 < 453);
if ($t55) { break 4; }
$t56 = f3000($l6);
$t57 = ($t56 === 0);
if ($t57) { break 4; }
} while (false);
$s0 = 963;
return $s0;
} while (false);
$t58 = ($l4 !== $l7);
if ($t58) { continue 1; }
break;
}
} while (false);
$s0 = $l3;
return $s0;
} while (false);
f2984($l0, $l1, $l4, $l1, 1138132);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2984($l0, $l1, 0, $l2, 1138116);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2941($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
f2914($l1, $l0);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2942($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = $l2;
$l2 = ($l2 << (1 & 31)) & 0xFFFFFFFF;
$l2 = (($l2 > 8)) ? $l2 : 8;
f2938(($l1 + 4) & 0xFFFFFFFF, $t2, unpack('V', $__astroPHP_M, $t1)[1], $l2);
do {
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ((unpack('V', $__astroPHP_M, $t3)[1]) !== 1);
if ($t4) { break 1; }
$t5 = $l1 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1 + 12; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
f2937(unpack('V', $__astroPHP_M, $t5)[1], unpack('V', $__astroPHP_M, $t6)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t7 = $l1 + 8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l3 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l0; $t9 = $l2; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0 + 4; $t11 = $l3; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2943() {
\AstroPHP\Internal\Budget::enter();
try {
f2957(1138096, 35, 1138148);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2944($l0, $l1, $l2) {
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
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
do {
do {
do {
do {
do {
$t0 = (($l2 & 1) === 0);
if ($t0) { break 1; }
$l4 = $l2 >> (1 & 31);
break 2;
} while (false);
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l4 = ord($__astroPHP_M[$t1]);
$t2 = ($l4 === 0);
if ($t2) { break 2; }
$l5 = 0;
$l6 = $l1;
$l7 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = ($l6 + 1) & 0xFFFFFFFF;
do {
do {
$t3 = (__s32((__s8_32($l4 & 255))) > __s32(4294967295));
if ($t3) { break 1; }
do {
$t4 = (($l4 & 255) !== 128);
if ($t4) { break 1; }
$t5 = $l6; if ($t5 < 0 || $t5 + 2 > $__astroPHP_N) __oob($t5);
$l4 = (ord($__astroPHP_M[$t5]) | (ord($__astroPHP_M[$t5 + 1]) << 8));
$l5 = ($l5 + $l4) & 0xFFFFFFFF;
$l6 = ((($l6 + $l4) & 0xFFFFFFFF) + 2) & 0xFFFFFFFF;
break 3;
} while (false);
$l8 = __rotl32(($l4 & 3), 32 - (8 & 31));
$l6 = ((((($l6 + ((((($l8 << (5 & 31)) & 0xFFFFFFFF) & 1073741824) | (($l8 << (7 & 31)) & 0xFFFFFFFF)) >> (29 & 31))) & 0xFFFFFFFF) + (($l4 >> (1 & 31)) & 2)) & 0xFFFFFFFF) + (($l4 >> (2 & 31)) & 2)) & 0xFFFFFFFF;
$l7 = ((int)(($l5 === 0))) | $l7;
break 2;
} while (false);
$l4 = $l4 & 255;
$l6 = ($l6 + $l4) & 0xFFFFFFFF;
$l5 = ($l5 + $l4) & 0xFFFFFFFF;
} while (false);
$t6 = $l6; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l4 = ord($__astroPHP_M[$t6]);
$t7 = $l4;
if ($t7) { continue 1; }
break;
}
$l4 = 0;
$t8 = $l7 & ((int)(($l5 < 16)));
if ($t8) { break 1; }
$l7 = 0;
$l4 = ($l5 << (1 & 31)) & 0xFFFFFFFF;
$t9 = (__s32($l4) < __s32(0));
if ($t9) { break 5; }
} while (false);
$t10 = $l4;
if ($t10) { break 2; }
} while (false);
$l6 = 1;
$l4 = 0;
break 2;
} while (false);
f142();
$l7 = 1;
$t11 = f138($l4, 1);
$l6 = $t11;
$t12 = ($l6 === 0);
if ($t12) { break 2; }
} while (false);
$t13 = $l3 + 8; $t14 = 0; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l3 + 4; $t16 = $l6; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l3; $t18 = $l4; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = f2956($l3, 1138164, $l1, $l2);
$t20 = ($t19 === 0);
if ($t20) { break 2; }
f2990(1138204, 86, ($l3 + 15) & 0xFFFFFFFF, 1138188, 1138292);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2937($l7, $l4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t21 = $l3 + 8; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = $l0 + 8; $t23 = unpack('V', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l3; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$t25 = $l0; $t26 = unpack('P', $__astroPHP_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2945($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
do {
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l2;
if ($t1) { break 1; }
$l1 = 1;
break 2;
} while (false);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
f142();
$t3 = f138($l2, 1);
$l1 = $t3;
$t4 = ($l1 === 0);
if ($t4) { break 2; }
$t5 = ($l2 === 0);
if ($t5) { break 1; }
__copy($__astroPHP_M, $l1, $l3, $l2);
} while (false);
$t6 = $l0 + 8; $t7 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0 + 4; $t9 = $l1; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0; $t11 = $l2; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
return;
} while (false);
f2937(1, $l2);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2946($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f2980($l1, 1138308, 5);
return $t0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2947($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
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
do {
$t3 = $l0; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ($l3 <= (((unpack('V', $__astroPHP_M, $t3)[1]) - $l2) & 0xFFFFFFFF));
if ($t4) { break 1; }
f2936($l0, $l2, $l3);
} while (false);
$t5 = $l0 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l4 = ((unpack('V', $__astroPHP_M, $t5)[1]) + $l2) & 0xFFFFFFFF;
do {
do {
$t6 = ($l1 < 128);
if ($t6) { break 1; }
$l5 = ($l1 & 63) | 4294967168;
$l6 = $l1 >> (6 & 31);
do {
$t7 = ($l1 >= 2048);
if ($t7) { break 1; }
$t8 = $l4 + 1; $t9 = $l5; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255);
$t10 = $l4; $t11 = $l6 | 192; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255);
break 3;
} while (false);
$l7 = $l1 >> (12 & 31);
$l6 = ($l6 & 63) | 4294967168;
do {
$t12 = ($l1 > 65535);
if ($t12) { break 1; }
$t13 = $l4 + 2; $t14 = $l5; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255);
$t15 = $l4 + 1; $t16 = $l6; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255);
$t17 = $l4; $t18 = $l7 | 224; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255);
break 3;
} while (false);
$t19 = $l4 + 3; $t20 = $l5; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255);
$t21 = $l4 + 2; $t22 = $l6; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255);
$t23 = $l4 + 1; $t24 = ($l7 & 63) | 4294967168; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255);
$t25 = $l4; $t26 = ($l1 >> (18 & 31)) | 4294967280; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255);
break 2;
} while (false);
$t27 = $l4; $t28 = $l1; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255);
} while (false);
$t29 = $l0 + 8; $t30 = ($l3 + $l2) & 0xFFFFFFFF; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
return 0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2948($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l2 <= (((unpack('V', $__astroPHP_M, $t0)[1]) - $l3) & 0xFFFFFFFF));
if ($t2) { break 1; }
f2936($l0, $l3, $l2);
$t3 = $l0 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l3 = unpack('V', $__astroPHP_M, $t3)[1];
break 2;
} while (false);
$t4 = ($l2 === 0);
if ($t4) { break 2; }
} while (false);
$t5 = ($l2 === 0);
if ($t5) { break 1; }
$t6 = $l0 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
__copy($__astroPHP_M, ((unpack('V', $__astroPHP_M, $t6)[1]) + $l3) & 0xFFFFFFFF, $l1, $l2);
} while (false);
$t7 = $l0 + 8; $t8 = ($l3 + $l2) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
return 0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

