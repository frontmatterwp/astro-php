<?php
namespace AstroPHP\Internal\Generated;
function f153($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
f179($l0, $l2);
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
do {
$t1 = ($l2 === 0);
if ($t1) { break 1; }
$t2 = ($l2 === 0);
if ($t2) { break 1; }
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
__copy($__astroPHP_M, ((unpack('V', $__astroPHP_M, $t3)[1]) + $l3) & 0xFFFFFFFF, $l1, $l2);
} while (false);
$t4 = $l0 + 8; $t5 = ($l3 + $l2) & 0xFFFFFFFF; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f154($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = f236($l2, $l1);
$t1 = $l0 + 4; $t2 = ($t0 - $l1) & 0xFFFFFFFF; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0; $t4 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f155($l0, $l1) {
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
$t0 = $l1 + 32; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l3;
if ($t1) { break 1; }
$l1 = 0;
break 2;
} while (false);
$t2 = $l1 + 32; $t3 = ($l3 + 4294967295) & 0xFFFFFFFF; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
do {
do {
$t4 = f214($l1);
$l1 = $t4;
$t5 = ($l1 === 0);
if ($t5) { break 1; }
$t6 = $l1 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = $l2 + 32; $t8 = unpack('V', $__astroPHP_M, $t6)[1]; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l1; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l2 + 24; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
f215(($l2 + 4) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF);
$t12 = $l2 + 4; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l3 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l3;
if ($t13) { break 2; }
f2988(1062128);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2988(1062144);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t14 = $l2 + 8; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
$l5 = unpack('P', $__astroPHP_M, $t14)[1];
$t15 = $l2 + 40; $t16 = $l5; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
__st64($__astroPHP_M, $t15, $t16);
$t17 = $l2 + 36; $t18 = $l3; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
f177(($l2 + 4) & 0xFFFFFFFF, ($l2 + 36) & 0xFFFFFFFF);
$t19 = $l2 + 12; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = $l1 + 8; $t21 = unpack('V', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l2 + 4; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$t23 = $l1; $t24 = unpack('P', $__astroPHP_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
$l1 = ((__shru64($l5, 32)) & 0xFFFFFFFF);
$l4 = ($l3 + (__mul32($l1, 24))) & 0xFFFFFFFF;
$l1 = ((($l3 + (__mul32($l1, 12))) & 0xFFFFFFFF) + 268) & 0xFFFFFFFF;
} while (false);
$t25 = $l0 + 4; $t26 = $l4; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l0; $t28 = $l1; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f156($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$t0 = f157();
$l1 = $t0;
$t1 = $l1 + 402; $t2 = 0; if ($t1 < 0 || $t1 + 2 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255);
$t3 = $l1 + 264; $t4 = 0; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 4; $t6 = 0; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0; $t8 = $l1; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f157() {
\AstroPHP\Internal\Budget::enter();
try {
$l0 = 0;
do {
$t0 = f211();
$l0 = $t0;
$t1 = $l0;
if ($t1) { break 1; }
f2941(8, 408);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f158($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = f159();
$l4 = $t0;
$t1 = $l4 + 408; $t2 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l4 + 402; $t4 = 0; if ($t3 < 0 || $t3 + 2 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255);
$t5 = $l4 + 264; $t6 = 0; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
$l1 = ($l2 + 1) & 0xFFFFFFFF;
$t7 = ($l1 === 0);
if ($t7) { break 1; }
f160(($l3 + 8) & 0xFFFFFFFF, $l4, $l1);
$t8 = $l3 + 12; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l4 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l3 + 8; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = $l0; $t11 = unpack('V', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0 + 4; $t13 = $l4; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
return;
} while (false);
f2988(1061936);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f159() {
\AstroPHP\Internal\Budget::enter();
try {
$l0 = 0;
do {
$t0 = f210();
$l0 = $t0;
$t1 = $l0;
if ($t1) { break 1; }
f2941(8, 456);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f160($l0, $l1, $l2) {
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
$t2 = $l3 + 16; $t3 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l1 + 402; if ($t4 < 0 || $t4 + 2 > $__astroPHP_N) __oob($t4);
$l4 = (ord($__astroPHP_M[$t4]) | (ord($__astroPHP_M[$t4 + 1]) << 8));
$t5 = $l3 + 28; $t6 = 0; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255);
$t7 = $l3 + 24; $t8 = $l4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l3 + 20; $t10 = 0; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
f161(($l3 + 12) & 0xFFFFFFFF, ($l3 + 20) & 0xFFFFFFFF);
$t11 = $l0 + 4; $t12 = $l2; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0; $t14 = $l1; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f161($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$l0 = ((((($l2 << (2 & 31)) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF) + 408) & 0xFFFFFFFF;
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l4 = ord($__astroPHP_M[$t2]);
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l1 = unpack('V', $__astroPHP_M, $t3)[1];
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t4 = $l4 & 1;
if ($t4) { break 2; }
$t5 = ($l2 > $l1);
if ($t5) { break 2; }
$t6 = $l0; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l4 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l4 + 400; $t8 = $l2; if ($t7 < 0 || $t7 + 2 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255);
$t9 = $l4 + 264; $t10 = $l3; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$l0 = ($l0 + 4) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l4 = 0;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f162($l0, $l1, $l2, $l3) {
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
$l4 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l5 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l5 + 402; if ($t1 < 0 || $t1 + 2 > $__astroPHP_N) __oob($t1);
$t2 = (((ord($__astroPHP_M[$t1]) | (ord($__astroPHP_M[$t1 + 1]) << 8))) < 11);
if ($t2) { break 1; }
$l6 = ($l4 + 80) & 0xFFFFFFFF;
$l7 = ($l4 + 84) & 0xFFFFFFFF;
$l8 = 4;
do {
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l9 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l9 < 5);
if ($t4) { break 1; }
$l10 = ($l4 + 88) & 0xFFFFFFFF;
$l11 = ($l4 + 92) & 0xFFFFFFFF;
$l8 = $l9;
do {
do {
do {
$t5 = ($l9 + 4294967291) & 0xFFFFFFFF;
if ($t5 === 0) { break 4; } elseif ($t5 === 1) { break 2; } else { break 1; }
} while (false);
$l9 = ($l9 + 4294967289) & 0xFFFFFFFF;
$l8 = 6;
break 2;
} while (false);
$l9 = 0;
$l8 = 5;
} while (false);
$l6 = $l10;
$l7 = $l11;
} while (false);
$t6 = $l4 + 12; $t7 = $l8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l4 + 4; $t9 = $l5; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l1 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = $l4 + 8; $t12 = unpack('V', $__astroPHP_M, $t10)[1]; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
f163(($l4 + 40) & 0xFFFFFFFF, ($l4 + 4) & 0xFFFFFFFF);
$t13 = $l4 + 24; $t14 = $l9; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l7; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = $l4 + 20; $t17 = unpack('V', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l6; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l4 + 16; $t20 = unpack('V', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
f164(($l4 + 28) & 0xFFFFFFFF, ($l4 + 16) & 0xFFFFFFFF, $l2, $l3);
$t21 = $l4 + 28; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$l12 = unpack('P', $__astroPHP_M, $t21)[1];
$t22 = $l4 + 36; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l1 = unpack('V', $__astroPHP_M, $t22)[1];
__copy($__astroPHP_M, $l0, ($l4 + 40) & 0xFFFFFFFF, 56);
$t23 = $l0 + 64; $t24 = $l1; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l0 + 56; $t26 = $l12; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
break 2;
} while (false);
f164(($l4 + 28) & 0xFFFFFFFF, $l1, $l2, $l3);
$t27 = $l0; $t28 = 4294967295; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l4 + 36; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = $l0 + 64; $t31 = unpack('V', $__astroPHP_M, $t29)[1]; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l4 + 28; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
$t33 = $l0 + 56; $t34 = unpack('P', $__astroPHP_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
__st64($__astroPHP_M, $t33, $t34);
} while (false);
$__astroPHP_G0 = ($l4 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f163($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$t0 = f157();
$l2 = $t0;
$t1 = $l2 + 402; $t2 = 0; if ($t1 < 0 || $t1 + 2 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255);
$t3 = $l2 + 264; $t4 = 0; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
f170($l0, $l1, $l2);
$t5 = $l0 + 52; $t6 = 0; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0 + 48; $t8 = $l2; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l1; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l0 + 40; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f164($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l4 + 402; if ($t1 < 0 || $t1 + 2 > $__astroPHP_N) __oob($t1);
$l5 = (((ord($__astroPHP_M[$t1]) | (ord($__astroPHP_M[$t1 + 1]) << 8))) + 1) & 0xFFFFFFFF;
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l6 = unpack('V', $__astroPHP_M, $t2)[1];
f189(($l4 + 268) & 0xFFFFFFFF, $l5, $l6, $l2);
f190($l4, $l5, $l6, $l3);
$t3 = $l4 + 402; $t4 = $l5; if ($t3 < 0 || $t3 + 2 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255);
$t5 = $l0 + 8; $t6 = $l6; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0; $t8 = $l4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l1 + 4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = $l0 + 4; $t11 = unpack('V', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f165($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l6 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l6;
do {
do {
do {
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l7 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l5 !== (($l7 + 4294967295) & 0xFFFFFFFF));
if ($t1) { break 1; }
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l5 + 402; if ($t3 < 0 || $t3 + 2 > $__astroPHP_N) __oob($t3);
$t4 = (((ord($__astroPHP_M[$t3]) | (ord($__astroPHP_M[$t3 + 1]) << 8))) < 11);
if ($t4) { break 2; }
$l8 = ($l6 + 64) & 0xFFFFFFFF;
$l9 = ($l6 + 68) & 0xFFFFFFFF;
$l10 = 4;
do {
$t5 = $l1 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l1 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = ($l1 < 5);
if ($t6) { break 1; }
$l11 = ($l6 + 72) & 0xFFFFFFFF;
$l12 = ($l6 + 76) & 0xFFFFFFFF;
$l10 = $l1;
do {
do {
do {
$t7 = ($l1 + 4294967291) & 0xFFFFFFFF;
if ($t7 === 0) { break 4; } elseif ($t7 === 1) { break 2; } else { break 1; }
} while (false);
$l1 = ($l1 + 4294967289) & 0xFFFFFFFF;
$l10 = 6;
break 2;
} while (false);
$l1 = 0;
$l10 = 5;
} while (false);
$l8 = $l11;
$l9 = $l12;
} while (false);
$t8 = $l6 + 20; $t9 = $l10; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l6 + 16; $t11 = $l7; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l6 + 12; $t13 = $l5; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
f166(($l6 + 24) & 0xFFFFFFFF, ($l6 + 12) & 0xFFFFFFFF);
$t14 = $l6 + 92; $t15 = $l1; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l9; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = $l6 + 88; $t18 = unpack('V', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l8; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = $l6 + 84; $t21 = unpack('V', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
f167(($l6 + 84) & 0xFFFFFFFF, $l2, $l3, $l4, $l6);
__copy($__astroPHP_M, $l0, ($l6 + 24) & 0xFFFFFFFF, 56);
break 3;
} while (false);
f2953(1061952, 53, 1062008);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f167($l1, $l2, $l3, $l4, $l6);
$t22 = $l0; $t23 = 4294967295; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l6 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f166($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l3 + 402; if ($t1 < 0 || $t1 + 2 > $__astroPHP_N) __oob($t1);
$l4 = (ord($__astroPHP_M[$t1]) | (ord($__astroPHP_M[$t1 + 1]) << 8));
$t2 = f159();
$l5 = $t2;
$t3 = $l5 + 402; $t4 = 0; if ($t3 < 0 || $t3 + 2 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255);
$t5 = $l5 + 264; $t6 = 0; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
f170(($l2 + 8) & 0xFFFFFFFF, $l1, $l5);
$t7 = $l5 + 402; if ($t7 < 0 || $t7 + 2 > $__astroPHP_N) __oob($t7);
$l6 = (ord($__astroPHP_M[$t7]) | (ord($__astroPHP_M[$t7 + 1]) << 8));
$l7 = ($l6 + 1) & 0xFFFFFFFF;
do {
$t8 = ($l6 > 11);
if ($t8) { break 1; }
$t9 = $l1 + 8; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l6 = unpack('V', $__astroPHP_M, $t9)[1];
f171(((($l3 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 412) & 0xFFFFFFFF, ($l4 - $l6) & 0xFFFFFFFF, ($l5 + 408) & 0xFFFFFFFF, $l7);
$t10 = $l1 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l1 = unpack('V', $__astroPHP_M, $t10)[1];
f160($l2, $l5, $l1);
$t11 = $l2; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$l8 = unpack('P', $__astroPHP_M, $t11)[1];
$t12 = $l0 + 44; $t13 = $l1; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0 + 40; $t15 = $l3; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
__copy($__astroPHP_M, $l0, ($l2 + 8) & 0xFFFFFFFF, 40);
$t16 = $l0 + 48; $t17 = $l8; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$__astroPHP_G0 = ($l2 + 48) & 0xFFFFFFFF;
return;
} while (false);
f2958(0, $l7, 12, 1062024);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f167($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l5 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l5 + 402; if ($t1 < 0 || $t1 + 2 > $__astroPHP_N) __oob($t1);
$l6 = (ord($__astroPHP_M[$t1]) | (ord($__astroPHP_M[$t1 + 1]) << 8));
$l7 = ($l6 + 1) & 0xFFFFFFFF;
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l8 = unpack('V', $__astroPHP_M, $t2)[1];
f189(($l5 + 268) & 0xFFFFFFFF, $l7, $l8, $l1);
f190($l5, $l7, $l8, $l2);
$l1 = ($l6 + 2) & 0xFFFFFFFF;
$l8 = ($l8 + 1) & 0xFFFFFFFF;
f188(($l5 + 408) & 0xFFFFFFFF, $l1, $l8, $l3);
$t3 = $l5 + 402; $t4 = $l7; if ($t3 < 0 || $t3 + 2 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255);
f181($l0, $l8, $l1);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f168($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l6 = ($__astroPHP_G0 - 144) & 0xFFFFFFFF;
$__astroPHP_G0 = $l6;
f162(($l6 + 16) & 0xFFFFFFFF, $l1, $l2, $l3);
do {
do {
do {
do {
$t0 = $l6 + 16; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ((unpack('V', $__astroPHP_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
$t2 = $l6 + 56; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l6 + 60; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l7 = unpack('V', $__astroPHP_M, $t3)[1];
__copy($__astroPHP_M, ($l6 + 104) & 0xFFFFFFFF, ($l6 + 16) & 0xFFFFFFFF, 40);
$t4 = $l6 + 80; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l8 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l6 + 72; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l9 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l6 + 76; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l10 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l6 + 64; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l2 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l6 + 68; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l1 = unpack('V', $__astroPHP_M, $t8)[1];
$l11 = ($l6 + 120) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$t9 = $l3 + 264; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l12 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l12;
if ($t10) { break 1; }
__copy($__astroPHP_M, ($l6 + 16) & 0xFFFFFFFF, ($l6 + 104) & 0xFFFFFFFF, 40);
$t11 = $l6 + 68; $t12 = $l1; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l6 + 64; $t14 = $l2; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l6 + 60; $t16 = $l7; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l6 + 56; $t18 = $l3; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l4; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l3 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = $l3; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l7 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = ($l7 === 0);
if ($t21) { break 4; }
$t22 = $l3 + 4; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
f158(($l6 + 8) & 0xFFFFFFFF, $l7, unpack('V', $__astroPHP_M, $t22)[1]);
$t23 = $l6 + 8; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l7 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = $l6 + 12; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l12 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = $l3 + 4; $t26 = $l12; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l3; $t28 = $l7; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l6 + 96; $t30 = $l12; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l6 + 92; $t32 = $l7; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
f169(($l6 + 92) & 0xFFFFFFFF, ($l6 + 16) & 0xFFFFFFFF, ($l6 + 32) & 0xFFFFFFFF, $l2, $l1);
break 5;
} while (false);
$t33 = $l3 + 400; if ($t33 < 0 || $t33 + 2 > $__astroPHP_N) __oob($t33);
$t34 = $l6 + 100; $t35 = (ord($__astroPHP_M[$t33]) | (ord($__astroPHP_M[$t33 + 1]) << 8)); if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l6 + 96; $t37 = ($l7 + 1) & 0xFFFFFFFF; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l6 + 92; $t39 = $l12; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
f165(($l6 + 16) & 0xFFFFFFFF, ($l6 + 92) & 0xFFFFFFFF, ($l6 + 104) & 0xFFFFFFFF, $l11, $l2, $l1);
$t40 = $l6 + 16; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = ((unpack('V', $__astroPHP_M, $t40)[1]) === 4294967295);
if ($t41) { break 4; }
$t42 = $l6 + 56; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l3 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = $l6 + 60; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l7 = unpack('V', $__astroPHP_M, $t43)[1];
__copy($__astroPHP_M, ($l6 + 104) & 0xFFFFFFFF, ($l6 + 16) & 0xFFFFFFFF, 40);
$t44 = $l6 + 64; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l2 = unpack('V', $__astroPHP_M, $t44)[1];
$t45 = $l6 + 68; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l1 = unpack('V', $__astroPHP_M, $t45)[1];
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t46 = $l6 + 80; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$t47 = $l0 + 8; $t48 = unpack('V', $__astroPHP_M, $t46)[1]; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l6 + 72; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
$t50 = $l0; $t51 = unpack('P', $__astroPHP_M, $t49)[1]; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
__st64($__astroPHP_M, $t50, $t51);
break 3;
} while (false);
f2988(1062112);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t52 = $l0 + 8; $t53 = $l8; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l0 + 4; $t55 = $l10; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l0; $t57 = $l9; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l6 + 144) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f169($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l5 = 0;
$l6 = 0;
do {
do {
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ($l4 !== (((unpack('V', $__astroPHP_M, $t0)[1]) + 4294967295) & 0xFFFFFFFF));
if ($t1) { break 1; }
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l0 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l0 + 402; if ($t3 < 0 || $t3 + 2 > $__astroPHP_N) __oob($t3);
$l4 = (ord($__astroPHP_M[$t3]) | (ord($__astroPHP_M[$t3 + 1]) << 8));
$t4 = ($l4 >= 11);
if ($t4) { break 2; }
$l5 = ($l4 + 1) & 0xFFFFFFFF;
$t5 = $l0 + 402; $t6 = $l5; if ($t5 < 0 || $t5 + 2 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255);
$l6 = ($l0 + (__mul32($l4, 12))) & 0xFFFFFFFF;
$t7 = $l1 + 8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = $l6 + 276; $t9 = unpack('V', $__astroPHP_M, $t7)[1]; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l1; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$t11 = $l6 + 268; $t12 = unpack('P', $__astroPHP_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
__st64($__astroPHP_M, $t11, $t12);
$l4 = ($l0 + (__mul32($l4, 24))) & 0xFFFFFFFF;
$t13 = $l2; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$t14 = $l4; $t15 = unpack('P', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$t16 = $l2 + 8; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$t17 = $l4 + 8; $t18 = unpack('P', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
__st64($__astroPHP_M, $t17, $t18);
$t19 = $l2 + 16; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$t20 = $l4 + 16; $t21 = unpack('P', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__st64($__astroPHP_M, $t20, $t21);
$t22 = (($l0 + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 408; $t23 = $l3; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l3 + 400; $t25 = $l5; if ($t24 < 0 || $t24 + 2 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255);
$t26 = $l3 + 264; $t27 = $l0; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
return;
} while (false);
f2953(1062224, 48, 1062272);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2953(1062176, 32, 1062288);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f170($l0, $l1, $l2) {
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
$l3 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l1 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l1 + 402; if ($t2 < 0 || $t2 + 2 > $__astroPHP_N) __oob($t2);
$l5 = (ord($__astroPHP_M[$t2]) | (ord($__astroPHP_M[$t2 + 1]) << 8));
$l6 = (($l4 ^ 4294967295) + $l5) & 0xFFFFFFFF;
$t3 = $l2 + 402; $t4 = $l6; if ($t3 < 0 || $t3 + 2 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255);
$l7 = ($l1 + 268) & 0xFFFFFFFF;
$l8 = ($l7 + (__mul32($l4, 12))) & 0xFFFFFFFF;
$t5 = $l8 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l3 + 16; $t7 = unpack('V', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l8; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$t9 = $l3 + 8; $t10 = unpack('P', $__astroPHP_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
__st64($__astroPHP_M, $t9, $t10);
$l8 = ($l1 + (__mul32($l4, 24))) & 0xFFFFFFFF;
$t11 = $l8 + 16; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$t12 = $l3 + 40; $t13 = unpack('P', $__astroPHP_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
$t14 = $l8 + 8; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
$t15 = $l3 + 32; $t16 = unpack('P', $__astroPHP_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
__st64($__astroPHP_M, $t15, $t16);
$t17 = $l8; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$t18 = $l3 + 24; $t19 = unpack('P', $__astroPHP_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
do {
$t20 = ($l6 < 12);
if ($t20) { break 1; }
f2958(0, $l6, 11, 1062160);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = ($l4 + 1) & 0xFFFFFFFF;
$l5 = ($l5 - $l8) & 0xFFFFFFFF;
f191(($l7 + (__mul32($l8, 12))) & 0xFFFFFFFF, $l5, ($l2 + 268) & 0xFFFFFFFF, $l6);
f192(($l1 + (__mul32($l8, 24))) & 0xFFFFFFFF, $l5, $l2, $l6);
$t21 = $l1 + 402; $t22 = $l4; if ($t21 < 0 || $t21 + 2 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255);
$t23 = $l3 + 8; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$t24 = $l0; $t25 = unpack('P', $__astroPHP_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
$t26 = $l3 + 16; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = $l0 + 8; $t28 = unpack('V', $__astroPHP_M, $t26)[1]; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l3 + 24; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
$t30 = $l0 + 16; $t31 = unpack('P', $__astroPHP_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
__st64($__astroPHP_M, $t30, $t31);
$t32 = $l3 + 32; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
$t33 = $l0 + 24; $t34 = unpack('P', $__astroPHP_M, $t32)[1]; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
__st64($__astroPHP_M, $t33, $t34);
$t35 = $l3 + 40; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
$t36 = $l0 + 32; $t37 = unpack('P', $__astroPHP_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
__st64($__astroPHP_M, $t36, $t37);
$__astroPHP_G0 = ($l3 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f171($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
$t0 = ($l1 !== $l3);
if ($t0) { break 1; }
do {
$l1 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$t1 = ($l1 === 0);
if ($t1) { break 1; }
__copy($__astroPHP_M, $l2, $l0, $l1);
} while (false);
return;
} while (false);
f2953(1062056, 40, 1062096);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f172($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t0 = $l4 + 12; $t1 = $l2; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 8; $t3 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$l5 = 0;
f148($l4, ($l4 + 8) & 0xFFFFFFFF, $l3, 0);
$t4 = $l4 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l6 = unpack('V', $__astroPHP_M, $t4)[1];
do {
do {
$t5 = $l4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = ((unpack('V', $__astroPHP_M, $t5)[1]) !== 1);
if ($t6) { break 1; }
$t7 = $l2;
if ($t7) { break 2; }
$l5 = 1;
$l2 = 0;
} while (false);
$t8 = $l0 + 12; $t9 = $l6; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0 + 8; $t11 = $l2; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0 + 4; $t13 = $l1; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0; $t15 = $l5; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$__astroPHP_G0 = ($l4 + 16) & 0xFFFFFFFF;
return;
} while (false);
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t16 = (($l1 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 408; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l1 = unpack('V', $__astroPHP_M, $t16)[1];
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f173($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
do {
$t0 = $l1 + 264; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l3 === 0);
if ($t1) { break 1; }
$t2 = $l1 + 400; if ($t2 < 0 || $t2 + 2 > $__astroPHP_N) __oob($t2);
$t3 = $l0 + 8; $t4 = (ord($__astroPHP_M[$t2]) | (ord($__astroPHP_M[$t2 + 1]) << 8)); if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 4; $t6 = ($l2 + 1) & 0xFFFFFFFF; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
} while (false);
$t7 = $l0; $t8 = $l3; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
f174($l1, 8, ($l2) ? 456 : 408);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f174($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
f139($l0, $l2, $l1);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f175($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l0 = unpack('V', $__astroPHP_M, $t1)[1];
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
f173(($l1 + 4) & 0xFFFFFFFF, $l2, $l0);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l2 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l2 === 0);
if ($t3) { break 2; }
$t4 = $l1 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l0 = unpack('V', $__astroPHP_M, $t4)[1];
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f176($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l1 = unpack('V', $__astroPHP_M, $t2)[1];
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t3 = $l4 + 402; if ($t3 < 0 || $t3 + 2 > $__astroPHP_N) __oob($t3);
$t4 = ($l3 < ((ord($__astroPHP_M[$t3]) | (ord($__astroPHP_M[$t3 + 1]) << 8))));
if ($t4) { break 2; }
f173(($l2 + 4) & 0xFFFFFFFF, $l4, $l1);
do {
$t5 = $l2 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l4 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = ($l4 === 0);
if ($t6) { break 1; }
$t7 = $l2 + 12; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l3 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l2 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l1 = unpack('V', $__astroPHP_M, $t8)[1];
continue 2;
} while (false);
break;
}
$t9 = $l0; $t10 = 0; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
break 2;
} while (false);
$t11 = $l2 + 12; $t12 = $l3; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l2 + 8; $t14 = $l1; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l2 + 4; $t16 = $l4; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
f177($l0, ($l2 + 4) & 0xFFFFFFFF);
$t17 = $l0 + 20; $t18 = $l3; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0 + 16; $t20 = $l1; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0 + 12; $t22 = $l4; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f177($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
do {
do {
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l1 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l1;
if ($t3) { break 1; }
$l1 = ($l2 + 1) & 0xFFFFFFFF;
break 2;
} while (false);
$l2 = ((($l3 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 412) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t4 = $l2; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l3 = unpack('V', $__astroPHP_M, $t4)[1];
$l2 = ($l3 + 408) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t5 = $l1;
if ($t5) { continue 1; }
break;
}
$l1 = 0;
} while (false);
$t6 = $l0 + 8; $t7 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0 + 4; $t9 = 0; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0; $t11 = $l3; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f178($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l1 <= (((unpack('V', $__astroPHP_M, $t0)[1]) - $l2) & 0xFFFFFFFF));
if ($t2) { break 1; }
f193($l0, $l2, $l1, 8, 24);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f179($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l1 <= (((unpack('V', $__astroPHP_M, $t0)[1]) - $l2) & 0xFFFFFFFF));
if ($t2) { break 1; }
f193($l0, $l2, $l1, 1, 1);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f180($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f176(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
$t0 = $l2 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ((unpack('V', $__astroPHP_M, $t0)[1]) === 0);
if ($t1) { break 1; }
$t2 = $l2 + 20; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$t3 = $l0; $t4 = unpack('P', $__astroPHP_M, $t2)[1]; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
__st64($__astroPHP_M, $t3, $t4);
$t5 = $l2 + 28; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l0 + 8; $t7 = unpack('V', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l2 + 16; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l0 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l2 + 40; $t10 = $l0; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l2 + 8; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$l3 = unpack('P', $__astroPHP_M, $t11)[1];
$t12 = $l2 + 32; $t13 = $l3; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
$t14 = $l1 + 8; $t15 = $l0; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l1; $t17 = $l3; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$__astroPHP_G0 = ($l2 + 48) & 0xFFFFFFFF;
return;
} while (false);
f2988(1062040);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f181($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l4 = 0;
$l3 = (($l2 > $l1)) ? $l2 : $l1;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$l2 = ((((($l1 << (2 & 31)) & 0xFFFFFFFF) + $l4) & 0xFFFFFFFF) + 408) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t1 = ($l3 === $l1);
if ($t1) { break 2; }
$t2 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l0 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l0 + 400; $t4 = $l1; if ($t3 < 0 || $t3 + 2 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255);
$t5 = $l0 + 264; $t6 = $l4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f182($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l0; $t1 = 1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l0 + 4; $t5 = __divu((((unpack('V', $__astroPHP_M, $t2)[1]) - (unpack('V', $__astroPHP_M, $t3)[1])) & 0xFFFFFFFF), 24); if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f183($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l2;
if ($t1) { break 1; }
$l0 = 0;
$l2 = 0;
break 2;
} while (false);
$t2 = $l1 + 36; $t3 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l1 + 32; $t5 = 0; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l1 + 20; $t7 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l1 + 16; $t9 = 0; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l2 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = $l1 + 40; $t12 = $l2; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l1 + 24; $t14 = $l2; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0 + 8; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l2 = unpack('V', $__astroPHP_M, $t15)[1];
$l0 = 1;
} while (false);
$t16 = $l1 + 44; $t17 = $l2; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l1 + 28; $t19 = $l0; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l1 + 12; $t21 = $l0; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
f218(($l1 + 12) & 0xFFFFFFFF);
$__astroPHP_G0 = ($l1 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f184($l0) {
\AstroPHP\Internal\Budget::enter();
try {
f206($l0, 1, 1);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f185($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l0 = unpack('V', $__astroPHP_M, $t1)[1];
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t2 = ($l1 === 0);
if ($t2) { break 2; }
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
f145($l0);
$l0 = ($l0 + 24) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f186($l0) {
\AstroPHP\Internal\Budget::enter();
try {
f206($l0, 8, 24);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f187($l0) {
\AstroPHP\Internal\Budget::enter();
try {
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f188($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l4 = 0;
do {
$l4 = ($l2 + 1) & 0xFFFFFFFF;
$t0 = ($l1 <= $l4);
if ($t0) { break 1; }
$l1 = ((($l1 + ($l2 ^ 4294967295)) & 0xFFFFFFFF) << (2 & 31)) & 0xFFFFFFFF;
$t1 = ($l1 === 0);
if ($t1) { break 1; }
__copy($__astroPHP_M, ($l0 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, ($l0 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l1);
} while (false);
$t2 = (($l0 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t3 = $l3; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

