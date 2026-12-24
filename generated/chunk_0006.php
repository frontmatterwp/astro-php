<?php
namespace AstroPHP\Internal\Generated;
function f189($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l4 = 0;
do {
$l4 = ($l2 + 1) & 0xFFFFFFFF;
$t0 = ($l1 <= $l4);
if ($t0) { break 1; }
$l1 = __mul32((($l1 + ($l2 ^ 4294967295)) & 0xFFFFFFFF), 12);
$t1 = ($l1 === 0);
if ($t1) { break 1; }
__copy($__astroPHP_M, ($l0 + (__mul32($l4, 12))) & 0xFFFFFFFF, ($l0 + (__mul32($l2, 12))) & 0xFFFFFFFF, $l1);
} while (false);
$l2 = ($l0 + (__mul32($l2, 12))) & 0xFFFFFFFF;
$t2 = $l3 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l2 + 8; $t4 = unpack('V', $__astroPHP_M, $t2)[1]; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l3; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$t6 = $l2; $t7 = unpack('P', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
__st64($__astroPHP_M, $t6, $t7);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f190($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l4 = 0;
do {
$l4 = ($l2 + 1) & 0xFFFFFFFF;
$t0 = ($l1 <= $l4);
if ($t0) { break 1; }
$l1 = __mul32((($l1 + ($l2 ^ 4294967295)) & 0xFFFFFFFF), 24);
$t1 = ($l1 === 0);
if ($t1) { break 1; }
__copy($__astroPHP_M, ($l0 + (__mul32($l4, 24))) & 0xFFFFFFFF, ($l0 + (__mul32($l2, 24))) & 0xFFFFFFFF, $l1);
} while (false);
$l2 = ($l0 + (__mul32($l2, 24))) & 0xFFFFFFFF;
$t2 = $l3 + 16; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$t3 = $l2 + 16; $t4 = unpack('P', $__astroPHP_M, $t2)[1]; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
__st64($__astroPHP_M, $t3, $t4);
$t5 = $l3 + 8; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$t6 = $l2 + 8; $t7 = unpack('P', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
__st64($__astroPHP_M, $t6, $t7);
$t8 = $l3; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$t9 = $l2; $t10 = unpack('P', $__astroPHP_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
__st64($__astroPHP_M, $t9, $t10);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f191($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
$t0 = ($l1 !== $l3);
if ($t0) { break 1; }
do {
$l1 = __mul32($l1, 12);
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

function f192($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
$t0 = ($l1 !== $l3);
if ($t0) { break 1; }
do {
$l1 = __mul32($l1, 24);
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

function f193($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l5 = 0;
$l5 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
f194(($l5 + 8) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4);
do {
$t0 = $l5 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l4 === 4294967295);
if ($t1) { break 1; }
$t2 = $l5 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
f2937($l4, unpack('V', $__astroPHP_M, $t2)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l5 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f194($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l6 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l6;
$l7 = 0;
do {
do {
$t0 = $l5;
if ($t0) { break 1; }
break 2;
} while (false);
$l2 = ($l3 + $l2) & 0xFFFFFFFF;
$t1 = ($l2 < $l3);
if ($t1) { break 1; }
$l7 = (($l5 === 1)) ? 8 : ((($l5 < 1025)) ? 4 : 1);
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l8 = ((unpack('V', $__astroPHP_M, $t2)[1]) << (1 & 31)) & 0xFFFFFFFF;
$l8 = (($l8 > $l2)) ? $l8 : $l2;
$l7 = (($l7 > $l8)) ? $l7 : $l8;
f207(($l6 + 4) & 0xFFFFFFFF, $l1, $l7, $l4, $l5);
do {
$t3 = $l6 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ((unpack('V', $__astroPHP_M, $t3)[1]) !== 1);
if ($t4) { break 1; }
$t5 = $l6 + 12; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l8 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l6 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l7 = unpack('V', $__astroPHP_M, $t6)[1];
break 2;
} while (false);
$t7 = $l6 + 8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l5 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l1; $t9 = $l7; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l1 + 4; $t11 = $l5; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$l7 = 4294967295;
} while (false);
$t12 = $l0 + 4; $t13 = $l8; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0; $t15 = $l7; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$__astroPHP_G0 = ($l6 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f195($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
f143(($l4 + 4) & 0xFFFFFFFF, $l1, $l2);
do {
do {
$t0 = $l4 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ((unpack('V', $__astroPHP_M, $t0)[1]) !== 4294967295);
if ($t1) { break 1; }
$t2 = $l4 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l4 + 16; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l2 = ((unpack('V', $__astroPHP_M, $t2)[1]) + (__mul32((unpack('V', $__astroPHP_M, $t3)[1]), 24))) & 0xFFFFFFFF;
$t4 = $l2; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l5 = unpack('P', $__astroPHP_M, $t4)[1];
$t5 = $l3; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$t6 = $l2; $t7 = unpack('P', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
__st64($__astroPHP_M, $t6, $t7);
$t8 = $l0; $t9 = $l5; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
__st64($__astroPHP_M, $t8, $t9);
$t10 = $l2 + 8; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$l5 = unpack('P', $__astroPHP_M, $t10)[1];
$t11 = $l3 + 8; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$t12 = $l2 + 8; $t13 = unpack('P', $__astroPHP_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
$t14 = $l0 + 8; $t15 = $l5; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$t16 = $l2 + 16; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$l5 = unpack('P', $__astroPHP_M, $t16)[1];
$t17 = $l3 + 16; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$t18 = $l2 + 16; $t19 = unpack('P', $__astroPHP_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
$t20 = $l0 + 16; $t21 = $l5; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__st64($__astroPHP_M, $t20, $t21);
break 2;
} while (false);
$t22 = f203(($l4 + 4) & 0xFFFFFFFF, $l3);
$t23 = $l0; $t24 = 255; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255);
} while (false);
$__astroPHP_G0 = ($l4 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f196($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
f194(($l1 + 8) & 0xFFFFFFFF, $l0, unpack('V', $__astroPHP_M, $t0)[1], 1, 8, 24);
do {
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l0 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l0 === 4294967295);
if ($t2) { break 1; }
$t3 = $l1 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
f2937($l0, unpack('V', $__astroPHP_M, $t3)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f197($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f152(($l2 + 8) & 0xFFFFFFFF, $l1, 8, 24);
$t0 = $l2 + 8; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l3 = unpack('P', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 8; $t2 = 0; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0; $t4 = $l3; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
__st64($__astroPHP_M, $t3, $t4);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f198($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
f142();
do {
$t1 = $l3;
if ($t1) { break 1; }
$t2 = f138($l2, $l1);
$l1 = $t2;
break 2;
} while (false);
$t3 = f141($l2, $l1);
$l1 = $t3;
} while (false);
$t4 = $l0 + 4; $t5 = $l2; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0; $t7 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f199($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
f200($l0, $l1, ($l1 + $l2) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f200($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
f153($l0, $l1, ($l2 - $l1) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f201($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
$t0 = $l1 + 16; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ((unpack('V', $__astroPHP_M, $t0)[1]) === 0);
if ($t1) { break 1; }
f168(($l3 + 12) & 0xFFFFFFFF, ($l1 + 16) & 0xFFFFFFFF, $l1, $l2, ($l1 + 12) & 0xFFFFFFFF, $l3);
$t2 = $l1 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
break 2;
} while (false);
$t3 = $l1 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
f156($l3);
$t4 = $l3; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l5 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l4 + 4; $t6 = 0; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4; $t8 = $l5; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l3 + 24; $t10 = $l5; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l3 + 28; $t12 = 0; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
f202(($l3 + 12) & 0xFFFFFFFF, ($l3 + 24) & 0xFFFFFFFF, $l1, $l2);
} while (false);
$t13 = $l0 + 12; $t14 = $l4; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l3 + 20; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = $l0 + 8; $t17 = unpack('V', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l3 + 12; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$t19 = $l0; $t20 = unpack('P', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
$t21 = $l4 + 8; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = $l4 + 8; $t23 = ((unpack('V', $__astroPHP_M, $t21)[1]) + 1) & 0xFFFFFFFF; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f202($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l4 + 402; if ($t1 < 0 || $t1 + 2 > $__astroPHP_N) __oob($t1);
$l5 = (ord($__astroPHP_M[$t1]) | (ord($__astroPHP_M[$t1 + 1]) << 8));
$t2 = ($l5 < 11);
if ($t2) { break 1; }
f2953(1062176, 32, 1062208);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t3 = $l4 + 402; $t4 = ($l5 + 1) & 0xFFFFFFFF; if ($t3 < 0 || $t3 + 2 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255);
$l6 = ($l4 + (__mul32($l5, 12))) & 0xFFFFFFFF;
$t5 = $l2 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l6 + 276; $t7 = unpack('V', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l2; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$t9 = $l6 + 268; $t10 = unpack('P', $__astroPHP_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
__st64($__astroPHP_M, $t9, $t10);
$t11 = $l0 + 8; $t12 = $l5; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0; $t14 = $l4; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l1 + 4; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = $l0 + 4; $t17 = unpack('V', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$l4 = ($l4 + (__mul32($l5, 24))) & 0xFFFFFFFF;
$t18 = $l3; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$t19 = $l4; $t20 = unpack('P', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
$t21 = $l3 + 8; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$t22 = $l4 + 8; $t23 = unpack('P', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
$t24 = $l3 + 16; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$t25 = $l4 + 16; $t26 = unpack('P', $__astroPHP_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f203($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f201($l2, $l0, $l1);
$t0 = $l2 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l2; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l0 = unpack('V', $__astroPHP_M, $t1)[1];
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return ($l0 + (__mul32($l1, 24))) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f204($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = 0;
$l5 = 4;
do {
$t0 = ($l3 === 0);
if ($t0) { break 1; }
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l6 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l6 === 0);
if ($t2) { break 1; }
$t3 = $l0 + 4; $t4 = $l2; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l0; $t7 = unpack('V', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$l4 = __mul32($l6, $l3);
$l5 = 8;
} while (false);
$t8 = (($l0 + $l5) & 0xFFFFFFFF); $t9 = $l4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f205($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
f204(($l5 + 4) & 0xFFFFFFFF, $l1, $l3, $l4);
do {
do {
$t0 = $l5 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l6 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l6 === 0);
if ($t1) { break 1; }
$t2 = $l5 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l7 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l5 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l8 = unpack('V', $__astroPHP_M, $t3)[1];
do {
do {
$t4 = $l2;
if ($t4) { break 1; }
f174($l8, $l6, $l7);
$t5 = $l1 + 4; $t6 = $l3; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
$l3 = __mul32($l4, $l2);
do {
do {
do {
$t7 = $l4;
if ($t7) { break 1; }
$t8 = ($l7 === 0);
if ($t8) { break 2; }
f139($l8, $l7, $l6);
break 2;
} while (false);
$t9 = f140($l8, $l7, $l6, $l3);
$l4 = $t9;
break 2;
} while (false);
$l4 = $l6;
} while (false);
$t10 = ($l4 === 0);
if ($t10) { break 3; }
$t11 = $l1 + 4; $t12 = $l4; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
} while (false);
$t13 = $l1; $t14 = $l2; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
} while (false);
$l6 = 4294967295;
} while (false);
$t15 = $l0 + 4; $t16 = $l3; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0; $t18 = $l6; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$__astroPHP_G0 = ($l5 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f206($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
f204(($l3 + 4) & 0xFFFFFFFF, $l0, $l1, $l2);
do {
$t0 = $l3 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
$t2 = $l3 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l3 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
f174(unpack('V', $__astroPHP_M, $t2)[1], $l2, unpack('V', $__astroPHP_M, $t3)[1]);
} while (false);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f207($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
$l6 = 1;
$l7 = 4;
do {
do {
$l8 = __mul64($l4, $l2);
$t0 = ((__shru64($l8, 32)) & 0xFFFFFFFF);
if ($t0) { break 1; }
$l2 = ($l8 & 0xFFFFFFFF);
$t1 = ($l2 > ((2147483648 - $l3) & 0xFFFFFFFF));
if ($t1) { break 1; }
f204(($l5 + 20) & 0xFFFFFFFF, $l1, $l3, $l4);
do {
do {
$t2 = $l5 + 24; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = ((unpack('V', $__astroPHP_M, $t2)[1]) === 0);
if ($t3) { break 1; }
do {
$t4 = $l5 + 28; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l4 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l4;
if ($t5) { break 1; }
f198(($l5 + 8) & 0xFFFFFFFF, $l3, $l2, 0);
$t6 = $l5 + 12; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l1 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l5 + 8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l4 = unpack('V', $__astroPHP_M, $t7)[1];
break 3;
} while (false);
$t8 = $l5 + 20; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = f140(unpack('V', $__astroPHP_M, $t8)[1], $l4, $l3, $l2);
$l4 = $t9;
$l1 = $l2;
break 2;
} while (false);
f198($l5, $l3, $l2, 0);
$t10 = $l5 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l1 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = $l5; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l4 = unpack('V', $__astroPHP_M, $t11)[1];
} while (false);
do {
$t12 = $l4;
if ($t12) { break 1; }
$t13 = $l0 + 4; $t14 = $l3; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$l7 = 8;
break 3;
} while (false);
$t15 = $l0 + 4; $t16 = $l4; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$l6 = 0;
$l7 = 8;
$l2 = $l1;
break 2;
} while (false);
$l2 = 0;
} while (false);
$t17 = (($l0 + $l7) & 0xFFFFFFFF); $t18 = $l2; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = $l6; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$__astroPHP_G0 = ($l5 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f208($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l5 = 0;
$l6 = 0;
$l5 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
do {
do {
do {
do {
$l6 = __mul64($l4, $l1);
$t0 = ((__shru64($l6, 32)) & 0xFFFFFFFF);
if ($t0) { break 1; }
$l4 = ($l6 & 0xFFFFFFFF);
$t1 = ($l4 > ((2147483648 - $l3) & 0xFFFFFFFF));
if ($t1) { break 1; }
$t2 = $l4;
if ($t2) { break 2; }
$t3 = $l0 + 8; $t4 = $l3; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$l3 = 0;
$t5 = $l0 + 4; $t6 = 0; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
break 4;
} while (false);
$t7 = $l0 + 4; $t8 = 0; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
break 2;
} while (false);
f198(($l5 + 8) & 0xFFFFFFFF, $l3, $l4, $l2);
do {
$t9 = $l5 + 8; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l2 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = ($l2 === 0);
if ($t10) { break 1; }
$t11 = $l0 + 8; $t12 = $l2; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0 + 4; $t14 = $l1; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$l3 = 0;
break 3;
} while (false);
$t15 = $l0 + 8; $t16 = $l4; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0 + 4; $t18 = $l3; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
} while (false);
$l3 = 1;
} while (false);
$t19 = $l0; $t20 = $l3; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$__astroPHP_G0 = ($l5 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f209($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ((unpack('V', $__astroPHP_M, $t0)[1]) <= $l3);
if ($t2) { break 1; }
f205(($l2 + 8) & 0xFFFFFFFF, $l1, $l3, 1, 1);
$t3 = $l2 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l3 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l3 !== 4294967295);
if ($t4) { break 2; }
$t5 = $l1 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l3 = unpack('V', $__astroPHP_M, $t5)[1];
} while (false);
$t6 = $l0 + 4; $t7 = $l3; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l1 + 4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l0; $t10 = unpack('V', $__astroPHP_M, $t8)[1]; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
$t11 = $l2 + 12; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
f2937($l3, unpack('V', $__astroPHP_M, $t11)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f210() {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l0 = 0;
$l1 = 0;
$l0 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l0;
f198(($l0 + 8) & 0xFFFFFFFF, 8, 456, 0);
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$__astroPHP_G0 = ($l0 + 16) & 0xFFFFFFFF;
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f211() {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l0 = 0;
$l1 = 0;
$l0 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l0;
f198(($l0 + 8) & 0xFFFFFFFF, 8, 408, 0);
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$__astroPHP_G0 = ($l0 + 16) & 0xFFFFFFFF;
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f212($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = f2956(unpack('V', $__astroPHP_M, $t0)[1], unpack('V', $__astroPHP_M, $t1)[1], $l1, $l2);
return $t2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f213($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1; $t2 = 0; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
do {
do {
$t3 = ($l2 !== 1);
if ($t3) { break 1; }
$t4 = $l1 + 12; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l2 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l1 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l3 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l1 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = ($l1 === 0);
if ($t7) { break 2; }
$t8 = $l0 + 8; $t9 = $l2; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0 + 4; $t11 = $l3; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0; $t13 = $l1; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
return;
} while (false);
$t14 = $l0; $t15 = 0; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
return;
} while (false);
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$t16 = $l2;
if ($t16) { break 1; }
$t17 = $l0 + 4; $t18 = 0; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
__st64($__astroPHP_M, $t17, $t18);
$t19 = $l0; $t20 = $l3; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
return;
} while (false);
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t21 = $l3 + 408; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l3 = unpack('V', $__astroPHP_M, $t21)[1];
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f214($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l1 !== 1);
if ($t1) { break 1; }
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = unpack('V', $__astroPHP_M, $t2)[1];
if ($t3) { break 1; }
$l2 = ($l0 + 8) & 0xFFFFFFFF;
$t4 = $l0 + 12; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l3 = unpack('V', $__astroPHP_M, $t4)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$t5 = $l2; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l2 = unpack('V', $__astroPHP_M, $t5)[1];
do {
$t6 = $l3;
if ($t6) { break 1; }
$t7 = $l0 + 8; $t8 = 0; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
__st64($__astroPHP_M, $t7, $t8);
$t9 = $l0 + 4; $t10 = $l2; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0; $t12 = 1; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
break 3;
} while (false);
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l2 = ($l2 + 408) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return ($l1) ? (($l0 + 4) & 0xFFFFFFFF) : 0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f215($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l1 = unpack('V', $__astroPHP_M, $t2)[1];
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t3 = $l3 + 402; if ($t3 < 0 || $t3 + 2 > $__astroPHP_N) __oob($t3);
$t4 = ($l2 < ((ord($__astroPHP_M[$t3]) | (ord($__astroPHP_M[$t3 + 1]) << 8))));
if ($t4) { break 2; }
do {
$t5 = $l3 + 264; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l4 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l4;
if ($t6) { break 1; }
$t7 = $l0 + 8; $t8 = $l1; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0 + 4; $t10 = $l3; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0; $t12 = 0; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
return;
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t13 = $l3 + 400; if ($t13 < 0 || $t13 + 2 > $__astroPHP_N) __oob($t13);
$l2 = (ord($__astroPHP_M[$t13]) | (ord($__astroPHP_M[$t13 + 1]) << 8));
$l3 = $l4;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t14 = $l0 + 8; $t15 = $l2; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l0 + 4; $t17 = $l1; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l0; $t19 = $l3; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f216($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
$t0 = $l1 + 32; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l3;
if ($t1) { break 1; }
f213(($l2 + 20) & 0xFFFFFFFF, $l1);
do {
$t2 = $l2 + 20; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = ((unpack('V', $__astroPHP_M, $t2)[1]) === 0);
if ($t3) { break 1; }
f175(($l2 + 20) & 0xFFFFFFFF);
} while (false);
$t4 = $l0; $t5 = 0; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
break 2;
} while (false);
$t6 = $l1 + 32; $t7 = ($l3 + 4294967295) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
do {
$t8 = f214($l1);
$l1 = $t8;
$t9 = ($l1 === 0);
if ($t9) { break 1; }
f180(($l2 + 8) & 0xFFFFFFFF, $l1);
$t10 = $l2 + 16; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = $l0 + 8; $t12 = unpack('V', $__astroPHP_M, $t10)[1]; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l2 + 8; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$t14 = $l0; $t15 = unpack('P', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
break 2;
} while (false);
f2988(1062304);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f217($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
$t0 = ($l0 < 128);
if ($t0) { break 1; }
$l2 = ($l0 & 63) | 4294967168;
$l3 = $l0 >> (6 & 31);
do {
$t1 = ($l0 >= 2048);
if ($t1) { break 1; }
$t2 = $l1 + 1; $t3 = $l2; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255);
$t4 = $l1; $t5 = $l3 | 192; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255);
return;
} while (false);
$l4 = $l0 >> (12 & 31);
$l3 = ($l3 & 63) | 4294967168;
do {
$t6 = ($l0 > 65535);
if ($t6) { break 1; }
$t7 = $l1 + 2; $t8 = $l2; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255);
$t9 = $l1 + 1; $t10 = $l3; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255);
$t11 = $l1; $t12 = $l4 | 224; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255);
return;
} while (false);
$t13 = $l1 + 3; $t14 = $l2; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255);
$t15 = $l1 + 2; $t16 = $l3; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255);
$t17 = $l1 + 1; $t18 = ($l4 & 63) | 4294967168; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255);
$t19 = $l1; $t20 = ($l0 >> (18 & 31)) | 4294967280; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255);
return;
} while (false);
$t21 = $l1; $t22 = $l0; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f218($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
f216(($l1 + 4) & 0xFFFFFFFF, $l0);
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 2; }
$t2 = $l1 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
f184(((($l2 + (__mul32($l3, 12))) & 0xFFFFFFFF) + 268) & 0xFFFFFFFF);
f145(($l2 + (__mul32($l3, 24))) & 0xFFFFFFFF);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f219($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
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
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = unpack('V', $__astroPHP_M, $t0)[1];
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } elseif ($t1 === 4) { break 5; } elseif ($t1 === 5) { break 6; } elseif ($t1 === 6) { break 7; } elseif ($t1 === 7) { break 8; } elseif ($t1 === 8) { break 9; } elseif ($t1 === 9) { break 10; } elseif ($t1 === 10) { break 11; } elseif ($t1 === 11) { break 12; } elseif ($t1 === 12) { break 13; } elseif ($t1 === 13) { break 14; } elseif ($t1 === 14) { break 15; } elseif ($t1 === 15) { break 16; } elseif ($t1 === 16) { break 17; } elseif ($t1 === 17) { break 18; } elseif ($t1 === 18) { break 19; } elseif ($t1 === 19) { break 20; } elseif ($t1 === 20) { break 21; } elseif ($t1 === 21) { break 22; } elseif ($t1 === 22) { break 23; } elseif ($t1 === 23) { break 24; } elseif ($t1 === 24) { break 25; } else { break 1; }
} while (false);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l0 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = f2980($l1, unpack('V', $__astroPHP_M, $t2)[1], unpack('V', $__astroPHP_M, $t3)[1]);
$s0 = $t4;
return $s0;
} while (false);
$t5 = f3013(($l0 + 4) & 0xFFFFFFFF, $l1);
$s0 = $t5;
return $s0;
} while (false);
$t6 = f2980($l1, 1062320, 24);
$s0 = $t6;
return $s0;
} while (false);
$t7 = f2980($l1, 1062344, 27);
$s0 = $t7;
return $s0;
} while (false);
$t8 = f2980($l1, 1062371, 26);
$s0 = $t8;
return $s0;
} while (false);
$t9 = f2980($l1, 1062397, 25);
$s0 = $t9;
return $s0;
} while (false);
$t10 = f2980($l1, 1062422, 12);
$s0 = $t10;
return $s0;
} while (false);
$t11 = f2980($l1, 1062434, 19);
$s0 = $t11;
return $s0;
} while (false);
$t12 = f2980($l1, 1062453, 19);
$s0 = $t12;
return $s0;
} while (false);
$t13 = f2980($l1, 1062472, 14);
$s0 = $t13;
return $s0;
} while (false);
$t14 = f2980($l1, 1062486, 14);
$s0 = $t14;
return $s0;
} while (false);
$t15 = f2980($l1, 1062500, 12);
$s0 = $t15;
return $s0;
} while (false);
$t16 = f2980($l1, 1062512, 14);
$s0 = $t16;
return $s0;
} while (false);
$t17 = f2980($l1, 1062526, 14);
$s0 = $t17;
return $s0;
} while (false);
$t18 = f2980($l1, 1062540, 19);
$s0 = $t18;
return $s0;
} while (false);
$t19 = f2980($l1, 1062559, 26);
$s0 = $t19;
return $s0;
} while (false);
$t20 = f2980($l1, 1062585, 62);
$s0 = $t20;
return $s0;
} while (false);
$t21 = f2980($l1, 1062647, 20);
$s0 = $t21;
return $s0;
} while (false);
$t22 = f2980($l1, 1062667, 52);
$s0 = $t22;
return $s0;
} while (false);
$t23 = f2980($l1, 1062719, 44);
$s0 = $t23;
return $s0;
} while (false);
$t24 = f2980($l1, 1062763, 36);
$s0 = $t24;
return $s0;
} while (false);
$t25 = f2980($l1, 1062799, 14);
$s0 = $t25;
return $s0;
} while (false);
$t26 = f2980($l1, 1062813, 19);
$s0 = $t26;
return $s0;
} while (false);
$t27 = f2980($l1, 1062832, 28);
$s0 = $t27;
return $s0;
} while (false);
$t28 = f2980($l1, 1062860, 24);
return $t28;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f220($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = f3011(unpack('V', $__astroPHP_M, $t0)[1], unpack('V', $__astroPHP_M, $t1)[1], $l1);
return $t2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f221($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l0; $t1 = 5; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255);
$t2 = $l1 + 12; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$t3 = $l2 + 4; $t4 = unpack('P', $__astroPHP_M, $t2)[1]; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
__st64($__astroPHP_M, $t3, $t4);
$t5 = $l2 + 1; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$t6 = $l0 + 1; $t7 = unpack('P', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
__st64($__astroPHP_M, $t6, $t7);
$t8 = $l1 + 20; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l2 + 12; $t10 = unpack('V', $__astroPHP_M, $t8)[1]; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l2 + 8; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$t12 = $l0 + 8; $t13 = unpack('P', $__astroPHP_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
do {
$t14 = $l1; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = ((unpack('V', $__astroPHP_M, $t14)[1]) === 4294967295);
if ($t15) { break 1; }
f184($l1);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f222($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l2 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l0 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l2 + 56; $t2 = 0; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l2 + 48; $t4 = 4294967296; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
__st64($__astroPHP_M, $t3, $t4);
$t5 = $l2 + 28; $t6 = 1062884; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l2 + 32; $t8 = 1610612768; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
__st64($__astroPHP_M, $t7, $t8);
$t9 = $l2 + 24; $t10 = ($l2 + 48) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
do {
$t11 = f219($l0, ($l2 + 24) & 0xFFFFFFFF);
$t12 = ($t11 === 0);
if ($t12) { break 1; }
f2990(1062924, 55, ($l2 + 63) & 0xFFFFFFFF, 1062908, 1062980);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t13 = $l2 + 56; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = $l2 + 16; $t15 = unpack('V', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l2 + 48; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$t17 = $l2 + 8; $t18 = unpack('P', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
__st64($__astroPHP_M, $t17, $t18);
$t19 = $l2 + 44; $t20 = 7; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l2 + 40; $t22 = ($l0 + 16) & 0xFFFFFFFF; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l2 + 36; $t24 = 7; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l2 + 32; $t26 = ($l0 + 12) & 0xFFFFFFFF; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l2 + 28; $t28 = 8; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l2 + 24; $t30 = ($l2 + 8) & 0xFFFFFFFF; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = f212($l1, 1060846, ($l2 + 24) & 0xFFFFFFFF);
$l0 = $t31;
f184(($l2 + 8) & 0xFFFFFFFF);
$__astroPHP_G0 = ($l2 + 64) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f223($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f2980($l1, 1062996, 5);
return $t0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f224($l0, $l1) {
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
f179($l0, $l3);
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
f217($l1, ((unpack('V', $__astroPHP_M, $t3)[1]) + $l2) & 0xFFFFFFFF);
$t4 = $l0 + 8; $t5 = ($l3 + $l2) & 0xFFFFFFFF; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
return 0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f225($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
f153($l0, $l1, $l2);
return 0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f226($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l0 + 16; $t1 = $l1; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
__st64($__astroPHP_M, $t0, $t1);
$t2 = $l0; $t3 = 2; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255);
$t4 = $l0 + 8; $t5 = __shru64($l1, 63); if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
__st64($__astroPHP_M, $t4, $t5);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f227($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l0 + 20; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l0 + 12; $t3 = 0; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0; $t5 = 4294967295; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f228($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
f197($l0, ($l1 & 1) ? $l2 : 0);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f229($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$l3 = -1;
do {
$t0 = __ltu64(-9007199254740993, ((unpack('q', pack('e', $l1))[1]) << (1 & 63)));
if ($t0) { break 1; }
$t1 = $l2 + 16; $t2 = $l1; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
__stb($__astroPHP_M, $t1, pack('e', $t2));
$l3 = 2;
} while (false);
$t3 = $l2 + 8; $t4 = $l3; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
__st64($__astroPHP_M, $t3, $t4);
$t5 = $l2 + 24; $t6 = 0; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255);
f144($l0, ($l2 + 8) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF);
$__astroPHP_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f230($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f2956($l0, 1062884, $l1, $l2);
return $t0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f231($l0, $l1, $l2, $l3) {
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
$l5 = ((($l2 & 0xFFFFFFFF)) + 4294966221) & 0xFFFFFFFF;
$l6 = __mul32($l5, 315653);
do {
do {
$t0 = $l3;
if ($t0) { break 1; }
$l3 = (__s32((($l6 + 4294836224) & 0xFFFFFFFF)) >> (20 & 31)) & 0xFFFFFFFF;
f232(($l4 + 48) & 0xFFFFFFFF, $l3 ^ 4294967295);
$t1 = $l4 + 48; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$l2 = unpack('P', $__astroPHP_M, $t1)[1];
$t2 = $l4 + 56; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$l5 = (((((__mul32($l3, 16559509)) + 16559509) & 0xFFFFFFFF) >> (16 & 31)) + $l5) & 0xFFFFFFFF;
f233(($l4 + 48) & 0xFFFFFFFF, $l2, unpack('P', $__astroPHP_M, $t2)[1], $l1 << (((($l5 + 7) & 0xFFFFFFFF)) & 63));
$t3 = $l4 + 48; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$l9 = unpack('P', $__astroPHP_M, $t3)[1];
$t4 = $l4 + 56; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l1 = ($l9 << (58 & 63)) | (__shru64((unpack('P', $__astroPHP_M, $t4)[1]), 6));
f3028(($l4 + 32) & 0xFFFFFFFF, $l1, 0, 10, 0);
$l2 = __shru64($l2, (((0 - $l5) & 0xFFFFFFFF)));
$l10 = __shru64($l2, 1);
f3028(($l4 + 16) & 0xFFFFFFFF, __sub64($l1, $l10), 0, 10, 0);
$l7 = (int)(__ltu64(($l1 ^ -1), $l2));
$l5 = $l7 | ((int)(__ltu64($l1, $l10)));
$t5 = $l4 + 40; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$t6 = $l4 + 32; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$l1 = unpack('P', $__astroPHP_M, $t6)[1];
$l6 = (((__add64((unpack('P', $__astroPHP_M, $t5)[1]), (((int)(__ltu64((__add64($l1, 9223372036854775806)), $l1)))))) & 0xFFFFFFFF)) & 255;
$t7 = $l4 + 24; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$t8 = $l4 + 16; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l1 = unpack('P', $__astroPHP_M, $t8)[1];
$l8 = (((__add64((unpack('P', $__astroPHP_M, $t7)[1]), (((int)(__ltu64((__add64($l1, -2)), $l1)))))) & 0xFFFFFFFF)) & 255;
$l6 = (($l6 > $l8)) ? $l6 : $l8;
$l1 = __add64((__shru64($l9, 6)), $l7);
break 2;
} while (false);
$l3 = (__s32($l6) >> (20 & 31)) & 0xFFFFFFFF;
f232(($l4 + 48) & 0xFFFFFFFF, $l3 ^ 4294967295);
$t9 = $l4 + 48; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l9 = unpack('P', $__astroPHP_M, $t9)[1];
$t10 = $l4 + 56; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$l5 = (((((__mul32($l3, 16559509)) + 16559509) & 0xFFFFFFFF) >> (16 & 31)) + $l5) & 0xFFFFFFFF;
f233(($l4 + 48) & 0xFFFFFFFF, $l9, unpack('P', $__astroPHP_M, $t10)[1], $l1 << (((($l5 + 7) & 0xFFFFFFFF)) & 63));
$t11 = $l4 + 48; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$l10 = unpack('P', $__astroPHP_M, $t11)[1];
$t12 = $l4 + 56; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$l2 = ($l10 << (58 & 63)) | (__shru64((unpack('P', $__astroPHP_M, $t12)[1]), 6));
f3028($l4, $l2, 0, 10, 0);
$l1 = __add64((__shru64($l9, (((0 - $l5) & 0xFFFFFFFF)))), (($l1 ^ -1) & 1));
$l6 = (int)(__ltu64(($l2 ^ -1), $l1));
$l5 = $l6 | ((int)(__ltu64($l2, $l1)));
$l1 = __add64((__shru64($l10, 6)), $l6);
$t13 = $l4 + 8; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$t14 = $l4; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
$l9 = unpack('P', $__astroPHP_M, $t14)[1];
$l6 = (($l2 === 4611686018427387904)) ? 2 : (((__add64((unpack('P', $__astroPHP_M, $t13)[1]), (((int)(__ltu64((__add64($l9, -9223372036854775802)), $l9)))))) & 0xFFFFFFFF));
} while (false);
$t15 = $l0 + 12; $t16 = $l6; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255);
$t17 = $l0 + 8; $t18 = $l3; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = $l1; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
$t21 = $l0 + 13; $t22 = $l5 ^ 1; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255);
$__astroPHP_G0 = ($l4 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f232($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$l3 = ($l1 + 303) & 0xFFFFFFFF;
$l4 = __divu($l3, 28);
$l5 = ($l4 << (4 & 31)) & 0xFFFFFFFF;
$t0 = $l5 + 1063448; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l6 = unpack('P', $__astroPHP_M, $t0)[1];
$t1 = (((($l3 - (__mul32($l4, 28))) & 0xFFFFFFFF) << (3 & 31)) & 0xFFFFFFFF) + 1063216; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$l7 = unpack('P', $__astroPHP_M, $t1)[1];
f3028($l2, $l6, 0, $l7, 0);
$t2 = $l5 + 1063440; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$l8 = unpack('P', $__astroPHP_M, $t2)[1];
f3028(($l2 + 16) & 0xFFFFFFFF, $l8, 0, $l7, 0);
do {
$l9 = __mul64($l8, $l7);
$t3 = $l2 + 8; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$l8 = __add64($l9, (unpack('P', $__astroPHP_M, $t3)[1]));
$t4 = $l2 + 24; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l9 = __add64((((int)(__ltu64($l8, $l9)))), (unpack('P', $__astroPHP_M, $t4)[1]));
$t5 = ($l9 < 0);
if ($t5) { break 1; }
$l9 = ($l9 << (1 & 63)) | (__shru64($l8, 63));
$l8 = ($l8 << (1 & 63)) | (__shru64((__mul64($l6, $l7)), 63));
} while (false);
$t6 = $l0; $t7 = $l9; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
__st64($__astroPHP_M, $t6, $t7);
$l1 = ($l1 + 293) & 0xFFFFFFFF;
$t8 = (($l1 >> (3 & 31)) & 536870908) + 1063808; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l0 + 8; $t10 = __sub64($l8, ((((unpack('V', $__astroPHP_M, $t8)[1]) >> ($l1 & 31)) & 1))); if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
__st64($__astroPHP_M, $t9, $t10);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f233($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l4 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
f3028($l4, $l3, 0, $l1, 0);
f3028(($l4 + 16) & 0xFFFFFFFF, $l3, 0, $l2, 0);
$t0 = $l4 + 24; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l3 = unpack('P', $__astroPHP_M, $t0)[1];
$t1 = $l4; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$l1 = __add64($l3, (unpack('P', $__astroPHP_M, $t1)[1]));
$t2 = $l0 + 8; $t3 = $l1; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l4 + 8; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$t5 = $l0; $t6 = __add64((((int)(__ltu64($l1, $l3)))), (unpack('P', $__astroPHP_M, $t4)[1])); if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
__st64($__astroPHP_M, $t5, $t6);
$__astroPHP_G0 = ($l4 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f234($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l2 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l1 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = (__s32((unpack('V', $__astroPHP_M, $t0)[1])) > __s32($l1));
if ($t2) { break 1; }
$t3 = $l0 + 8; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l2 = ord($__astroPHP_M[$t3]);
$t4 = (($l0 + (($l2) ? 0 : 4)) & 0xFFFFFFFF); if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l0 = unpack('V', $__astroPHP_M, $t4)[1];
do {
$t5 = $l2;
if ($t5) { break 1; }
$s0 = (int)((__s32($l1) <= __s32($l0)));
return $s0;
} while (false);
$l2 = (int)((__s32($l1) < __s32($l0)));
} while (false);
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

