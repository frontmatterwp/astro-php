<?php
namespace AstroPHP\Internal\Generated;
function f715($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = 1;
do {
do {
$l1 = ($l2 + $l1) & 0xFFFFFFFF;
$t0 = ($l1 < $l2);
if ($t0) { break 1; }
$l3 = 1;
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$l2 = ($l4 << (1 & 31)) & 0xFFFFFFFF;
$l2 = (($l2 > $l1)) ? $l2 : $l1;
$t2 = ($l2 > 26843545);
if ($t2) { break 1; }
$l3 = __mul32($l2, 80);
do {
do {
$t3 = ($l4 === 0);
if ($t3) { break 1; }
$t4 = $l0 + 12; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l0; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = f2664(unpack('V', $__astroPHP_M, $t4)[1], unpack('V', $__astroPHP_M, $t5)[1], 4, __mul32($l4, 80), 4, $l3);
$l1 = $t6;
break 2;
} while (false);
do {
$t7 = $l0 + 12; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l5 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l5 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l4 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l4 + 16; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l1 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = ($l3 > $l1);
if ($t10) { break 1; }
$l1 = (($l1 - $l3) & 0xFFFFFFFF) & 4294967292;
$t11 = $l4; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = ($l1 < (unpack('V', $__astroPHP_M, $t11)[1]));
if ($t12) { break 1; }
$t13 = $l4 + 16; $t14 = $l1; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
break 2;
} while (false);
$t15 = f2853($l5, 4, $l3);
$l1 = $t15;
$t16 = ($l1 === 0);
if ($t16) { break 3; }
} while (false);
$t17 = $l0 + 8; $t18 = $l2; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = $l1; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$l3 = 2;
} while (false);
$s0 = $l3;
return $s0;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f716($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
do {
do {
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l2 !== (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 1; }
$t3 = f341($l0, $l2, 1);
$t4 = (($t3 & 255) !== 2);
if ($t4) { break 2; }
$t5 = $l0 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l2 = unpack('V', $__astroPHP_M, $t5)[1];
} while (false);
$t6 = $l0 + 4; $t7 = ($l2 + 1) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l0 = ((unpack('V', $__astroPHP_M, $t8)[1]) + (($l2 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t9 = $l1; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l0; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l1 + 8; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$t13 = $l0 + 8; $t14 = unpack('P', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$t15 = $l1 + 16; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$t16 = $l0 + 16; $t17 = unpack('P', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$t18 = $l1 + 24; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$t19 = $l0 + 24; $t20 = unpack('P', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
return;
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f717($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
do {
do {
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l2 !== (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 1; }
$t3 = f289($l0, $l2, 1);
$t4 = (($t3 & 255) !== 2);
if ($t4) { break 2; }
$t5 = $l0 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l2 = unpack('V', $__astroPHP_M, $t5)[1];
} while (false);
$t6 = $l0; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
__copy($__astroPHP_M, ((unpack('V', $__astroPHP_M, $t6)[1]) + (__mul32($l2, 36))) & 0xFFFFFFFF, $l1, 36);
$t7 = $l0 + 4; $t8 = ($l2 + 1) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
return;
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f718($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f2604(($l2 + 8) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l2 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
f719($l0, $l4);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
do {
$l6 = ($l4 << (3 & 31)) & 0xFFFFFFFF;
$t3 = ($l6 === 0);
if ($t3) { break 1; }
$t4 = $l0; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
__copy($__astroPHP_M, ((unpack('V', $__astroPHP_M, $t4)[1]) + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l3, $l6);
} while (false);
$t5 = $l1 + 4; $t6 = 0; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0 + 4; $t8 = ($l5 + $l4) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f719($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l1 <= (((unpack('V', $__astroPHP_M, $t0)[1]) - $l2) & 0xFFFFFFFF));
if ($t2) { break 1; }
f636($l0, $l2, $l1);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f720($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = 1;
do {
do {
$l1 = ($l2 + $l1) & 0xFFFFFFFF;
$t0 = ($l1 < $l2);
if ($t0) { break 1; }
$l3 = 1;
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$l2 = ($l4 << (1 & 31)) & 0xFFFFFFFF;
$l2 = (($l2 > $l1)) ? $l2 : $l1;
$t2 = ($l2 > 76695844);
if ($t2) { break 1; }
$l3 = __mul32($l2, 28);
do {
do {
$t3 = ($l4 === 0);
if ($t3) { break 1; }
$t4 = $l0 + 12; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l0; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = f2664(unpack('V', $__astroPHP_M, $t4)[1], unpack('V', $__astroPHP_M, $t5)[1], 4, __mul32($l4, 28), 4, $l3);
$l1 = $t6;
break 2;
} while (false);
do {
$t7 = $l0 + 12; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l5 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l5 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l4 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l4 + 16; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l1 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = ($l3 > $l1);
if ($t10) { break 1; }
$l1 = (($l1 - $l3) & 0xFFFFFFFF) & 4294967292;
$t11 = $l4; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = ($l1 < (unpack('V', $__astroPHP_M, $t11)[1]));
if ($t12) { break 1; }
$t13 = $l4 + 16; $t14 = $l1; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
break 2;
} while (false);
$t15 = f2853($l5, 4, $l3);
$l1 = $t15;
$t16 = ($l1 === 0);
if ($t16) { break 3; }
} while (false);
$t17 = $l0 + 8; $t18 = $l2; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = $l1; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$l3 = 2;
} while (false);
$s0 = $l3;
return $s0;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f721($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = 1;
do {
do {
$l1 = ($l2 + $l1) & 0xFFFFFFFF;
$t0 = ($l1 < $l2);
if ($t0) { break 1; }
$l3 = 1;
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$l2 = ($l4 << (1 & 31)) & 0xFFFFFFFF;
$l2 = (($l2 > $l1)) ? $l2 : $l1;
$t2 = ($l2 > 35791394);
if ($t2) { break 1; }
$l3 = __mul32($l2, 60);
do {
do {
$t3 = ($l4 === 0);
if ($t3) { break 1; }
$t4 = $l0 + 12; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l0; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = f2664(unpack('V', $__astroPHP_M, $t4)[1], unpack('V', $__astroPHP_M, $t5)[1], 4, __mul32($l4, 60), 4, $l3);
$l1 = $t6;
break 2;
} while (false);
do {
$t7 = $l0 + 12; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l5 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l5 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l4 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l4 + 16; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l1 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = ($l3 > $l1);
if ($t10) { break 1; }
$l1 = (($l1 - $l3) & 0xFFFFFFFF) & 4294967292;
$t11 = $l4; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = ($l1 < (unpack('V', $__astroPHP_M, $t11)[1]));
if ($t12) { break 1; }
$t13 = $l4 + 16; $t14 = $l1; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
break 2;
} while (false);
$t15 = f2853($l5, 4, $l3);
$l1 = $t15;
$t16 = ($l1 === 0);
if ($t16) { break 3; }
} while (false);
$t17 = $l0 + 8; $t18 = $l2; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = $l1; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$l3 = 2;
} while (false);
$s0 = $l3;
return $s0;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f722($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l4 = 0;
do {
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l2 >= $l3);
if ($t1) { break 1; }
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = ((unpack('V', $__astroPHP_M, $t2)[1]) + (__mul32($l2, 24))) & 0xFFFFFFFF;
$t3 = $l4; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$t4 = $l0; $t5 = unpack('P', $__astroPHP_M, $t3)[1]; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
__st64($__astroPHP_M, $t4, $t5);
$t6 = $l4 + 8; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$t7 = $l0 + 8; $t8 = unpack('P', $__astroPHP_M, $t6)[1]; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
__st64($__astroPHP_M, $t7, $t8);
$t9 = $l4 + 16; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l0 + 16; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
do {
$l2 = __mul32((($l3 + ($l2 ^ 4294967295)) & 0xFFFFFFFF), 24);
$t12 = ($l2 === 0);
if ($t12) { break 1; }
__copy($__astroPHP_M, $l4, ($l4 + 24) & 0xFFFFFFFF, $l2);
} while (false);
$t13 = $l1 + 4; $t14 = ($l3 + 4294967295) & 0xFFFFFFFF; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
return;
} while (false);
f2953(1065164, 29, 1065196);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f723($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
do {
do {
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l2;
if ($t1) { break 1; }
$l1 = 255;
break 2;
} while (false);
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t2 = $l1 + 4; $t3 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l1 = ((unpack('V', $__astroPHP_M, $t4)[1]) + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l2 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l1; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l1 = ord($__astroPHP_M[$t6]);
} while (false);
$t7 = $l0 + 4; $t8 = $l2; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0; $t10 = $l1; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f724($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1;
if ($t1) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t2 = $l0 + 8; $t3 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = (((unpack('V', $__astroPHP_M, $t4)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
return unpack('V', $__astroPHP_M, $t5)[1];
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f725($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$l4 = 0;
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$t2 = (((unpack('P', $__astroPHP_M, $t1)[1]) & 256) !== 0);
if ($t2) { break 1; }
$t3 = $l3;
if ($t3) { break 2; }
} while (false);
$t4 = $l1 + 304; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l1 + 308; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
f522(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t4)[1], unpack('V', $__astroPHP_M, $t5)[1], $l3, 1067768);
do {
$t6 = $l2 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l1 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l2 + 12; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l5 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = f2825($l1, $l5, 1067784, 7);
$t9 = $t8;
if ($t9) { break 1; }
$t10 = f2825($l1, $l5, 1067791, 7);
$t11 = $t10;
if ($t11) { break 1; }
$t12 = f2825($l1, $l5, 1067798, 7);
$t13 = $t12;
if ($t13) { break 1; }
$t14 = f2825($l1, $l5, 1067805, 7);
$t15 = ($t14 === 0);
if ($t15) { break 2; }
} while (false);
$t16 = $l0 + 4; $t17 = $l3; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l0 + 8; $t19 = ($l3 + 7) & 0xFFFFFFFF; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$l4 = 1;
} while (false);
$t20 = $l0; $t21 = $l4; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f726($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroPHP_G0 - 112) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f346(($l2 + 16) & 0xFFFFFFFF, $l1);
$l3 = 0;
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
f337($l1);
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) === 0);
if ($t1) { break 2; }
f725(($l2 + 100) & 0xFFFFFFFF, $l1);
$t2 = $l2 + 100; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = ((unpack('V', $__astroPHP_M, $t2)[1]) === 0);
if ($t3) { continue 1; }
$t4 = $l1 + 304; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l1 + 308; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1 + 288; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
f522(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t4)[1], unpack('V', $__astroPHP_M, $t5)[1], unpack('V', $__astroPHP_M, $t6)[1], 1067812);
do {
do {
$t7 = $l2 + 8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l4 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l2 + 12; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l5 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = f2825($l4, $l5, 1067791, 7);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
$t11 = ($l3 === 0);
if ($t11) { break 2; }
} while (false);
$t12 = f2825($l4, $l5, 1067798, 7);
$t13 = ($t12 === 0);
if ($t13) { continue 2; }
$t14 = $l0 + 4; $t15 = $l6; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$t16 = $l0; $t17 = $l3; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l2 + 100; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$t19 = $l0 + 12; $t20 = unpack('P', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
$t21 = $l2 + 108; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = $l0 + 20; $t23 = unpack('V', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
f348($l1, ($l2 + 16) & 0xFFFFFFFF);
break 4;
} while (false);
$l3 = 1;
$t24 = $l2 + 104; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$l6 = unpack('P', $__astroPHP_M, $t24)[1];
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f348($l1, ($l2 + 16) & 0xFFFFFFFF);
$t25 = $l0 + 12; $t26 = 0; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l0 + 4; $t28 = $l6; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
__st64($__astroPHP_M, $t27, $t28);
$t29 = $l0; $t30 = $l3; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 112) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f727($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = f447(1071930, 23);
$l5 = $t0;
f391(($l4 + 8) & 0xFFFFFFFF, $l0, $l1, 1071953, 69);
$t1 = f448($l5, ($l4 + 8) & 0xFFFFFFFF);
$t2 = f2633($t1, 1072022, 584);
$l1 = $t2;
do {
do {
$t3 = $l2; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ((unpack('V', $__astroPHP_M, $t3)[1]) !== 1);
if ($t4) { break 1; }
$t5 = $l2 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l2 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
f393(($l4 + 8) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t5)[1], unpack('V', $__astroPHP_M, $t6)[1], 1072606, 54);
$t7 = f448($l1, ($l4 + 8) & 0xFFFFFFFF);
$l2 = $t7;
break 2;
} while (false);
$t8 = f2633($l1, 1072660, 158);
$l2 = $t8;
} while (false);
do {
$t9 = $l3; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = ((unpack('V', $__astroPHP_M, $t9)[1]) !== 1);
if ($t10) { break 1; }
$t11 = $l3 + 4; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = $l3 + 8; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
f393(($l4 + 8) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t11)[1], unpack('V', $__astroPHP_M, $t12)[1], 1072818, 41);
$t13 = f448($l2, ($l4 + 8) & 0xFFFFFFFF);
} while (false);
$__astroPHP_G0 = ($l4 + 32) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f728($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1069756, 16);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f729($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l0 + 540; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = f2791(unpack('V', $__astroPHP_M, $t0)[1]);
f306(($l0 + (($t1) ? 332 : 320)) & 0xFFFFFFFF, $l1);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f730($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$t0 = $l0 + 176; $t1 = 1; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255);
do {
do {
$t2 = $l0 + 164; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l0 + 168; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ($l3 !== (unpack('V', $__astroPHP_M, $t3)[1]));
if ($t4) { break 1; }
$t5 = f292(($l0 + 160) & 0xFFFFFFFF, $l3, 1);
$t6 = (($t5 & 255) !== 2);
if ($t6) { break 2; }
$t7 = $l0 + 164; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l3 = unpack('V', $__astroPHP_M, $t7)[1];
} while (false);
$t8 = $l0 + 164; $t9 = ($l3 + 1) & 0xFFFFFFFF; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0 + 160; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l0 = ((unpack('V', $__astroPHP_M, $t10)[1]) + (($l3 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t11 = $l0 + 4; $t12 = $l2; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0; $t14 = $l1; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
return;
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f731($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l4 = 0;
$t0 = $l2; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l4 = (unpack('P', $__astroPHP_M, $t0)[1]) & -9187201950435737472;
$t1 = $l0; $t2 = (int)(($l4 !== 0)); if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l3; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l0 + 4; $t6 = ((((((__ctz64($l4)) & 0xFFFFFFFF)) >> (3 & 31)) + (unpack('V', $__astroPHP_M, $t3)[1])) & 0xFFFFFFFF) & (unpack('V', $__astroPHP_M, $t4)[1]); if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f732($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l0 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = (($l0 + $l1) & 0xFFFFFFFF); if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = (__s32((__s8_32(ord($__astroPHP_M[$t1])))) < __s32(0));
if ($t2) { break 1; }
$t3 = $l0; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$l1 = (((__ctz64(((unpack('P', $__astroPHP_M, $t3)[1]) & -9187201950435737472))) & 0xFFFFFFFF)) >> (3 & 31);
} while (false);
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f733($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l4 = 0;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = (($l4 + $l1) & 0xFFFFFFFF); $t2 = $l3; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255);
$t3 = $l0 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l0 + 8; $t5 = ((unpack('V', $__astroPHP_M, $t3)[1]) - ($l2 & 1)) & 0xFFFFFFFF; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0 + 12; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = $l0 + 12; $t8 = ((unpack('V', $__astroPHP_M, $t6)[1]) + 1) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0 + 4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = (((($l4 + ((unpack('V', $__astroPHP_M, $t9)[1]) & (($l1 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t11 = $l3; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f734($l0, $l1, $l2, $l3) {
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
$l4 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l4 + 24; $t1 = $l2; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 20; $t3 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$l5 = ($l0 + 60) & 0xFFFFFFFF;
$t4 = f507($l5, ($l4 + 20) & 0xFFFFFFFF);
$l12 = $t4;
$t5 = $l4 + 28; $t6 = ($l4 + 20) & 0xFFFFFFFF; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$l6 = ($l0 + 40) & 0xFFFFFFFF;
$t7 = $l4 + 36; $t8 = $l6; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$l13 = __shru64($l12, 25);
$l14 = __mul64($l13, 72340172838076673);
$t9 = $l0 + 44; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l7 = unpack('V', $__astroPHP_M, $t9)[1];
$l8 = $l7 & (($l12 & 0xFFFFFFFF));
$t10 = $l4 + 32; $t11 = ($l4 + 28) & 0xFFFFFFFF; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0 + 40; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l9 = unpack('V', $__astroPHP_M, $t12)[1];
$l10 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t13 = (($l9 + $l8) & 0xFFFFFFFF); if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$l15 = unpack('P', $__astroPHP_M, $t13)[1];
$l16 = $l15 ^ $l14;
$t14 = $l4 + 40; $t15 = (($l16 ^ -1) & (__add64($l16, -72340172838076673))) & -9187201950435737472; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
f472(($l4 + 8) & 0xFFFFFFFF, ($l4 + 40) & 0xFFFFFFFF);
$t16 = $l4 + 8; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = ((unpack('V', $__astroPHP_M, $t16)[1]) !== 1);
if ($t17) { break 2; }
$t18 = $l4 + 12; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l11 = (((unpack('V', $__astroPHP_M, $t18)[1]) + $l8) & 0xFFFFFFFF) & $l7;
$t19 = f695(($l4 + 32) & 0xFFFFFFFF, $l11);
$t20 = ($t19 === 0);
if ($t20) { continue 1; }
break;
}
$l0 = ((($l9 + (__mul32(((0 - $l11) & 0xFFFFFFFF), 24))) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF;
break 3;
} while (false);
do {
$t21 = ((($l15 & ($l15 << (1 & 63))) & -9187201950435737472) !== 0);
if ($t21) { break 1; }
$l10 = ($l10 + 8) & 0xFFFFFFFF;
$l8 = (($l8 + $l10) & 0xFFFFFFFF) & $l7;
continue 2;
} while (false);
break;
}
$t22 = $l0 + 32; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l7 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = f477($l6, $l12);
$l8 = $t23;
do {
$t24 = $l0 + 48; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = unpack('V', $__astroPHP_M, $t24)[1];
if ($t25) { break 1; }
$t26 = (($l9 + $l8) & 0xFFFFFFFF); if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$t27 = (((ord($__astroPHP_M[$t26])) & 1) === 0);
if ($t27) { break 1; }
f470($l4, $l6, 1, $l5, 1);
$t28 = f477($l6, $l12);
$l8 = $t28;
$t29 = $l6; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l9 = unpack('V', $__astroPHP_M, $t29)[1];
} while (false);
$t30 = (($l9 + $l8) & 0xFFFFFFFF); if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
f733($l6, $l8, ord($__astroPHP_M[$t30]), ($l13 & 0xFFFFFFFF));
$t31 = $l6; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l9 = ((unpack('V', $__astroPHP_M, $t31)[1]) + (__mul32(((0 - $l8) & 0xFFFFFFFF), 24))) & 0xFFFFFFFF;
$t32 = (($l9 + 4294967292) & 0xFFFFFFFF); $t33 = $l7; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = (($l9 + 4294967288) & 0xFFFFFFFF); $t35 = 0; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$l0 = ($l9 + 4294967280) & 0xFFFFFFFF;
$t36 = $l0; $t37 = 4; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
__st64($__astroPHP_M, $t36, $t37);
$t38 = (($l9 + 4294967276) & 0xFFFFFFFF); $t39 = $l2; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = (($l9 + 4294967272) & 0xFFFFFFFF); $t41 = $l1; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
} while (false);
do {
do {
$t42 = $l0 + 4; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l9 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = $l0 + 8; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = ($l9 !== (unpack('V', $__astroPHP_M, $t43)[1]));
if ($t44) { break 1; }
$t45 = f640($l0, $l9, 1);
$t46 = (($t45 & 255) !== 2);
if ($t46) { break 2; }
$t47 = $l0 + 4; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l9 = unpack('V', $__astroPHP_M, $t47)[1];
} while (false);
$t48 = $l0 + 4; $t49 = ($l9 + 1) & 0xFFFFFFFF; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l0; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l0 = ((unpack('V', $__astroPHP_M, $t50)[1]) + (__mul32($l9, 20))) & 0xFFFFFFFF;
$t51 = $l3; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
$t52 = $l0; $t53 = unpack('P', $__astroPHP_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
__st64($__astroPHP_M, $t52, $t53);
$t54 = $l3 + 8; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
$t55 = $l0 + 8; $t56 = unpack('P', $__astroPHP_M, $t54)[1]; if ($t55 < 0 || $t55 + 8 > $__astroPHP_N) __oob($t55);
__st64($__astroPHP_M, $t55, $t56);
$t57 = $l3 + 16; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$t58 = $l0 + 16; $t59 = unpack('V', $__astroPHP_M, $t57)[1]; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$__astroPHP_G0 = ($l4 + 48) & 0xFFFFFFFF;
return;
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f735($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
f2577(($l2 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$t2 = $l2 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l2 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l6 = unpack('V', $__astroPHP_M, $t3)[1];
do {
do {
$t4 = $l0 + 148; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l1 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l0 + 152; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = ($l1 !== (unpack('V', $__astroPHP_M, $t5)[1]));
if ($t6) { break 1; }
$t7 = f642(($l0 + 144) & 0xFFFFFFFF, $l1, 1);
$t8 = (($t7 & 255) !== 2);
if ($t8) { break 2; }
$t9 = $l0 + 148; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l1 = unpack('V', $__astroPHP_M, $t9)[1];
} while (false);
$t10 = $l0 + 148; $t11 = ($l1 + 1) & 0xFFFFFFFF; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0 + 144; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l0 = ((unpack('V', $__astroPHP_M, $t12)[1]) + (($l1 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t13 = $l0 + 12; $t14 = $l5; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0 + 8; $t16 = $l6; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0 + 4; $t18 = $l3; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = $l4; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f736($l0, $l1) {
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
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l2 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 28; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 24; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l1 + 36; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l1 + 32; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l6 = unpack('V', $__astroPHP_M, $t3)[1];
do {
do {
$t4 = $l1 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ((unpack('V', $__astroPHP_M, $t4)[1]) === 0);
if ($t5) { break 1; }
f2604(($l2 + 16) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$l7 = ($l0 + 60) & 0xFFFFFFFF;
$t6 = $l2 + 20; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l8 = ((unpack('V', $__astroPHP_M, $t6)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t7 = $l2 + 16; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l9 = unpack('V', $__astroPHP_M, $t7)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$t8 = ($l8 === 0);
if ($t8) { break 2; }
$l10 = ($l9 + 4) & 0xFFFFFFFF;
$t9 = $l10; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l11 = unpack('V', $__astroPHP_M, $t9)[1];
do {
do {
do {
do {
$t10 = $l9; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$t11 = ord($__astroPHP_M[$t10]);
if ($t11 === 0) { break 1; } elseif ($t11 === 1) { break 2; } elseif ($t11 === 2) { break 3; } else { break 1; }
} while (false);
f2550(($l2 + 8) & 0xFFFFFFFF, ($l11 + 8) & 0xFFFFFFFF);
$t12 = $l2 + 8; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$l21 = unpack('P', $__astroPHP_M, $t12)[1];
$t13 = $l10; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
f2580($l2, ((unpack('V', $__astroPHP_M, $t13)[1]) + 8) & 0xFFFFFFFF);
$t14 = $l10; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l11 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l11 + 48; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l12 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = $l11 + 44; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l13 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = $l11 + 56; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l14 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l11 + 52; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l15 = unpack('V', $__astroPHP_M, $t18)[1];
$l10 = 1;
$l16 = 0;
$t19 = $l2 + 4; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l17 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = $l2; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l18 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l1 + 65; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$t22 = ord($__astroPHP_M[$t21]);
if ($t22) { break 3; }
$t23 = $l11 + 76; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$l10 = ord($__astroPHP_M[$t23]);
break 3;
} while (false);
$t24 = $l1 + 65; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$l10 = ord($__astroPHP_M[$t24]);
$t25 = $l11 + 12; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l12 = unpack('V', $__astroPHP_M, $t25)[1];
$t26 = $l11 + 8; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l13 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = $l11 + 20; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l14 = unpack('V', $__astroPHP_M, $t27)[1];
$t28 = $l11 + 16; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l15 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = $l11 + 4; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l17 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = $l11; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l18 = unpack('V', $__astroPHP_M, $t30)[1];
$l16 = 2;
break 2;
} while (false);
$t31 = $l1 + 65; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$l10 = ord($__astroPHP_M[$t31]);
$t32 = $l11 + 12; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l12 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = $l11 + 8; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l13 = unpack('V', $__astroPHP_M, $t33)[1];
$t34 = $l11 + 20; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l14 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = $l11 + 16; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l15 = unpack('V', $__astroPHP_M, $t35)[1];
$l16 = 1;
} while (false);
$t36 = $l1 + 4; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l19 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = $l1; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l20 = unpack('V', $__astroPHP_M, $t37)[1];
do {
$t38 = $l0 + 64; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l11 = unpack('V', $__astroPHP_M, $t38)[1];
$t39 = $l0 + 68; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$t40 = ($l11 !== (unpack('V', $__astroPHP_M, $t39)[1]));
if ($t40) { break 1; }
$t41 = f737($l7, $l11, 1);
$t42 = (($t41 & 255) !== 2);
if ($t42) { break 4; }
$t43 = $l0 + 64; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l11 = unpack('V', $__astroPHP_M, $t43)[1];
} while (false);
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$t44 = $l0 + 64; $t45 = ($l11 + 1) & 0xFFFFFFFF; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l0 + 60; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l11 = ((unpack('V', $__astroPHP_M, $t46)[1]) + (($l11 << (6 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t47 = $l11 + 60; $t48 = $l10 & 1; if ($t47 < 0 || $t47 + 1 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255);
$t49 = $l11 + 56; $t50 = $l14; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l11 + 52; $t52 = $l15; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroPHP_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroPHP_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l11 + 48; $t54 = $l12; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l11 + 44; $t56 = $l13; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l11 + 36; $t58 = $l21; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
__st64($__astroPHP_M, $t57, $t58);
$t59 = $l11 + 32; $t60 = $l17; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255); $__astroPHP_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroPHP_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroPHP_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l11 + 28; $t62 = $l18; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l11 + 24; $t64 = $l16; if ($t63 < 0 || $t63 + 1 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255);
$t65 = $l11 + 20; $t66 = $l5; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l11 + 16; $t68 = $l6; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroPHP_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroPHP_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l11 + 12; $t70 = $l3; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l11 + 8; $t72 = $l4; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255); $__astroPHP_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroPHP_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroPHP_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l11 + 4; $t74 = $l19; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$__astroPHP_M[$t73] = chr($t74 & 255); $__astroPHP_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroPHP_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroPHP_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l11; $t76 = $l20; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255); $__astroPHP_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroPHP_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroPHP_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$l8 = ($l8 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t77 = $l2 + 45; $t78 = 1; if ($t77 < 0 || $t77 + 1 > $__astroPHP_N) __oob($t77);
$__astroPHP_M[$t77] = chr($t78 & 255);
$t79 = $l2 + 40; $t80 = $l3; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$__astroPHP_M[$t79] = chr($t80 & 255); $__astroPHP_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroPHP_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroPHP_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l2 + 36; $t82 = $l4; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$__astroPHP_M[$t81] = chr($t82 & 255); $__astroPHP_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroPHP_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroPHP_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l1 + 65; if ($t83 < 0 || $t83 + 1 > $__astroPHP_N) __oob($t83);
$t84 = $l2 + 44; $t85 = ord($__astroPHP_M[$t83]); if ($t84 < 0 || $t84 + 1 > $__astroPHP_N) __oob($t84);
$__astroPHP_M[$t84] = chr($t85 & 255);
$t86 = $l1; if ($t86 < 0 || $t86 + 8 > $__astroPHP_N) __oob($t86);
$t87 = $l2 + 28; $t88 = unpack('P', $__astroPHP_M, $t86)[1]; if ($t87 < 0 || $t87 + 8 > $__astroPHP_N) __oob($t87);
__st64($__astroPHP_M, $t87, $t88);
f734($l0, $l6, $l5, ($l2 + 28) & 0xFFFFFFFF);
$t89 = $l0 + 176; $t90 = 1; if ($t89 < 0 || $t89 + 1 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255);
$__astroPHP_G0 = ($l2 + 48) & 0xFFFFFFFF;
return;
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f737($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = 1;
do {
do {
$l1 = ($l2 + $l1) & 0xFFFFFFFF;
$t0 = ($l1 < $l2);
if ($t0) { break 1; }
$l3 = 1;
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$l2 = ($l4 << (1 & 31)) & 0xFFFFFFFF;
$l2 = (($l2 > $l1)) ? $l2 : $l1;
$t2 = ($l2 > 33554431);
if ($t2) { break 1; }
$l3 = ($l2 << (6 & 31)) & 0xFFFFFFFF;
do {
do {
$t3 = ($l4 === 0);
if ($t3) { break 1; }
$t4 = $l0 + 12; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l0; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = f2664(unpack('V', $__astroPHP_M, $t4)[1], unpack('V', $__astroPHP_M, $t5)[1], 4, ($l4 << (6 & 31)) & 0xFFFFFFFF, 4, $l3);
$l1 = $t6;
break 2;
} while (false);
do {
$t7 = $l0 + 12; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l5 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l5 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l4 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l4 + 16; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l1 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = ($l3 > $l1);
if ($t10) { break 1; }
$l1 = (($l1 - $l3) & 0xFFFFFFFF) & 4294967292;
$t11 = $l4; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = ($l1 < (unpack('V', $__astroPHP_M, $t11)[1]));
if ($t12) { break 1; }
$t13 = $l4 + 16; $t14 = $l1; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
break 2;
} while (false);
$t15 = f2853($l5, 4, $l3);
$l1 = $t15;
$t16 = ($l1 === 0);
if ($t16) { break 3; }
} while (false);
$t17 = $l0 + 8; $t18 = $l2; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = $l1; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$l3 = 2;
} while (false);
$s0 = $l3;
return $s0;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f738($l0, $l1) {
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
$l14 = 0;
$l15 = 0;
$l2 = ($__astroPHP_G0 - 160) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$l3 = ($l1 + 8) & 0xFFFFFFFF;
$t0 = $l1 + 48; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 44; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l5 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l1 + 56; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l6 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l1 + 52; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l7 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l8 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l1; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l9 = unpack('V', $__astroPHP_M, $t5)[1];
do {
do {
$t6 = $l1 + 8; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$t7 = ((ord($__astroPHP_M[$t6])) !== 255);
if ($t7) { break 1; }
$l10 = 2;
$l11 = 2;
break 2;
} while (false);
f2550(($l2 + 32) & 0xFFFFFFFF, $l3);
$t8 = $l2 + 36; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l12 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l2 + 32; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l13 = unpack('V', $__astroPHP_M, $t9)[1];
f2580(($l2 + 24) & 0xFFFFFFFF, $l3);
$l11 = 0;
$l10 = 1;
$t10 = $l2 + 28; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l14 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = $l2 + 24; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l15 = unpack('V', $__astroPHP_M, $t11)[1];
} while (false);
$t12 = $l2 + 116; $t13 = 2; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255);
$t14 = $l2 + 112; $t15 = $l12; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l2 + 108; $t17 = $l13; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l2 + 104; $t19 = $l14; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l2 + 100; $t21 = $l15; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l2 + 96; $t23 = $l11; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255);
$t24 = $l2 + 76; $t25 = $l10; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255);
$t26 = $l2 + 72; $t27 = $l6; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l2 + 68; $t29 = $l7; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l2 + 64; $t31 = $l4; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l2 + 60; $t33 = $l5; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l2 + 56; $t35 = $l8; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l2 + 52; $t37 = $l9; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l2 + 48; $t39 = $l8; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l2 + 44; $t41 = $l9; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l1 + 84; if ($t42 < 0 || $t42 + 1 > $__astroPHP_N) __oob($t42);
$t43 = $l2 + 136; $t44 = ord($__astroPHP_M[$t42]); if ($t43 < 0 || $t43 + 1 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255);
f700($l0, ($l2 + 44) & 0xFFFFFFFF);
do {
$t45 = $l1 + 8; if ($t45 < 0 || $t45 + 1 > $__astroPHP_N) __oob($t45);
$t46 = ((ord($__astroPHP_M[$t45])) === 255);
if ($t46) { break 1; }
f2550(($l2 + 16) & 0xFFFFFFFF, $l3);
$t47 = $l2 + 20; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l8 = unpack('V', $__astroPHP_M, $t47)[1];
$t48 = $l2 + 16; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l9 = unpack('V', $__astroPHP_M, $t48)[1];
f2580(($l2 + 8) & 0xFFFFFFFF, $l3);
$t49 = $l2 + 8; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$t50 = $l2 + 12; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
f701($l0, $l9, $l8, unpack('V', $__astroPHP_M, $t49)[1], unpack('V', $__astroPHP_M, $t50)[1]);
} while (false);
$t51 = $l2 + 157; $t52 = 0; if ($t51 < 0 || $t51 + 1 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255);
$t53 = $l2 + 152; $t54 = $l4; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l2 + 148; $t56 = $l5; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l1 + 84; if ($t57 < 0 || $t57 + 1 > $__astroPHP_N) __oob($t57);
$t58 = $l2 + 156; $t59 = ord($__astroPHP_M[$t57]); if ($t58 < 0 || $t58 + 1 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255);
$t60 = $l1; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
$t61 = $l2 + 140; $t62 = unpack('P', $__astroPHP_M, $t60)[1]; if ($t61 < 0 || $t61 + 8 > $__astroPHP_N) __oob($t61);
__st64($__astroPHP_M, $t61, $t62);
f734($l0, $l7, $l6, ($l2 + 140) & 0xFFFFFFFF);
$t63 = $l0 + 176; $t64 = 1; if ($t63 < 0 || $t63 + 1 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255);
$__astroPHP_G0 = ($l2 + 160) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

