<?php
namespace AstroPHP\Internal\Generated;
function f435($l0, $l1, $l2, $l3, $l4, $l5) {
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
$l6 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l6;
$t0 = f1459($l1, $l2);
$l11 = $t0;
f1458(($l6 + 24) & 0xFFFFFFFF, $l1, $l2, 0);
$t1 = $l6 + 28; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l7 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l6 + 24; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l8 = unpack('V', $__astroPHP_M, $t2)[1];
f1458(($l6 + 16) & 0xFFFFFFFF, $l1, $l2, 1);
$t3 = $l6 + 20; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l6 + 16; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l9 = unpack('V', $__astroPHP_M, $t4)[1];
$l10 = (int)(($l8 > $l9));
$l8 = ($l10) ? $l8 : $l9;
f1457(($l6 + 8) & 0xFFFFFFFF, $l1, $l2, ($l10) ? $l7 : (unpack('V', $__astroPHP_M, $t3)[1]), $l8);
$t5 = $l6 + 12; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l2 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l6 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l1 = unpack('V', $__astroPHP_M, $t6)[1];
do {
do {
$t7 = $l5; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = unpack('V', $__astroPHP_M, $t7)[1];
if ($t8) { break 1; }
$l5 = 18;
break 2;
} while (false);
$t9 = $l5 + 8; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = $l0 + 32; $t11 = unpack('V', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l5; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$t13 = $l0 + 24; $t14 = unpack('P', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$l5 = 19;
} while (false);
$t15 = $l0 + 44; $t16 = $l4; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0 + 40; $t18 = $l3; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0 + 16; $t20 = $l8; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0 + 8; $t22 = $l11; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
__st64($__astroPHP_M, $t21, $t22);
$t23 = $l0; $t24 = $l1; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l0 + 48; $t26 = $l5; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l0 + 4; $t28 = $l2; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$__astroPHP_G0 = ($l6 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f436($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l0; $t1 = 1; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
__st64($__astroPHP_M, $t0, $t1);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f437($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$t0 = f438(24);
$l2 = $t0;
$t1 = $l1 + 16; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$t2 = $l2 + 16; $t3 = unpack('P', $__astroPHP_M, $t1)[1]; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l1 + 8; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$t5 = $l2 + 8; $t6 = unpack('P', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
__st64($__astroPHP_M, $t5, $t6);
$t7 = $l1; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$t8 = $l2; $t9 = unpack('P', $__astroPHP_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
__st64($__astroPHP_M, $t8, $t9);
f439(($l0 + 12) & 0xFFFFFFFF);
$t10 = $l0 + 20; $t11 = 1; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0 + 16; $t13 = $l2; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0 + 12; $t15 = 1; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f438($l0) {
\AstroPHP\Internal\Budget::enter();
try {
$l1 = 0;
do {
$t0 = f1307($l0);
$l1 = $t0;
$t1 = $l1;
if ($t1) { break 1; }
f2941(4, $l0);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f439($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ((unpack('V', $__astroPHP_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
f2809($l0);
f2810($l0);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f440($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l2 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l2 + 24; $t1 = 8589934592; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
__st64($__astroPHP_M, $t0, $t1);
__copy($__astroPHP_M, ($l2 + 32) & 0xFFFFFFFF, $l1, 48);
f441(($l2 + 12) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF);
f439(($l0 + 12) & 0xFFFFFFFF);
$t2 = $l2 + 20; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l0 + 20; $t4 = unpack('V', $__astroPHP_M, $t2)[1]; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l2 + 12; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$t6 = $l0 + 12; $t7 = unpack('P', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
__st64($__astroPHP_M, $t6, $t7);
$__astroPHP_G0 = ($l2 + 80) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f441($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
f122(($l2 + 8) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t0)[1]) - (unpack('V', $__astroPHP_M, $t1)[1])) & 0xFFFFFFFF, 4, 24);
$t2 = $l2 + 28; $t3 = 0; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l2 + 8; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$t5 = $l2 + 20; $t6 = unpack('P', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
__st64($__astroPHP_M, $t5, $t6);
f499(($l2 + 20) & 0xFFFFFFFF, $l1);
$t7 = $l2 + 28; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = $l0 + 8; $t9 = unpack('V', $__astroPHP_M, $t7)[1]; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l2 + 20; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$t11 = $l0; $t12 = unpack('P', $__astroPHP_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
__st64($__astroPHP_M, $t11, $t12);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f442($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l2 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l2 + 24; $t1 = 8589934592; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
__st64($__astroPHP_M, $t0, $t1);
$t2 = $l1; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$t3 = $l2 + 32; $t4 = unpack('P', $__astroPHP_M, $t2)[1]; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
__st64($__astroPHP_M, $t3, $t4);
$t5 = $l1 + 8; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$t6 = $l2 + 40; $t7 = unpack('P', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
__st64($__astroPHP_M, $t6, $t7);
f443(($l2 + 12) & 0xFFFFFFFF, ($l2 + 24) & 0xFFFFFFFF);
f439(($l0 + 12) & 0xFFFFFFFF);
$t8 = $l2 + 20; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l0 + 20; $t10 = unpack('V', $__astroPHP_M, $t8)[1]; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l2 + 12; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$t12 = $l0 + 12; $t13 = unpack('P', $__astroPHP_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
$__astroPHP_G0 = ($l2 + 48) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f443($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
f122(($l2 + 8) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t0)[1]) - (unpack('V', $__astroPHP_M, $t1)[1])) & 0xFFFFFFFF, 4, 24);
$t2 = $l2 + 28; $t3 = 0; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l2 + 8; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$t5 = $l2 + 20; $t6 = unpack('P', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
__st64($__astroPHP_M, $t5, $t6);
f501(($l2 + 20) & 0xFFFFFFFF, $l1);
$t7 = $l2 + 28; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = $l0 + 8; $t9 = unpack('V', $__astroPHP_M, $t7)[1]; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l2 + 20; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$t11 = $l0; $t12 = unpack('P', $__astroPHP_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
__st64($__astroPHP_M, $t11, $t12);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f444($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$t1 = $l2 + 24; $t2 = unpack('P', $__astroPHP_M, $t0)[1]; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
__st64($__astroPHP_M, $t1, $t2);
$t3 = $l1; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$t4 = $l2 + 16; $t5 = unpack('P', $__astroPHP_M, $t3)[1]; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
__st64($__astroPHP_M, $t4, $t5);
f445(($l2 + 4) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF);
f439(($l0 + 12) & 0xFFFFFFFF);
$t6 = $l2 + 12; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = $l0 + 20; $t8 = unpack('V', $__astroPHP_M, $t6)[1]; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l2 + 4; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l0 + 12; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f445($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f504(($l2 + 24) & 0xFFFFFFFF, $l1);
do {
do {
$t0 = $l2 + 24; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ((unpack('V', $__astroPHP_M, $t0)[1]) === 4294967294);
if ($t1) { break 1; }
f505(($l2 + 48) & 0xFFFFFFFF, $l1);
$t2 = $l2 + 48; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = ((unpack('V', $__astroPHP_M, $t2)[1]) + 1) & 0xFFFFFFFF;
$l3 = ($l3) ? $l3 : 4294967295;
f122($l2, (($l3 > 4)) ? $l3 : 4, 4, 24);
$t3 = $l2; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l2 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l3 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l2 + 24; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$t6 = $l3; $t7 = unpack('P', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
__st64($__astroPHP_M, $t6, $t7);
$t8 = $l2 + 40; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$t9 = $l3 + 16; $t10 = unpack('P', $__astroPHP_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
__st64($__astroPHP_M, $t9, $t10);
$t11 = $l2 + 32; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$t12 = $l3 + 8; $t13 = unpack('P', $__astroPHP_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
$t14 = $l2 + 20; $t15 = 1; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l2 + 16; $t17 = $l3; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l2 + 12; $t19 = $l4; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l1 + 8; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$t21 = $l2 + 56; $t22 = unpack('P', $__astroPHP_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
__st64($__astroPHP_M, $t21, $t22);
$t23 = $l1; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$t24 = $l2 + 48; $t25 = unpack('P', $__astroPHP_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
f503(($l2 + 12) & 0xFFFFFFFF, ($l2 + 48) & 0xFFFFFFFF);
$t26 = $l2 + 20; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = $l0 + 8; $t28 = unpack('V', $__astroPHP_M, $t26)[1]; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l2 + 12; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
$t30 = $l0; $t31 = unpack('P', $__astroPHP_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
__st64($__astroPHP_M, $t30, $t31);
break 2;
} while (false);
$t32 = $l0 + 8; $t33 = 0; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l0; $t35 = 17179869184; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
__st64($__astroPHP_M, $t34, $t35);
} while (false);
$__astroPHP_G0 = ($l2 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f446($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
$t0 = $l0 + 48; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ((unpack('V', $__astroPHP_M, $t0)[1]) !== 4294967294);
if ($t1) { break 1; }
$t2 = $l0 + 56; $t3 = 2; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0 + 52; $t5 = 1064322; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0 + 48; $t7 = 4294967295; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
do {
$t8 = $l0 + 60; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = ((unpack('V', $__astroPHP_M, $t8)[1]) !== 4294967294);
if ($t9) { break 1; }
$t10 = $l0 + 68; $t11 = $l2; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0 + 64; $t13 = $l1; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0 + 60; $t15 = 4294967295; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f447($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$t0 = f438(88);
$l2 = $t0;
$t1 = $l2 + 84; $t2 = 2; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255);
$t3 = $l2 + 72; $t4 = 4294967294; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l2 + 60; $t6 = 4294967294; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l2 + 48; $t8 = 4294967294; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l2 + 36; $t10 = 4294967294; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l2 + 24; $t12 = 4294967294; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l2 + 12; $t14 = 4294967295; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l2 + 8; $t16 = $l1; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l2 + 4; $t18 = $l0; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l2; $t20 = 4294967295; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f448($l0, $l1) {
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
$l3 = ($l0 + 12) & 0xFFFFFFFF;
do {
do {
do {
$t0 = $l0 + 12; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l4 !== 4294967295);
if ($t1) { break 1; }
$l5 = 0;
$t2 = $l2 + 12; $t3 = 0; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l2 + 4; $t5 = 17179869184; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
__st64($__astroPHP_M, $t4, $t5);
break 2;
} while (false);
$t6 = $l0 + 16; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$l6 = unpack('P', $__astroPHP_M, $t6)[1];
$t7 = $l2 + 8; $t8 = $l6; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
__st64($__astroPHP_M, $t7, $t8);
$t9 = $l2 + 4; $t10 = $l4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$l5 = ((__shru64($l6, 32)) & 0xFFFFFFFF);
$t11 = ($l4 === $l5);
if ($t11) { break 1; }
$l4 = ($l6 & 0xFFFFFFFF);
break 2;
} while (false);
f449(($l2 + 4) & 0xFFFFFFFF);
$t12 = $l2 + 8; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l4 = unpack('V', $__astroPHP_M, $t12)[1];
} while (false);
$l4 = ($l4 + (__mul32($l5, 24))) & 0xFFFFFFFF;
$t13 = $l1; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$t14 = $l4; $t15 = unpack('P', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$t16 = $l3 + 8; $t17 = ($l5 + 1) & 0xFFFFFFFF; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l1 + 16; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$t19 = $l4 + 16; $t20 = unpack('P', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
$t21 = $l1 + 8; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$t22 = $l4 + 8; $t23 = unpack('P', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
$t24 = $l2 + 4; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$t25 = $l3; $t26 = unpack('P', $__astroPHP_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f449($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
f2836(($l1 + 8) & 0xFFFFFFFF, $l0, unpack('V', $__astroPHP_M, $t0)[1], 1, 4, 24);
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

function f450($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l5 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
$t0 = $l5 + 12; $t1 = $l3; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l1 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l6 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l5 + 16; $t4 = ($l5 + 12) & 0xFFFFFFFF; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
do {
do {
$l3 = ($l6 + $l2) & 0xFFFFFFFF;
$t5 = ($l3 < $l6);
if ($t5) { break 1; }
do {
do {
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l2 = unpack('V', $__astroPHP_M, $t6)[1];
$l2 = (($l2 < 8)) ? $l2 : (__mul32(((($l2 + 1) & 0xFFFFFFFF) >> (3 & 31)), 7));
$t7 = ($l3 <= ($l2 >> (1 & 31)));
if ($t7) { break 1; }
$l7 = ($l1 + 16) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
f451(($l5 + 48) & 0xFFFFFFFF, $l7, 16, (($l3 > $l2)) ? $l3 : $l2, $l4);
$t8 = $l5 + 56; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l8 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l5 + 52; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l9 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l5 + 48; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l10 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = ($l10 === 0);
if ($t11) { break 4; }
$t12 = $l5 + 60; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = $l5 + 44; $t14 = unpack('V', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l5 + 40; $t16 = $l8; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l5 + 36; $t18 = $l9; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l5 + 32; $t20 = $l10; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l5 + 24; $t22 = 34359738384; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
__st64($__astroPHP_M, $t21, $t22);
$t23 = $l5 + 20; $t24 = $l7; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l1; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l4 = unpack('V', $__astroPHP_M, $t25)[1];
$t26 = $l4; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
$l14 = ((unpack('P', $__astroPHP_M, $t26)[1]) ^ -1) & -9187201950435737472;
$l11 = ($l5 + 32) & 0xFFFFFFFF;
$l3 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t27 = ($l6 === 0);
if ($t27) { break 2; }
$l2 = (($l3 ^ 4294967295) << (4 & 31)) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t28 = ($l14 !== 0);
if ($t28) { break 2; }
$l2 = ($l2 + 4294967168) & 0xFFFFFFFF;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$t29 = $l4; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
$l14 = ((unpack('P', $__astroPHP_M, $t29)[1]) ^ -1) & -9187201950435737472;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = (((__ctz64($l14)) & 0xFFFFFFFF)) >> (3 & 31);
$t30 = f452(($l5 + 16) & 0xFFFFFFFF, $l1, ($l12 + $l3) & 0xFFFFFFFF);
$l15 = $t30;
$t31 = f453($l11, $l15);
$l7 = $t31;
$l13 = ((__shru64($l15, 25)) & 0xFFFFFFFF);
$t32 = (($l10 + $l7) & 0xFFFFFFFF); $t33 = $l13; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255);
$t34 = (((($l10 + ($l9 & (($l7 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t35 = $l13; if ($t34 < 0 || $t34 + 1 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255);
$l7 = ($l10 + ((($l7 ^ 4294967295) << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t36 = $l1; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l2 = ((((unpack('V', $__astroPHP_M, $t36)[1]) - (($l12 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF;
$t37 = $l2; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
$t38 = $l7; $t39 = unpack('P', $__astroPHP_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
__st64($__astroPHP_M, $t38, $t39);
$t40 = (($l2 + 8) & 0xFFFFFFFF); if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
$t41 = $l7 + 8; $t42 = unpack('P', $__astroPHP_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
__st64($__astroPHP_M, $t41, $t42);
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l14 = (__add64($l14, -1)) & $l14;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t43 = $l1 + 12; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l3 = unpack('V', $__astroPHP_M, $t43)[1];
$t44 = $l5 + 44; $t45 = $l3; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l5 + 40; $t47 = ($l8 - $l3) & 0xFFFFFFFF; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
f454($l1, $l11);
f455(($l5 + 20) & 0xFFFFFFFF);
break 2;
} while (false);
f456($l1, ($l5 + 16) & 0xFFFFFFFF, 1063964, 16);
} while (false);
$l9 = 4294967295;
break 2;
} while (false);
f2933($l5, $l4);
$t48 = $l5 + 4; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l8 = unpack('V', $__astroPHP_M, $t48)[1];
$t49 = $l5; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l9 = unpack('V', $__astroPHP_M, $t49)[1];
} while (false);
$t50 = $l0 + 4; $t51 = $l8; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l0; $t53 = $l9; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$__astroPHP_G0 = ($l5 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f451($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l5 = 0;
$l6 = 0;
$l5 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
do {
do {
do {
do {
$t0 = ($l3 < 15);
if ($t0) { break 1; }
$t1 = ($l3 > 536870911);
if ($t1) { break 3; }
$l3 = (1 << (((32 - (__clz32((((__divu((($l3 << (3 & 31)) & 0xFFFFFFFF), 7)) + 4294967295) & 0xFFFFFFFF)))) & 0xFFFFFFFF) & 31)) & 0xFFFFFFFF;
break 2;
} while (false);
$l3 = (($l3 < 4)) ? 4 : ((($l3 & 8) + 8) & 0xFFFFFFFF);
} while (false);
f2647(($l5 + 16) & 0xFFFFFFFF, $l1, $l2, 8, $l3, $l4);
$t2 = $l5 + 24; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l5 + 20; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l3 = unpack('V', $__astroPHP_M, $t3)[1];
do {
$t4 = $l5 + 16; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l2 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l2;
if ($t5) { break 1; }
$t6 = $l0 + 8; $t7 = $l4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0 + 4; $t9 = $l3; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0; $t11 = 0; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
break 3;
} while (false);
$t12 = $l5 + 28; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l1 = unpack('V', $__astroPHP_M, $t12)[1];
do {
$l6 = ($l3 + 9) & 0xFFFFFFFF;
$t13 = ($l6 === 0);
if ($t13) { break 1; }
__fill($__astroPHP_M, $l2, 255, $l6);
} while (false);
$t14 = $l0 + 12; $t15 = $l1; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l0 + 8; $t17 = $l4; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l0 + 4; $t19 = $l3; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l0; $t21 = $l2; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
break 2;
} while (false);
f2933(($l5 + 8) & 0xFFFFFFFF, $l4);
$t22 = $l5 + 8; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$t23 = $l0 + 4; $t24 = unpack('P', $__astroPHP_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
$t25 = $l0; $t26 = 0; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l5 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f452($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = (unpack('V', $__astroPHP_M, $t0)[1]); if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = f507(unpack('V', $__astroPHP_M, $t1)[1], ((((unpack('V', $__astroPHP_M, $t2)[1]) - (($l2 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967280) & 0xFFFFFFFF);
return $t3;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f453($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l2 + 20; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
$l4 = $l3 & (($l1 & 0xFFFFFFFF));
$t3 = $l2 + 16; $t4 = $l4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l5 = unpack('V', $__astroPHP_M, $t5)[1];
$l6 = 8;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t6 = (($l5 + $l4) & 0xFFFFFFFF); if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$t7 = $l2 + 24; $t8 = unpack('P', $__astroPHP_M, $t6)[1]; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
__st64($__astroPHP_M, $t7, $t8);
f1405(($l2 + 8) & 0xFFFFFFFF, $l0, ($l2 + 24) & 0xFFFFFFFF, ($l2 + 16) & 0xFFFFFFFF);
do {
$t9 = $l2 + 8; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = ((unpack('V', $__astroPHP_M, $t9)[1]) !== 1);
if ($t10) { break 1; }
$t11 = $l2 + 12; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = f732($l0, unpack('V', $__astroPHP_M, $t11)[1]);
$l0 = $t12;
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
$s0 = $l0;
return $s0;
} while (false);
$t13 = $l2 + 20; $t14 = $l6; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$l4 = (($l4 + $l6) & 0xFFFFFFFF) & $l3;
$t15 = $l2 + 16; $t16 = $l4; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$l6 = ($l6 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f454($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
f2834($l0, $l1, 4);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f455($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
do {
$t0 = $l0 + 16; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l0 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
f488(($l1 + 4) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t2)[1], unpack('V', $__astroPHP_M, $t3)[1], ($l2 + 1) & 0xFFFFFFFF);
$t4 = $l0 + 12; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l1 + 12; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = $l1 + 8; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
f174(((unpack('V', $__astroPHP_M, $t4)[1]) - (unpack('V', $__astroPHP_M, $t5)[1])) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t6)[1], unpack('V', $__astroPHP_M, $t7)[1]);
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f456($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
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
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = ((unpack('V', $__astroPHP_M, $t0)[1]) + 1) & 0xFFFFFFFF;
$l5 = (($l4 >> (3 & 31)) + ((int)((($l4 & 7) !== 0)))) & 0xFFFFFFFF;
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l6 = unpack('V', $__astroPHP_M, $t1)[1];
$l7 = $l6;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$t2 = $l5;
if ($t2) { break 1; }
do {
do {
$t3 = ($l4 < 8);
if ($t3) { break 1; }
$t4 = $l6; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$t5 = (($l6 + $l4) & 0xFFFFFFFF); $t6 = unpack('P', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
__st64($__astroPHP_M, $t5, $t6);
break 2;
} while (false);
$t7 = ($l4 === 0);
if ($t7) { break 1; }
__copy($__astroPHP_M, ($l6 + 8) & 0xFFFFFFFF, $l6, $l4);
} while (false);
$t8 = $l2 + 20; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l8 = unpack('V', $__astroPHP_M, $t8)[1];
$l5 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
$l7 = $l5;
$t9 = ($l7 === $l4);
if ($t9) { break 1; }
$l5 = ($l7 + 1) & 0xFFFFFFFF;
$t10 = $l0; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l6 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = (($l6 + $l7) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$t12 = ((ord($__astroPHP_M[$t11])) !== 128);
if ($t12) { continue 3; }
$l9 = ($l6 + (__mul32($l3, ($l7 ^ 4294967295)))) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
global $__astroPHP_T;
$t13 = ($__astroPHP_T[$l8])($l1, $l0, $l7);
$l14 = $t13;
$t14 = f453($l0, $l14);
$l2 = $t14;
$t15 = $l0 + 4; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l6 = unpack('V', $__astroPHP_M, $t15)[1];
$l10 = ($l14 & 0xFFFFFFFF);
$l11 = $l6 & $l10;
$t16 = ((((($l7 - $l11) & 0xFFFFFFFF) ^ (($l2 - $l11) & 0xFFFFFFFF)) & $l6) < 8);
if ($t16) { break 3; }
$t17 = $l0; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l11 = unpack('V', $__astroPHP_M, $t17)[1];
$l12 = ($l11 + $l2) & 0xFFFFFFFF;
$t18 = $l12; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$l13 = ord($__astroPHP_M[$t18]);
$l10 = $l10 >> (25 & 31);
$t19 = $l12; $t20 = $l10; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255);
$t21 = $l0; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = (((((unpack('V', $__astroPHP_M, $t21)[1]) + ((($l2 + 4294967288) & 0xFFFFFFFF) & $l6)) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t23 = $l10; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255);
$l6 = ($l11 + (__mul32($l3, ($l2 ^ 4294967295)))) & 0xFFFFFFFF;
do {
$t24 = ($l13 !== 255);
if ($t24) { break 1; }
$t25 = $l0 + 4; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l2 = unpack('V', $__astroPHP_M, $t25)[1];
$t26 = $l0; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = (((unpack('V', $__astroPHP_M, $t26)[1]) + $l7) & 0xFFFFFFFF); $t28 = 255; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255);
$t29 = $l0; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = (((((unpack('V', $__astroPHP_M, $t29)[1]) + ($l2 & (($l7 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t31 = 255; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255);
$t32 = ($l3 === 0);
if ($t32) { continue 5; }
__copy($__astroPHP_M, $l6, $l9, $l3);
continue 5;
} while (false);
f1404($l9, $l6, $l3);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t33 = $l0 + 4; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l7 = unpack('V', $__astroPHP_M, $t33)[1];
$t34 = $l0 + 12; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = $l0 + 8; $t36 = (((($l7 < 8)) ? $l7 : (__mul32(((($l7 + 1) & 0xFFFFFFFF) >> (3 & 31)), 7))) - (unpack('V', $__astroPHP_M, $t34)[1])) & 0xFFFFFFFF; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
return;
} while (false);
$t37 = $l0; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l2 = $l10 >> (25 & 31);
$t38 = (((unpack('V', $__astroPHP_M, $t37)[1]) + $l7) & 0xFFFFFFFF); $t39 = $l2; if ($t38 < 0 || $t38 + 1 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255);
$t40 = $l0; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = (((((unpack('V', $__astroPHP_M, $t40)[1]) + ($l6 & (($l7 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t42 = $l2; if ($t41 < 0 || $t41 + 1 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t43 = $l7; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
$l14 = unpack('P', $__astroPHP_M, $t43)[1];
$t44 = $l7; $t45 = __add64(((__shru64(($l14 ^ -1), 7)) & 72340172838076673), ($l14 | 9187201950435737471)); if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
__st64($__astroPHP_M, $t44, $t45);
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f457($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ($l1 <= (unpack('V', $__astroPHP_M, $t0)[1]));
if ($t1) { break 1; }
f450(($l3 + 8) & 0xFFFFFFFF, $l0, $l1, $l2, 1);
} while (false);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f458($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l5 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
$t0 = $l5 + 12; $t1 = $l3; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l1 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l6 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l5 + 16; $t4 = ($l5 + 12) & 0xFFFFFFFF; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
do {
do {
$l3 = ($l6 + $l2) & 0xFFFFFFFF;
$t5 = ($l3 < $l6);
if ($t5) { break 1; }
do {
do {
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l2 = unpack('V', $__astroPHP_M, $t6)[1];
$l2 = (($l2 < 8)) ? $l2 : (__mul32(((($l2 + 1) & 0xFFFFFFFF) >> (3 & 31)), 7));
$t7 = ($l3 <= ($l2 >> (1 & 31)));
if ($t7) { break 1; }
$l7 = ($l1 + 16) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
f451(($l5 + 48) & 0xFFFFFFFF, $l7, 12, (($l3 > $l2)) ? $l3 : $l2, $l4);
$t8 = $l5 + 56; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l8 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l5 + 52; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l9 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l5 + 48; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l10 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = ($l10 === 0);
if ($t11) { break 4; }
$t12 = $l5 + 60; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = $l5 + 44; $t14 = unpack('V', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l5 + 40; $t16 = $l8; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l5 + 36; $t18 = $l9; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l5 + 32; $t20 = $l10; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l5 + 24; $t22 = 34359738380; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
__st64($__astroPHP_M, $t21, $t22);
$t23 = $l5 + 20; $t24 = $l7; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l1; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l4 = unpack('V', $__astroPHP_M, $t25)[1];
$t26 = $l4; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
$l14 = ((unpack('P', $__astroPHP_M, $t26)[1]) ^ -1) & -9187201950435737472;
$l11 = ((($l5 + 20) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF;
$l3 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t27 = ($l6 === 0);
if ($t27) { break 2; }
$l2 = (4294967284 - (__mul32($l3, 12))) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t28 = ($l14 !== 0);
if ($t28) { break 2; }
$l2 = ($l2 + 4294967200) & 0xFFFFFFFF;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$t29 = $l4; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
$l14 = ((unpack('P', $__astroPHP_M, $t29)[1]) ^ -1) & -9187201950435737472;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = (((__ctz64($l14)) & 0xFFFFFFFF)) >> (3 & 31);
$t30 = f459(($l5 + 16) & 0xFFFFFFFF, $l1, ($l12 + $l3) & 0xFFFFFFFF);
$l15 = $t30;
$t31 = f453($l11, $l15);
$l7 = $t31;
$l13 = (($l15 & 0xFFFFFFFF)) >> (25 & 31);
$t32 = (($l10 + $l7) & 0xFFFFFFFF); $t33 = $l13; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255);
$t34 = (((($l10 + ($l9 & (($l7 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t35 = $l13; if ($t34 < 0 || $t34 + 1 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255);
$l7 = ($l10 + (__mul32(($l7 ^ 4294967295), 12))) & 0xFFFFFFFF;
$t36 = $l1; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l2 = ((((unpack('V', $__astroPHP_M, $t36)[1]) + (__mul32($l12, 4294967284))) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF;
$t37 = $l2 + 8; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = $l7 + 8; $t39 = unpack('V', $__astroPHP_M, $t37)[1]; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l2; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
$t41 = $l7; $t42 = unpack('P', $__astroPHP_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
__st64($__astroPHP_M, $t41, $t42);
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l14 = (__add64($l14, -1)) & $l14;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t43 = $l1 + 12; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l3 = unpack('V', $__astroPHP_M, $t43)[1];
$t44 = $l5 + 44; $t45 = $l3; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l5 + 40; $t47 = ($l8 - $l3) & 0xFFFFFFFF; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
f454($l1, $l11);
f455(($l5 + 20) & 0xFFFFFFFF);
break 2;
} while (false);
f456($l1, ($l5 + 16) & 0xFFFFFFFF, 1064008, 12);
} while (false);
$l9 = 4294967295;
break 2;
} while (false);
f2933($l5, $l4);
$t48 = $l5 + 4; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l8 = unpack('V', $__astroPHP_M, $t48)[1];
$t49 = $l5; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l9 = unpack('V', $__astroPHP_M, $t49)[1];
} while (false);
$t50 = $l0 + 4; $t51 = $l8; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l0; $t53 = $l9; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$__astroPHP_G0 = ($l5 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f459($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = (unpack('V', $__astroPHP_M, $t0)[1]); if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = f2621(unpack('V', $__astroPHP_M, $t1)[1], ((((unpack('V', $__astroPHP_M, $t2)[1]) + (__mul32(((0 - $l2) & 0xFFFFFFFF), 12))) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF);
return $t3;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f460($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ($l1 <= (unpack('V', $__astroPHP_M, $t0)[1]));
if ($t1) { break 1; }
f458(($l3 + 8) & 0xFFFFFFFF, $l0, $l1, $l2, 1);
} while (false);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f461($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l5 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
$t0 = $l5 + 12; $t1 = $l3; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l1 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l6 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l5 + 16; $t4 = ($l5 + 12) & 0xFFFFFFFF; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
do {
do {
$l3 = ($l6 + $l2) & 0xFFFFFFFF;
$t5 = ($l3 < $l6);
if ($t5) { break 1; }
do {
do {
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l2 = unpack('V', $__astroPHP_M, $t6)[1];
$l2 = (($l2 < 8)) ? $l2 : (__mul32(((($l2 + 1) & 0xFFFFFFFF) >> (3 & 31)), 7));
$t7 = ($l3 <= ($l2 >> (1 & 31)));
if ($t7) { break 1; }
$l7 = ($l1 + 16) & 0xFFFFFFFF;
$l2 = ($l2 + 1) & 0xFFFFFFFF;
f451(($l5 + 48) & 0xFFFFFFFF, $l7, 12, (($l3 > $l2)) ? $l3 : $l2, $l4);
$t8 = $l5 + 56; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l8 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l5 + 52; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l9 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l5 + 48; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l10 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = ($l10 === 0);
if ($t11) { break 4; }
$t12 = $l5 + 60; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = $l5 + 44; $t14 = unpack('V', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l5 + 40; $t16 = $l8; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l5 + 36; $t18 = $l9; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l5 + 32; $t20 = $l10; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l5 + 24; $t22 = 34359738380; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
__st64($__astroPHP_M, $t21, $t22);
$t23 = $l5 + 20; $t24 = $l7; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l1; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l4 = unpack('V', $__astroPHP_M, $t25)[1];
$t26 = $l4; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
$l14 = ((unpack('P', $__astroPHP_M, $t26)[1]) ^ -1) & -9187201950435737472;
$l11 = ((($l5 + 20) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF;
$l3 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t27 = ($l6 === 0);
if ($t27) { break 2; }
$l2 = (4294967284 - (__mul32($l3, 12))) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t28 = ($l14 !== 0);
if ($t28) { break 2; }
$l2 = ($l2 + 4294967200) & 0xFFFFFFFF;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$t29 = $l4; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
$l14 = ((unpack('P', $__astroPHP_M, $t29)[1]) ^ -1) & -9187201950435737472;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = (((__ctz64($l14)) & 0xFFFFFFFF)) >> (3 & 31);
$t30 = f459(($l5 + 16) & 0xFFFFFFFF, $l1, ($l12 + $l3) & 0xFFFFFFFF);
$l15 = $t30;
$t31 = f453($l11, $l15);
$l7 = $t31;
$l13 = (($l15 & 0xFFFFFFFF)) >> (25 & 31);
$t32 = (($l10 + $l7) & 0xFFFFFFFF); $t33 = $l13; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255);
$t34 = (((($l10 + ($l9 & (($l7 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t35 = $l13; if ($t34 < 0 || $t34 + 1 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255);
$l7 = ($l10 + (__mul32(($l7 ^ 4294967295), 12))) & 0xFFFFFFFF;
$t36 = $l1; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l2 = ((((unpack('V', $__astroPHP_M, $t36)[1]) + (__mul32($l12, 4294967284))) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF;
$t37 = $l2 + 8; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = $l7 + 8; $t39 = unpack('V', $__astroPHP_M, $t37)[1]; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l2; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
$t41 = $l7; $t42 = unpack('P', $__astroPHP_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
__st64($__astroPHP_M, $t41, $t42);
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l14 = (__add64($l14, -1)) & $l14;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t43 = $l1 + 12; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l3 = unpack('V', $__astroPHP_M, $t43)[1];
$t44 = $l5 + 44; $t45 = $l3; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l5 + 40; $t47 = ($l8 - $l3) & 0xFFFFFFFF; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
f454($l1, $l11);
f455(($l5 + 20) & 0xFFFFFFFF);
break 2;
} while (false);
f456($l1, ($l5 + 16) & 0xFFFFFFFF, 1064052, 12);
} while (false);
$l9 = 4294967295;
break 2;
} while (false);
f2933($l5, $l4);
$t48 = $l5 + 4; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l8 = unpack('V', $__astroPHP_M, $t48)[1];
$t49 = $l5; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l9 = unpack('V', $__astroPHP_M, $t49)[1];
} while (false);
$t50 = $l0 + 4; $t51 = $l8; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l0; $t53 = $l9; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$__astroPHP_G0 = ($l5 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f462($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ($l1 <= (unpack('V', $__astroPHP_M, $t0)[1]));
if ($t1) { break 1; }
f461(($l3 + 8) & 0xFFFFFFFF, $l0, $l1, $l2, 1);
} while (false);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

