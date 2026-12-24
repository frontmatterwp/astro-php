<?php
namespace AstroPHP\Internal\Generated;
function f2843($l0, $l1, $l2) {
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
do {
$t0 = $l1 & 255;
if ($t0) { break 1; }
f2842(($l3 + 20) & 0xFFFFFFFF, $l2, 1, 1, 1);
$t1 = $l3 + 24; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l1 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l3 + 20; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = ((unpack('V', $__astroPHP_M, $t2)[1]) === 0);
if ($t3) { break 2; }
$t4 = $l3 + 28; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
f2937($l1, unpack('V', $__astroPHP_M, $t4)[1]);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2841(($l3 + 8) & 0xFFFFFFFF, $l2, 1, 1);
$t5 = $l3 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l4 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l3 + 12; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l5 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l0 + 4; $t8 = $l5; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0; $t10 = $l4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
do {
$t11 = ($l2 === 0);
if ($t11) { break 1; }
__fill($__astroPHP_M, $l5, $l1, $l2);
} while (false);
$t12 = $l0 + 8; $t13 = $l2; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
break 2;
} while (false);
$t14 = $l3 + 28; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l4 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l0 + 8; $t16 = $l2; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0 + 4; $t18 = $l4; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = $l1; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2844($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l5 = 0;
$l5 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
f2845(($l5 + 8) & 0xFFFFFFFF, $l0, $l1, $l2, $l3, $l4);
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

function f2845($l0, $l1, $l2, $l3, $l4, $l5) {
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
f2848(($l6 + 4) & 0xFFFFFFFF, $l1, $l7, $l4, $l5);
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

function f2846($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
f2849($l0, $l1, ($l2 - $l1) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2847($l0, $l1) {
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
f2844($l0, $l2, $l1, 1, 1);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2848($l0, $l1, $l2, $l3, $l4) {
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

function f2849($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
f2847($l0, $l2);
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

function f2850() {
\AstroPHP\Internal\Budget::enter();
try {
f2957(1125944, 73, 1125980);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2851($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
do {
do {
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l3 !== $l4);
if ($t2) { break 1; }
$l4 = (($l1 > 8)) ? $l1 : 8;
f2852(($l2 + 8) & 0xFFFFFFFF, ($l4 ^ 4294967295) >> (31 & 31), $l4, 1126056);
$t3 = $l2 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l5 = unpack('V', $__astroPHP_M, $t3)[1];
do {
do {
$t4 = $l2 + 12; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l6 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l0 + 12; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l7 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l7 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l3 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l3 + 16; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l1 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = ($l6 > $l1);
if ($t8) { break 1; }
$l1 = (($l1 - $l6) & 0xFFFFFFFF) & ((0 - $l5) & 0xFFFFFFFF);
$t9 = $l3; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = ($l1 < (unpack('V', $__astroPHP_M, $t9)[1]));
if ($t10) { break 1; }
$t11 = $l3 + 16; $t12 = $l1; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
break 2;
} while (false);
$t13 = f2853($l7, $l5, $l6);
$l1 = $t13;
$t14 = ($l1 === 0);
if ($t14) { break 4; }
} while (false);
$t15 = $l0 + 4; $t16 = $l1; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0; $t18 = $l1; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$l1 = ($l1 + $l4) & 0xFFFFFFFF;
break 2;
} while (false);
$l3 = ($l3 - $l4) & 0xFFFFFFFF;
$l1 = (($l1 > $l3)) ? $l1 : $l3;
$l5 = (($l1 > 8)) ? $l1 : 8;
$l1 = ($l5 + $l3) & 0xFFFFFFFF;
$t19 = ($l1 < $l5);
if ($t19) { break 3; }
f2852(($l2 + 16) & 0xFFFFFFFF, ($l1 ^ 4294967295) >> (31 & 31), $l1, 1126088);
$t20 = $l0 + 4; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l7 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l2 + 20; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l5 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = $l2 + 16; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l6 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = $l0 + 12; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = $l2 + 28; $t25 = unpack('V', $__astroPHP_M, $t23)[1]; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = f2854(($l2 + 28) & 0xFFFFFFFF, $l4, 1, $l3, $l6, $l5);
$l3 = $t26;
$t27 = ($l3 === 0);
if ($t27) { break 4; }
$t28 = $l0; $t29 = $l3; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l0 + 4; $t31 = ($l3 + (($l7 - $l4) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$l1 = ($l3 + $l1) & 0xFFFFFFFF;
} while (false);
$t32 = $l0 + 8; $t33 = $l1; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2989(1125996, 57, 1126072);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2941($l6, $l5);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2852($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l4 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
do {
$t0 = $l1;
if ($t0) { break 1; }
f2990(1125996, 57, ($l4 + 15) & 0xFFFFFFFF, 1126136, $l3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t1 = $l0 + 4; $t2 = $l2; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0; $t4 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$__astroPHP_G0 = ($l4 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2853($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l3 + 8; $t1 = $l2; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 4; $t3 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
do {
do {
$t4 = $l0; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = unpack('V', $__astroPHP_M, $t4)[1];
if ($t5) { break 1; }
$t6 = $l0 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l1 = unpack('V', $__astroPHP_M, $t6)[1];
$l4 = 0;
break 2;
} while (false);
$t7 = $l0 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l5 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l0 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l1 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l1 + 20; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l6 = unpack('V', $__astroPHP_M, $t9)[1];
$l4 = (int)(($l5 >= $l6));
$l5 = ($l5 - $l6) & 0xFFFFFFFF;
} while (false);
$t10 = $l3 + 16; $t11 = $l5; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l3 + 12; $t13 = $l4; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l3 + 20; $t15 = $l1; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l1 + 8; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l4 = unpack('V', $__astroPHP_M, $t16)[1];
$l1 = (($l2 > 16336)) ? $l2 : 16336;
$t17 = $l3 + 24; $t18 = $l1; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$l7 = 0;
do {
$l4 = ($l4 + 4294967272) & 0xFFFFFFFF;
$t19 = (__s32($l4) < __s32(0));
if ($t19) { break 1; }
$l4 = ($l4 << (1 & 31)) & 0xFFFFFFFF;
$t20 = $l3 + 28; $t21 = (($l4 > $l1)) ? $l4 : $l1; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l3 + 32; $t23 = $l0; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l3 + 56; $t25 = ($l3 + 20) & 0xFFFFFFFF; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l3 + 52; $t27 = ($l3 + 4) & 0xFFFFFFFF; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l3 + 48; $t29 = ($l3 + 12) & 0xFFFFFFFF; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l3 + 44; $t31 = ($l3 + 24) & 0xFFFFFFFF; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l3 + 40; $t33 = ($l3 + 28) & 0xFFFFFFFF; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l3 + 36; $t35 = ($l3 + 4) & 0xFFFFFFFF; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l3 + 60; $t37 = ($l3 + 48) & 0xFFFFFFFF; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$l5 = ($l3 + 68) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
$t38 = $l0; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = unpack('V', $__astroPHP_M, $t38)[1];
if ($t39) { break 1; }
$t40 = $l3 + 28; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l1 = unpack('V', $__astroPHP_M, $t40)[1];
break 2;
} while (false);
$t41 = $l3 + 28; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l1 = unpack('V', $__astroPHP_M, $t41)[1];
$t42 = $l3 + 8; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l4 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = $l0 + 4; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l6 = unpack('V', $__astroPHP_M, $t43)[1];
$t44 = ($l4 >= $l6);
if ($t44) { break 1; }
$t45 = ($l6 > 16335);
if ($t45) { break 1; }
$t46 = ($l1 < $l4);
if ($t46) { break 1; }
$t47 = $l0 + 8; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$t48 = (unpack('V', $__astroPHP_M, $t47)[1]) + 20; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$t49 = ((unpack('V', $__astroPHP_M, $t48)[1]) === 0);
if ($t49) { break 2; }
} while (false);
$t50 = $l3 + 24; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$t51 = ($l1 < (unpack('V', $__astroPHP_M, $t50)[1]));
if ($t51) { break 3; }
$t52 = $l3 + 8; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l4 = unpack('V', $__astroPHP_M, $t52)[1];
} while (false);
$t53 = $l3 + 28; $t54 = $l1 >> (1 & 31); if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l3 + 4; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
f2859(($l3 + 64) & 0xFFFFFFFF, $l1, unpack('V', $__astroPHP_M, $t55)[1], $l4);
$t56 = $l3 + 64; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$t57 = ((unpack('V', $__astroPHP_M, $t56)[1]) !== 1);
if ($t57) { break 2; }
$t58 = f2860(($l3 + 60) & 0xFFFFFFFF, $l5);
$l1 = $t58;
$t59 = ($l1 === 0);
if ($t59) { continue 1; }
break;
}
$t60 = $l0 + 8; $t61 = $l1; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l1 + 16; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$t63 = $l3 + 4; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l7 = (((unpack('V', $__astroPHP_M, $t62)[1]) - $l2) & 0xFFFFFFFF) & ((0 - (unpack('V', $__astroPHP_M, $t63)[1])) & 0xFFFFFFFF);
$t64 = $l1 + 16; $t65 = $l7; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l3 + 80) & 0xFFFFFFFF;
return $l7;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2854($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l6 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l6 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l7 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l7 + 16; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l8 = unpack('V', $__astroPHP_M, $t2)[1];
do {
do {
do {
$t3 = ($l2 < $l4);
if ($t3) { break 1; }
$t4 = ($l8 !== $l1);
if ($t4) { break 1; }
$l0 = 0;
$t5 = $l2 & (($l2 + 4294967295) & 0xFFFFFFFF);
if ($t5) { break 3; }
$l9 = ($l5 - $l3) & 0xFFFFFFFF;
$t6 = ($l9 > ((2147483648 - $l2) & 0xFFFFFFFF));
if ($t6) { break 3; }
$t7 = ($l9 > $l1);
if ($t7) { break 1; }
$l0 = (($l8 - $l9) & 0xFFFFFFFF) & ((0 - $l2) & 0xFFFFFFFF);
$t8 = $l7; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = ($l0 < (unpack('V', $__astroPHP_M, $t8)[1]));
if ($t9) { break 1; }
$t10 = $l7 + 16; $t11 = $l0; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = ($l3 === 0);
if ($t12) { break 3; }
break 2;
} while (false);
do {
do {
$t13 = ($l5 > $l8);
if ($t13) { break 1; }
$l0 = (($l8 - $l5) & 0xFFFFFFFF) & ((0 - $l4) & 0xFFFFFFFF);
$t14 = $l7; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = ($l0 < (unpack('V', $__astroPHP_M, $t14)[1]));
if ($t15) { break 1; }
$t16 = $l7 + 16; $t17 = $l0; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
break 2;
} while (false);
$t18 = f2853($l6, $l4, $l5);
$l0 = $t18;
$t19 = $l0;
if ($t19) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$t20 = ($l3 === 0);
if ($t20) { break 2; }
} while (false);
__copy($__astroPHP_M, $l0, $l1, $l3);
} while (false);
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2855() {
\AstroPHP\Internal\Budget::enter();
try {
f2957(1126152, 27, 1126168);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2856($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
do {
do {
do {
do {
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l2 !== $l3);
if ($t2) { break 1; }
do {
do {
$t3 = $l0 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l4 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l2 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l2 + 16; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l3 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = ($l3 < 8);
if ($t6) { break 1; }
$l3 = ($l3 + 4294967288) & 0xFFFFFFFF;
$t7 = $l2; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = ($l3 < (unpack('V', $__astroPHP_M, $t7)[1]));
if ($t8) { break 1; }
$t9 = $l2 + 16; $t10 = $l3; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
break 2;
} while (false);
$t11 = f2853($l4, 1, 8);
$l3 = $t11;
$t12 = ($l3 === 0);
if ($t12) { break 4; }
} while (false);
$t13 = $l0 + 4; $t14 = $l3; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0; $t16 = $l3; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$l3 = ($l3 + 8) & 0xFFFFFFFF;
break 2;
} while (false);
$l2 = ($l2 - $l3) & 0xFFFFFFFF;
$l5 = (($l2 > 8)) ? $l2 : 8;
$l4 = ($l5 + $l2) & 0xFFFFFFFF;
$t17 = ($l4 < $l5);
if ($t17) { break 3; }
f2852($l1, ($l4 ^ 4294967295) >> (31 & 31), $l4, 1126120);
$t18 = $l0 + 4; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l6 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = $l1 + 4; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l5 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = $l1; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l7 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l0 + 12; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = $l1 + 12; $t23 = unpack('V', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = f2854(($l1 + 12) & 0xFFFFFFFF, $l3, 1, $l2, $l7, $l5);
$l2 = $t24;
$t25 = ($l2 === 0);
if ($t25) { break 4; }
$t26 = $l0; $t27 = $l2; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l0 + 4; $t29 = ($l2 + (($l6 - $l3) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$l3 = ($l2 + $l4) & 0xFFFFFFFF;
} while (false);
$t30 = $l0 + 8; $t31 = $l3; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2989(1125996, 57, 1126104);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2941($l7, $l5);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2857($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f2858($l2, $l1);
do {
$t0 = $l2; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ((unpack('V', $__astroPHP_M, $t0)[1]) !== 1);
if ($t1) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t2 = $l2 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l0 + 8; $t4 = unpack('V', $__astroPHP_M, $t2)[1]; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l2 + 4; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$t6 = $l0; $t7 = unpack('P', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
__st64($__astroPHP_M, $t6, $t7);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2858($l0, $l1) {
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
do {
$t0 = $l1;
if ($t0) { break 1; }
$t1 = $l0 + 12; $t2 = 1159856; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
break 2;
} while (false);
$l3 = 1;
$t3 = (__s32($l1) <= __s32(4294967295));
if ($t3) { break 2; }
f2859($l2, $l1, 1, $l1);
$t4 = $l2; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ((unpack('V', $__astroPHP_M, $t4)[1]) === 0);
if ($t5) { break 2; }
$t6 = $l2 + 12; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = $l2 + 24; $t8 = unpack('V', $__astroPHP_M, $t6)[1]; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l2 + 4; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l2 + 16; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = f2861(($l2 + 16) & 0xFFFFFFFF, 1159856);
$l1 = $t12;
$t13 = ($l1 === 0);
if ($t13) { break 2; }
$t14 = $l0 + 12; $t15 = $l1; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
$l3 = 0;
$t16 = $l0 + 4; $t17 = 0; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
} while (false);
$t18 = $l0; $t19 = $l3; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2859($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l4 = 0;
do {
$l2 = (($l2 > 16)) ? $l2 : 16;
$l4 = ((($l3 + $l2) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$t0 = ($l4 < $l3);
if ($t0) { break 1; }
$l3 = 0;
do {
do {
do {
$l4 = $l4 & ((0 - $l2) & 0xFFFFFFFF);
$l1 = (($l1 > $l4)) ? $l1 : $l4;
$t1 = ($l1 < 4096);
if ($t1) { break 1; }
$l4 = ($l1 + 4143) & 0xFFFFFFFF;
$t2 = ($l4 < (($l1 + 48) & 0xFFFFFFFF));
if ($t2) { break 3; }
$l3 = $l4 & 4294963200;
break 2;
} while (false);
$l3 = (1 << (((32 - (__clz32((($l1 + 47) & 0xFFFFFFFF)))) & 0xFFFFFFFF) & 31)) & 0xFFFFFFFF;
} while (false);
$l1 = ($l3 + 4294967272) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967248) & 0xFFFFFFFF;
$t3 = ($l1 < $l3);
if ($t3) { break 2; }
$t4 = $l0 + 12; $t5 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0 + 8; $t7 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0 + 4; $t9 = $l3; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$l3 = 1;
} while (false);
$t10 = $l0; $t11 = $l3; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
return;
} while (false);
f2862();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2860($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l2; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l3; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = ((unpack('V', $__astroPHP_M, $t2)[1]) !== 1);
if ($t3) { break 1; }
$l0 = 0;
$t4 = $l3 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l1; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = ((unpack('V', $__astroPHP_M, $t4)[1]) < (unpack('V', $__astroPHP_M, $t5)[1]));
if ($t6) { break 2; }
} while (false);
$t7 = $l2 + 8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = (unpack('V', $__astroPHP_M, $t7)[1]); if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = f2861($l1, unpack('V', $__astroPHP_M, $t8)[1]);
$l0 = $t9;
} while (false);
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2861($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = 0;
do {
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ((__popcnt($l3)) !== 1);
if ($t1) { break 1; }
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l4 > ((2147483648 - $l3) & 0xFFFFFFFF));
if ($t3) { break 1; }
$t4 = $l0; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l0 = unpack('V', $__astroPHP_M, $t4)[1];
f142();
$t5 = f138($l4, $l3);
$l5 = $t5;
$t6 = ($l5 === 0);
if ($t6) { break 1; }
$l2 = ($l5 + $l0) & 0xFFFFFFFF;
$t7 = $l2 + 12; $t8 = $l1; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l2 + 8; $t10 = $l4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l2 + 4; $t12 = $l3; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l2; $t14 = $l5; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l1 + 20; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = $l2 + 20; $t17 = ((unpack('V', $__astroPHP_M, $t15)[1]) + $l0) & 0xFFFFFFFF; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l2 + 16; $t19 = $l2; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
} while (false);
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2862() {
\AstroPHP\Internal\Budget::enter();
try {
f2850();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2863($l0) {
\AstroPHP\Internal\Budget::enter();
try {
f2857($l0, 0);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2864($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t0 = ($l0 === 1159856);
if ($t0) { break 2; }
$t1 = $l0 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l1 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l0 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
f139(unpack('V', $__astroPHP_M, $t2)[1], unpack('V', $__astroPHP_M, $t3)[1], unpack('V', $__astroPHP_M, $t4)[1]);
$l0 = $l1;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2865($l0) {
\AstroPHP\Internal\Budget::enter();
try {
do {
$t0 = ($l0 === 0);
if ($t0) { break 1; }
f2866();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2957(1126184, 57, 1126212);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2866() {
\AstroPHP\Internal\Budget::enter();
try {
f2957(1126228, 35, 1126248);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2867($l0) {
\AstroPHP\Internal\Budget::enter();
try {
f2863($l0);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2868($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
f2864(unpack('V', $__astroPHP_M, $t0)[1]);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2869($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f2980($l1, 1126264, 11);
return $t0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2870($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l0; $t2 = unpack('V', $__astroPHP_M, $t0)[1]; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l0 + 4; $t5 = ((unpack('V', $__astroPHP_M, $t3)[1]) + 9) & 0xFFFFFFFF; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2871($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
do {
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t0 = ($l1 === 0);
if ($t0) { break 1; }
$s0 = 2147483648 >> ((__clz32((__divu((($l0 - $l3) & 0xFFFFFFFF), $l1)))) & 31);
return $s0;
} while (false);
f2995(1126276);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2872($l0) {
\AstroPHP\Internal\Budget::enter();
try {
return 0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2873($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l2 = ($l2 << (3 & 31)) & 0xFFFFFFFF;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l0 = unpack('V', $__astroPHP_M, $t1)[1];
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t2 = ($l2 === 0);
if ($t2) { break 2; }
do {
$t3 = (($l1 + 4) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ((unpack('V', $__astroPHP_M, $t3)[1]) !== $l0);
if ($t4) { break 1; }
$t5 = $l1; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = f3023(unpack('V', $__astroPHP_M, $t5)[1], $l3, $l0);
$t7 = ($t6 === 0);
if ($t7) { break 3; }
} while (false);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return (int)(($l2 !== 0));
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2874($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
f2875($l0, $l1, ($l1 + $l2) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2875($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l4 = 0;
$l3 = ($l2 - $l1) & 0xFFFFFFFF;
f2880($l0, $l3);
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
do {
$t1 = ($l2 === $l1);
if ($t1) { break 1; }
do {
$t2 = ($l3 === 0);
if ($t2) { break 1; }
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
__copy($__astroPHP_M, ((unpack('V', $__astroPHP_M, $t3)[1]) + $l4) & 0xFFFFFFFF, $l1, $l3);
} while (false);
$t4 = $l0 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l4 = unpack('V', $__astroPHP_M, $t4)[1];
} while (false);
$t5 = $l0 + 8; $t6 = ($l4 + $l3) & 0xFFFFFFFF; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2876($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
$t0 = (($l0 & 255) !== 117);
if ($t0) { break 1; }
$t1 = $l3 + 10; $t2 = 808482140; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = ($l1 & 15) + 1126804; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = $l3 + 15; $t5 = ord($__astroPHP_M[$t3]); if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255);
$t6 = (((($l1 & 240) >> (4 & 31)) + 1126804) & 0xFFFFFFFF); if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$t7 = $l3 + 14; $t8 = ord($__astroPHP_M[$t6]); if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255);
f2875($l2, ($l3 + 10) & 0xFFFFFFFF, ($l3 + 16) & 0xFFFFFFFF);
break 2;
} while (false);
$t9 = $l3 + 9; $t10 = $l0; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255);
$t11 = $l3 + 8; $t12 = 92; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255);
f2875($l2, ($l3 + 8) & 0xFFFFFFFF, ($l3 + 10) & 0xFFFFFFFF);
} while (false);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2877($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l2; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
f3028($l4, unpack('P', $__astroPHP_M, $t0)[1], 0, $l1, 0);
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$t2 = $l4 + 8; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$l1 = __add64((__mul64($l1, (unpack('P', $__astroPHP_M, $t1)[1]))), (unpack('P', $__astroPHP_M, $t2)[1]));
$l5 = ((0 - $l3) & 0xFFFFFFFF);
$t3 = $l0; $t4 = (__shru64($l1, $l5)) & 1; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255);
$t5 = $l4; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$t6 = $l0 + 1; $t7 = (int)(((($l1 << ($l3 & 63)) | (__shru64((unpack('P', $__astroPHP_M, $t5)[1]), $l5))) === 0)); if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255);
$__astroPHP_G0 = ($l4 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2878($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
do {
$t0 = ($l0 > 99999999);
if ($t0) { break 1; }
do {
do {
do {
do {
$t1 = ($l0 > 999999);
if ($t1) { break 1; }
$t2 = ($l0 > 9999);
if ($t2) { break 2; }
$t3 = ($l0 > 99);
if ($t3) { break 3; }
$l2 = (($l0 > 9)) ? 2 : 1;
$t4 = ($l2 === 0);
if ($t4) { break 4; }
__copy($__astroPHP_M, $l1, ((($l0 << (1 & 31)) & 0xFFFFFFFF) + 1127020) & 0xFFFFFFFF, $l2);
$s0 = $l2;
return $s0;
} while (false);
$l3 = __mul64($l0, 281474978);
do {
$l0 = (($l0 > 9999999)) ? 2 : 1;
$t5 = ($l0 === 0);
if ($t5) { break 1; }
__copy($__astroPHP_M, $l1, (((((__shru64($l3, 47)) & 0xFFFFFFFF)) & 510) + 1127020) & 0xFFFFFFFF, $l0);
} while (false);
$l1 = ($l1 + $l0) & 0xFFFFFFFF;
$l3 = __mul64(((__shru64($l3, 16)) & 4294967295), 100);
$t6 = ((((__shru64($l3, 31)) & 0xFFFFFFFF)) & 254) + 1126820; if ($t6 < 0 || $t6 + 2 > $__astroPHP_N) __oob($t6);
$t7 = $l1; $t8 = (ord($__astroPHP_M[$t6]) | (ord($__astroPHP_M[$t6 + 1]) << 8)); if ($t7 < 0 || $t7 + 2 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255);
$l3 = __mul64(($l3 & 4294967292), 100);
$t9 = ((((__shru64($l3, 31)) & 0xFFFFFFFF)) & 254) + 1126820; if ($t9 < 0 || $t9 + 2 > $__astroPHP_N) __oob($t9);
$t10 = $l1 + 2; $t11 = (ord($__astroPHP_M[$t9]) | (ord($__astroPHP_M[$t9 + 1]) << 8)); if ($t10 < 0 || $t10 + 2 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255);
$t12 = ((((__shru64((__mul64(($l3 & 4294967280), 100)), 31)) & 0xFFFFFFFF)) & 254) + 1126820; if ($t12 < 0 || $t12 + 2 > $__astroPHP_N) __oob($t12);
$t13 = $l1 + 4; $t14 = (ord($__astroPHP_M[$t12]) | (ord($__astroPHP_M[$t12 + 1]) << 8)); if ($t13 < 0 || $t13 + 2 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255);
$s0 = ($l0 + 6) & 0xFFFFFFFF;
return $s0;
} while (false);
$l3 = __mul64($l0, 429497);
do {
$l0 = (($l0 > 99999)) ? 2 : 1;
$t15 = ($l0 === 0);
if ($t15) { break 1; }
__copy($__astroPHP_M, $l1, (((((__shru64($l3, 31)) & 0xFFFFFFFF)) & 254) + 1127020) & 0xFFFFFFFF, $l0);
} while (false);
$l1 = ($l1 + $l0) & 0xFFFFFFFF;
$l3 = __mul64(($l3 & 4294967295), 100);
$t16 = ((((__shru64($l3, 31)) & 0xFFFFFFFF)) & 254) + 1126820; if ($t16 < 0 || $t16 + 2 > $__astroPHP_N) __oob($t16);
$t17 = $l1; $t18 = (ord($__astroPHP_M[$t16]) | (ord($__astroPHP_M[$t16 + 1]) << 8)); if ($t17 < 0 || $t17 + 2 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255);
$t19 = ((((__shru64((__mul64(($l3 & 4294967292), 100)), 31)) & 0xFFFFFFFF)) & 254) + 1126820; if ($t19 < 0 || $t19 + 2 > $__astroPHP_N) __oob($t19);
$t20 = $l1 + 2; $t21 = (ord($__astroPHP_M[$t19]) | (ord($__astroPHP_M[$t19 + 1]) << 8)); if ($t20 < 0 || $t20 + 2 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255);
$s0 = $l0 | 4;
return $s0;
} while (false);
$l3 = __mul64($l0, 42949673);
do {
$l0 = (($l0 > 999)) ? 2 : 1;
$t22 = ($l0 === 0);
if ($t22) { break 1; }
__copy($__astroPHP_M, $l1, (((((__shru64($l3, 31)) & 0xFFFFFFFF)) & 510) + 1127020) & 0xFFFFFFFF, $l0);
} while (false);
$t23 = ((((__shru64((__mul64(($l3 & 4294967295), 100)), 31)) & 0xFFFFFFFF)) & 254) + 1126820; if ($t23 < 0 || $t23 + 2 > $__astroPHP_N) __oob($t23);
$t24 = (($l1 + $l0) & 0xFFFFFFFF); $t25 = (ord($__astroPHP_M[$t23]) | (ord($__astroPHP_M[$t23 + 1]) << 8)); if ($t24 < 0 || $t24 + 2 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255);
$l2 = ($l0 + 2) & 0xFFFFFFFF;
} while (false);
$s0 = $l2;
return $s0;
} while (false);
$l3 = __mul64($l0, 1441151882);
$t26 = $l1; $t27 = ((((__shru64($l3, 57)) & 0xFFFFFFFF)) + 48) & 0xFFFFFFFF; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255);
$l3 = __mul64(((__shru64($l3, 25)) & 4294967295), 100);
$t28 = ((((__shru64($l3, 31)) & 0xFFFFFFFF)) & 254) + 1126820; if ($t28 < 0 || $t28 + 2 > $__astroPHP_N) __oob($t28);
$t29 = $l1 + 1; $t30 = (ord($__astroPHP_M[$t28]) | (ord($__astroPHP_M[$t28 + 1]) << 8)); if ($t29 < 0 || $t29 + 2 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255);
$l3 = __mul64(($l3 & 4294967292), 100);
$t31 = ((((__shru64($l3, 31)) & 0xFFFFFFFF)) & 254) + 1126820; if ($t31 < 0 || $t31 + 2 > $__astroPHP_N) __oob($t31);
$t32 = $l1 + 3; $t33 = (ord($__astroPHP_M[$t31]) | (ord($__astroPHP_M[$t31 + 1]) << 8)); if ($t32 < 0 || $t32 + 2 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255);
$l3 = __mul64(($l3 & 4294967280), 100);
$t34 = ((((__shru64($l3, 31)) & 0xFFFFFFFF)) & 254) + 1126820; if ($t34 < 0 || $t34 + 2 > $__astroPHP_N) __oob($t34);
$t35 = $l1 + 5; $t36 = (ord($__astroPHP_M[$t34]) | (ord($__astroPHP_M[$t34 + 1]) << 8)); if ($t35 < 0 || $t35 + 2 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255);
$t37 = ((((__shru64((__mul64(($l3 & 4294967232), 100)), 31)) & 0xFFFFFFFF)) & 254) + 1126820; if ($t37 < 0 || $t37 + 2 > $__astroPHP_N) __oob($t37);
$t38 = $l1 + 7; $t39 = (ord($__astroPHP_M[$t37]) | (ord($__astroPHP_M[$t37 + 1]) << 8)); if ($t38 < 0 || $t38 + 2 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255);
return 9;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

