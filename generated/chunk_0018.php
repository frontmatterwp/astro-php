<?php
namespace AstroPHP\Internal\Generated;
function f564($l0) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f514($l0);
return 100;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f565($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$t0 = f514($l0);
$l1 = 97;
do {
$t1 = $l0 + 56; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l0 + 52; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = ($l2 === (unpack('V', $__astroPHP_M, $t2)[1]));
if ($t3) { break 1; }
$t4 = $l2; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = ((ord($__astroPHP_M[$t4])) !== 61);
if ($t5) { break 1; }
$t6 = $l0 + 56; $t7 = ($l2 + 1) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$l1 = 98;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f566($l0) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f514($l0);
$t1 = f567($l0);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f567($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
f1279($l0);
do {
do {
do {
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l1 === (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 1; }
$t3 = $l1; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = ((ord($__astroPHP_M[$t3])) === 46);
if ($t4) { break 3; }
$t5 = $l1; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$t6 = ((ord($__astroPHP_M[$t5])) === 110);
if ($t6) { break 2; }
} while (false);
$t7 = f1274($l0);
$l1 = $t7;
$t8 = f1273($l0, ((($l1 & 255) === 255)) ? 4294967189 : $l1);
$s0 = $t8;
return $s0;
} while (false);
$t9 = $l0 + 56; $t10 = ($l1 + 1) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = f1273($l0, 156);
$s0 = $t11;
return $s0;
} while (false);
$t12 = $l0 + 56; $t13 = ($l1 + 1) & 0xFFFFFFFF; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = f1277($l0);
return $t14;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f568($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$t0 = f514($l0);
$l1 = 103;
do {
$t1 = $l0 + 56; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l0 + 52; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l2 === $l3);
if ($t3) { break 1; }
do {
do {
$t4 = $l2; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = ((ord($__astroPHP_M[$t4])) === 61);
if ($t5) { break 1; }
$t6 = $l2; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$t7 = ((ord($__astroPHP_M[$t6])) !== 62);
if ($t7) { break 3; }
$l1 = 148;
$l3 = 1;
break 2;
} while (false);
$l4 = ($l2 + 1) & 0xFFFFFFFF;
$t8 = $l0 + 56; $t9 = $l4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$l1 = 104;
$t10 = ($l4 === $l3);
if ($t10) { break 2; }
$t11 = $l4; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$t12 = ((ord($__astroPHP_M[$t11])) !== 61);
if ($t12) { break 2; }
$l1 = 105;
$l3 = 2;
} while (false);
$t13 = $l0 + 56; $t14 = ($l2 + $l3) & 0xFFFFFFFF; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
} while (false);
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f569($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = f514($l0);
$t1 = $l0 + 64; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = $l0 + 56; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l0 + 48; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = f570($t0, unpack('V', $__astroPHP_M, $t1)[1], ((unpack('V', $__astroPHP_M, $t2)[1]) - (unpack('V', $__astroPHP_M, $t3)[1])) & 0xFFFFFFFF);
f306(($l0 + 152) & 0xFFFFFFFF, $t4);
return 1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f570($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l3 + 8; $t1 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 28; $t3 = 20; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l3 + 24; $t5 = ($l3 + 8) & 0xFFFFFFFF; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
f743(($l3 + 12) & 0xFFFFFFFF, 1059226, ($l3 + 24) & 0xFFFFFFFF);
$t6 = f2632(($l3 + 12) & 0xFFFFFFFF);
$t7 = f2628($t6, $l1, $l2);
$l0 = $t7;
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f571($l0) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f525($l0);
return $t0 & 255;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f572($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$t0 = f514($l0);
$l1 = 96;
do {
$t1 = $l0 + 56; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l0 + 52; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = ($l2 === (unpack('V', $__astroPHP_M, $t2)[1]));
if ($t3) { break 1; }
$t4 = $l2; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = ((ord($__astroPHP_M[$t4])) !== 61);
if ($t5) { break 1; }
$t6 = f514($l0);
$l1 = 115;
$t7 = $l0 + 56; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l2 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l0 + 52; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = ($l2 === (unpack('V', $__astroPHP_M, $t8)[1]));
if ($t9) { break 1; }
$t10 = $l2; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$t11 = ((ord($__astroPHP_M[$t10])) !== 61);
if ($t11) { break 1; }
$t12 = f514($l0);
$l1 = 116;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f573($l0) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f514($l0);
return 130;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f574($l0) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f514($l0);
$t1 = f575($l0);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f575($l0) {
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
$l8 = 0;
$l9 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
do {
do {
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l2 === $l3);
if ($t2) { break 1; }
do {
$t3 = $l2; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = (ord($__astroPHP_M[$t3])) + 1080384; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = ord($__astroPHP_M[$t4]);
if ($t5) { break 1; }
$t6 = f1242($l0);
$l4 = $t6;
break 3;
} while (false);
$l5 = ($l2 + 1) & 0xFFFFFFFF;
$t7 = $l1 + 12; $t8 = $l5; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0 + 60; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l6 = unpack('V', $__astroPHP_M, $t9)[1];
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
$t10 = ($l6 >= $l5);
if ($t10) { break 1; }
$l4 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = ($l5 + $l4) & 0xFFFFFFFF;
$t11 = ($l7 === $l3);
if ($t11) { break 2; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$t12 = $l7; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$l7 = ord($__astroPHP_M[$t12]);
$t13 = $l7 + 1080640; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$t14 = ((ord($__astroPHP_M[$t13])) === 0);
if ($t14) { continue 1; }
break;
}
$l4 = ($l4 + 4294967295) & 0xFFFFFFFF;
break 3;
} while (false);
$t15 = $l0 + 56; $t16 = $l3; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
break 6;
} while (false);
$l8 = ($l5 + 32) & 0xFFFFFFFF;
$l4 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t17 = ($l4 === 32);
if ($t17) { break 3; }
$l7 = ($l5 + $l4) & 0xFFFFFFFF;
$l9 = ($l4 + 1) & 0xFFFFFFFF;
$l4 = $l9;
$t18 = $l7; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$l7 = ord($__astroPHP_M[$t18]);
$t19 = $l7 + 1080640; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$t20 = ((ord($__astroPHP_M[$t19])) === 0);
if ($t20) { continue 1; }
break;
}
$l4 = ($l9 + 4294967295) & 0xFFFFFFFF;
} while (false);
$t21 = $l0 + 56; $t22 = ($l5 + $l4) & 0xFFFFFFFF; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = (__s32((__s8_32($l7 & 255))) > __s32(4294967295));
if ($t23) { break 3; }
f520($l1, $l0, $l2);
break 4;
} while (false);
$l5 = $l8;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t24 = ($l7 !== 92);
if ($t24) { break 1; }
$t25 = f518(($l1 + 12) & 0xFFFFFFFF, $l0);
} while (false);
$l4 = 166;
break 2;
} while (false);
$t26 = f516($l0);
$l4 = 1;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l4;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f576($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_G0;
$l1 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
f577(($l1 + 8) & 0xFFFFFFFF, $l0);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return 4;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f577($l0, $l1) {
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
$t0 = $l1 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = ((unpack('V', $__astroPHP_M, $t0)[1]) + 1) & 0xFFFFFFFF;
$t1 = $l2 + 28; $t2 = $l3; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l1 + 60; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
$l5 = $l3;
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
$t4 = ($l4 >= $l5);
if ($t4) { break 1; }
$t5 = $l1 + 52; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l6 = unpack('V', $__astroPHP_M, $t5)[1];
$l7 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = ($l5 + $l7) & 0xFFFFFFFF;
$t6 = ($l8 === $l6);
if ($t6) { break 7; }
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t7 = $l8; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l8 = ord($__astroPHP_M[$t7]);
$t8 = $l8 + 1080640; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$t9 = ((ord($__astroPHP_M[$t8])) === 0);
if ($t9) { continue 1; }
break;
}
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
break 2;
} while (false);
$l9 = ($l5 + 32) & 0xFFFFFFFF;
$l7 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t10 = ($l7 === 32);
if ($t10) { break 3; }
$l8 = ($l5 + $l7) & 0xFFFFFFFF;
$l6 = ($l7 + 1) & 0xFFFFFFFF;
$l7 = $l6;
$t11 = $l8; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$l8 = ord($__astroPHP_M[$t11]);
$t12 = $l8 + 1080640; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$t13 = ((ord($__astroPHP_M[$t12])) === 0);
if ($t13) { continue 1; }
break;
}
$l7 = ($l6 + 4294967295) & 0xFFFFFFFF;
} while (false);
$l7 = ($l5 + $l7) & 0xFFFFFFFF;
$t14 = $l1 + 56; $t15 = $l7; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = (__s32((__s8_32($l8 & 255))) > __s32(4294967295));
if ($t16) { break 3; }
f521(($l2 + 16) & 0xFFFFFFFF, ($l2 + 28) & 0xFFFFFFFF, $l1);
$t17 = $l2 + 20; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l7 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l2 + 16; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l3 = unpack('V', $__astroPHP_M, $t18)[1];
break 5;
} while (false);
$l5 = $l9;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t19 = ($l8 !== 92);
if ($t19) { break 1; }
f523(($l2 + 8) & 0xFFFFFFFF, ($l2 + 28) & 0xFFFFFFFF, $l1);
$t20 = $l2 + 12; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l7 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l2 + 8; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l3 = unpack('V', $__astroPHP_M, $t21)[1];
break 3;
} while (false);
$l7 = ($l7 - $l3) & 0xFFFFFFFF;
break 2;
} while (false);
$t22 = $l1 + 56; $t23 = $l6; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$l7 = ($l6 - $l3) & 0xFFFFFFFF;
} while (false);
$t24 = $l0 + 4; $t25 = $l7; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l0; $t27 = $l3; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f578($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = f514($l0);
$t1 = $l0 + 64; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = $l0 + 56; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l0 + 48; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
f579(($l0 + 176) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t1)[1], ((unpack('V', $__astroPHP_M, $t2)[1]) - (unpack('V', $__astroPHP_M, $t3)[1])) & 0xFFFFFFFF);
return 2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f579($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l3 = 0;
$l4 = 0;
do {
$t0 = $l0 + 20; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l3 !== (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 1; }
f1329(($l0 + 12) & 0xFFFFFFFF);
} while (false);
$t3 = $l0 + 16; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = ((unpack('V', $__astroPHP_M, $t3)[1]) + (($l3 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t4 = $l4 + 4; $t5 = $l2; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l4; $t7 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0 + 20; $t9 = ($l3 + 1) & 0xFFFFFFFF; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f580($l0) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f514($l0);
$t1 = f581($l0);
return 2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f581($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$t0 = (($l0 + 73) & 0xFFFFFFFF); $t1 = 1; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255);
f1249(($l0 + 176) & 0xFFFFFFFF);
$t2 = $l0 + 60; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l1 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l0 + 56; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l2 = unpack('V', $__astroPHP_M, $t3)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
do {
$t4 = ($l1 >= $l2);
if ($t4) { break 1; }
$t5 = $l0 + 52; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l3 = unpack('V', $__astroPHP_M, $t5)[1];
$l4 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = ($l2 + $l4) & 0xFFFFFFFF;
$t6 = ($l5 === $l3);
if ($t6) { break 4; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$t7 = $l5; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$t8 = (ord($__astroPHP_M[$t7])) + 1080896; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$t9 = ((ord($__astroPHP_M[$t8])) === 0);
if ($t9) { continue 1; }
break;
}
$l3 = ($l4 + 4294967295) & 0xFFFFFFFF;
break 2;
} while (false);
$l6 = ($l2 + 32) & 0xFFFFFFFF;
$l3 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t10 = ($l3 === 32);
if ($t10) { break 4; }
$l4 = ($l2 + $l3) & 0xFFFFFFFF;
$l5 = ($l3 + 1) & 0xFFFFFFFF;
$l3 = $l5;
$t11 = $l4; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$t12 = (ord($__astroPHP_M[$t11])) + 1080896; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$t13 = ((ord($__astroPHP_M[$t12])) === 0);
if ($t13) { continue 1; }
break;
}
$l3 = ($l5 + 4294967295) & 0xFFFFFFFF;
} while (false);
$l3 = ($l2 + $l3) & 0xFFFFFFFF;
} while (false);
$t14 = $l0 + 56; $t15 = $l3; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$s0 = 2;
return $s0;
} while (false);
$l2 = $l6;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f582($l0) {
\AstroPHP\Internal\Budget::enter();
try {
$l1 = 0;
$t0 = f514($l0);
do {
$t1 = f583($l0);
$l1 = $t1;
$t2 = (($l1 & 255) !== 255);
if ($t2) { break 1; }
$t3 = f584($l0);
$l1 = 2;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f583($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = 107;
do {
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l2 === $l3);
if ($t2) { break 1; }
do {
do {
do {
do {
$t3 = $l2; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l4 = ord($__astroPHP_M[$t3]);
$t4 = ($l4 + 4294967236) & 0xFFFFFFFF;
if ($t4 === 0) { break 2; } elseif ($t4 === 1) { break 3; } else { break 1; }
} while (false);
$t5 = ($l4 !== 33);
if ($t5) { break 4; }
$t6 = f2825($l2, ($l3 - $l2) & 0xFFFFFFFF, 1064964, 3);
$t7 = ($t6 === 0);
if ($t7) { break 4; }
$t8 = $l0 + 212; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l2 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = f2792($l2);
$t10 = $t9;
if ($t10) { break 4; }
$t11 = f2793($l2);
$t12 = $t11;
if ($t12) { break 3; }
f1250($l0, 4);
$s0 = 255;
return $s0;
} while (false);
$t13 = f514($l0);
$l1 = 135;
$t14 = $l0 + 56; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l2 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l0 + 52; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = ($l2 === (unpack('V', $__astroPHP_M, $t15)[1]));
if ($t16) { break 3; }
$t17 = $l2; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$t18 = ((ord($__astroPHP_M[$t17])) !== 61);
if ($t18) { break 3; }
$t19 = $l0 + 56; $t20 = ($l2 + 1) & 0xFFFFFFFF; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$s0 = 136;
return $s0;
} while (false);
$t21 = f514($l0);
$l1 = 111;
break 2;
} while (false);
$t22 = $l0 + 73; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$t23 = ((ord($__astroPHP_M[$t22])) !== 1);
if ($t23) { break 1; }
$t24 = $l0 + 64; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = ($l0 + 152) & 0xFFFFFFFF;
$l0 = unpack('V', $__astroPHP_M, $t24)[1];
$t26 = f1251($l0, ($l0 + 4) & 0xFFFFFFFF);
f306($t25, $t26);
$s0 = 255;
return $s0;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f584($l0) {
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
$l8 = 0;
$l9 = 0;
$l1 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$l2 = ($l0 + 176) & 0xFFFFFFFF;
$l3 = ($l0 + 64) & 0xFFFFFFFF;
$l4 = ($l0 + 48) & 0xFFFFFFFF;
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l5 = unpack('V', $__astroPHP_M, $t0)[1];
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t1 = $l1 + 12; $t2 = $l5; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
do {
do {
do {
$t3 = $l0 + 60; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ((unpack('V', $__astroPHP_M, $t3)[1]) >= $l5);
if ($t4) { break 1; }
$t5 = $l0 + 52; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l6 = unpack('V', $__astroPHP_M, $t5)[1];
$l7 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = ($l5 + $l7) & 0xFFFFFFFF;
$t6 = ($l8 === $l6);
if ($t6) { break 2; }
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t7 = $l8; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l8 = ord($__astroPHP_M[$t7]);
$t8 = $l8 + 1082880; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$t9 = ((ord($__astroPHP_M[$t8])) === 0);
if ($t9) { continue 1; }
break;
}
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
break 3;
} while (false);
$t10 = $l0 + 56; $t11 = $l6; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0 + 64; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = $l0 + 48; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l7 = unpack('V', $__astroPHP_M, $t13)[1];
$l5 = ($l6 - $l7) & 0xFFFFFFFF;
f537($l2, unpack('V', $__astroPHP_M, $t12)[1], $l5, $l7, $l5);
break 7;
} while (false);
$l9 = ($l5 + 32) & 0xFFFFFFFF;
$l7 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t14 = ($l7 === 32);
if ($t14) { break 3; }
$l8 = ($l5 + $l7) & 0xFFFFFFFF;
$l6 = ($l7 + 1) & 0xFFFFFFFF;
$l7 = $l6;
$t15 = $l8; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$l8 = ord($__astroPHP_M[$t15]);
$t16 = $l8 + 1082880; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$t17 = ((ord($__astroPHP_M[$t16])) === 0);
if ($t17) { continue 1; }
break;
}
$l7 = ($l6 + 4294967295) & 0xFFFFFFFF;
} while (false);
$l5 = ($l5 + $l7) & 0xFFFFFFFF;
$t18 = $l1 + 12; $t19 = $l5; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = ($l8 !== 226);
if ($t20) { break 3; }
$t21 = $l1 + 28; $t22 = $l2; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l1 + 24; $t24 = $l3; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l1 + 20; $t26 = $l4; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l1 + 16; $t28 = ($l1 + 12) & 0xFFFFFFFF; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = f536(($l1 + 16) & 0xFFFFFFFF);
$l5 = $t29;
$t30 = $l1 + 12; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l7 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = ($l5 === 0);
if ($t31) { break 4; }
$l5 = ($l7 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
$l5 = $l9;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t32 = $l0 + 64; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = $l0 + 48; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l7 = unpack('V', $__astroPHP_M, $t33)[1];
$t34 = $l0 + 52; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
f537($l2, unpack('V', $__astroPHP_M, $t32)[1], ($l5 - $l7) & 0xFFFFFFFF, $l7, ((unpack('V', $__astroPHP_M, $t34)[1]) - $l7) & 0xFFFFFFFF);
$t35 = $l1 + 12; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l7 = ((unpack('V', $__astroPHP_M, $t35)[1]) + 1) & 0xFFFFFFFF;
} while (false);
$t36 = $l0 + 56; $t37 = $l7; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = (($l0 + 73) & 0xFFFFFFFF); $t39 = 1; if ($t38 < 0 || $t38 + 1 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255);
} while (false);
$__astroPHP_G0 = ($l1 + 32) & 0xFFFFFFFF;
return 2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f585($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
f577(($l1 + 8) & 0xFFFFFFFF, $l0);
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l0 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = f586($l0, $l2, 1064340, 4);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$l0 = 5;
break 2;
} while (false);
do {
$t4 = f586($l0, $l2, 1064344, 4);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$l0 = 39;
break 2;
} while (false);
do {
$t6 = f586($l0, $l2, 1064348, 7);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$l0 = 49;
break 2;
} while (false);
do {
$t8 = f586($l0, $l2, 1064355, 7);
$t9 = ($t8 === 0);
if ($t9) { break 1; }
$l0 = 46;
break 2;
} while (false);
do {
$t10 = f586($l0, $l2, 1064362, 2);
$t11 = ($t10 === 0);
if ($t11) { break 1; }
$l0 = 53;
break 2;
} while (false);
do {
$t12 = f586($l0, $l2, 1064364, 1);
$t13 = ($t12 === 0);
if ($t13) { break 1; }
$l0 = 50;
break 2;
} while (false);
do {
$t14 = f586($l0, $l2, 1064365, 5);
$t15 = ($t14 === 0);
if ($t15) { break 1; }
$l0 = 52;
break 2;
} while (false);
$t16 = f586($l0, $l2, 1064370, 6);
$l0 = ($t16) ? 51 : 4;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f586($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
$l4 = 0;
$l4 = 0;
do {
$t0 = ($l1 !== $l3);
if ($t0) { break 1; }
$t1 = f3023($l0, $l2, $l1);
$l4 = (int)(($t1 === 0));
} while (false);
return $l4;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f587($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
f577(($l1 + 8) & 0xFFFFFFFF, $l0);
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l0 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = f586($l0, $l2, 1064376, 4);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$l0 = 6;
break 2;
} while (false);
do {
$t4 = f586($l0, $l2, 1064380, 6);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$l0 = 54;
break 2;
} while (false);
$t6 = f586($l0, $l2, 1064386, 5);
$l0 = ($t6) ? 78 : 4;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f588($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
f577(($l1 + 8) & 0xFFFFFFFF, $l0);
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l0 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = f586($l0, $l2, 1064391, 4);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$l0 = 10;
break 2;
} while (false);
do {
$t4 = f586($l0, $l2, 1064395, 4);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$l0 = 9;
break 2;
} while (false);
do {
$t6 = f586($l0, $l2, 1064399, 7);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$l0 = 11;
break 2;
} while (false);
do {
$t8 = f586($l0, $l2, 1064406, 4);
$t9 = ($t8 === 0);
if ($t9) { break 1; }
$l0 = 8;
break 2;
} while (false);
do {
$t10 = f586($l0, $l2, 1064410, 3);
$t11 = ($t10 === 0);
if ($t11) { break 1; }
$l0 = 7;
break 2;
} while (false);
$t12 = f586($l0, $l2, 1064413, 10);
$l0 = ($t12) ? 55 : 4;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f589($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
f577(($l1 + 8) & 0xFFFFFFFF, $l0);
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l0 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = f586($l0, $l2, 1064423, 1);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$l0 = 15;
break 2;
} while (false);
do {
$t4 = f586($l0, $l2, 1064424, 5);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$l0 = 14;
break 2;
} while (false);
do {
$t6 = f586($l0, $l2, 1064429, 6);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$l0 = 56;
break 2;
} while (false);
do {
$t8 = f586($l0, $l2, 1064435, 6);
$t9 = ($t8 === 0);
if ($t9) { break 1; }
$l0 = 13;
break 2;
} while (false);
do {
$t10 = f586($l0, $l2, 1064441, 7);
$t11 = ($t10 === 0);
if ($t11) { break 1; }
$l0 = 12;
break 2;
} while (false);
$t12 = f586($l0, $l2, 1064448, 4);
$l0 = ($t12) ? 48 : 4;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f590($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
f577(($l1 + 8) & 0xFFFFFFFF, $l0);
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l0 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = f586($l0, $l2, 1064452, 3);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$l0 = 16;
break 2;
} while (false);
do {
$t4 = f586($l0, $l2, 1064455, 3);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$l0 = 17;
break 2;
} while (false);
do {
$t6 = f586($l0, $l2, 1064458, 5);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$l0 = 18;
break 2;
} while (false);
$t8 = f586($l0, $l2, 1064463, 6);
$l0 = ($t8) ? 19 : 4;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f591($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
f577(($l1 + 8) & 0xFFFFFFFF, $l0);
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l0 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = f586($l0, $l2, 1064469, 7);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$l0 = 22;
break 2;
} while (false);
do {
$t4 = f586($l0, $l2, 1064476, 4);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$l0 = 90;
break 2;
} while (false);
do {
$t6 = f586($l0, $l2, 1064480, 2);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$l0 = 21;
break 2;
} while (false);
do {
$t8 = f586($l0, $l2, 1064482, 6);
$t9 = ($t8 === 0);
if ($t9) { break 1; }
$l0 = 20;
break 2;
} while (false);
$t10 = f586($l0, $l2, 1064488, 3);
$l0 = ($t10) ? 40 : 4;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f592($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
f577(($l1 + 8) & 0xFFFFFFFF, $l0);
$l0 = 41;
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = f586($l2, $l3, 1064491, 2);
$t3 = $t2;
if ($t3) { break 1; }
$t4 = f586($l2, $l3, 1064493, 5);
$l0 = ($t4) ? 77 : 4;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f593($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
f577(($l1 + 8) & 0xFFFFFFFF, $l0);
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l0 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = f586($l0, $l2, 1063888, 1);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$l0 = 23;
break 2;
} while (false);
do {
$t4 = f586($l0, $l2, 1064498, 9);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$l0 = 26;
break 2;
} while (false);
do {
$t6 = f586($l0, $l2, 1064507, 1);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$l0 = 25;
break 2;
} while (false);
do {
$t8 = f586($l0, $l2, 1064508, 9);
$t9 = ($t8 === 0);
if ($t9) { break 1; }
$l0 = 80;
break 2;
} while (false);
do {
$t10 = f586($l0, $l2, 1064517, 5);
$t11 = ($t10 === 0);
if ($t11) { break 1; }
$l0 = 24;
break 2;
} while (false);
do {
$t12 = f586($l0, $l2, 1064522, 4);
$t13 = ($t12 === 0);
if ($t13) { break 1; }
$l0 = 57;
break 2;
} while (false);
do {
$t14 = f586($l0, $l2, 1064526, 8);
$t15 = ($t14 === 0);
if ($t15) { break 1; }
$l0 = 81;
break 2;
} while (false);
do {
$t16 = f586($l0, $l2, 1064534, 8);
$t17 = ($t16 === 0);
if ($t17) { break 1; }
$l0 = 58;
break 2;
} while (false);
$t18 = f586($l0, $l2, 1064364, 1);
$l0 = ($t18) ? 59 : 4;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f594($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
f577(($l1 + 8) & 0xFFFFFFFF, $l0);
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = f586(unpack('V', $__astroPHP_M, $t0)[1], unpack('V', $__astroPHP_M, $t1)[1], 1064542, 4);
$l0 = $t2;
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return ($l0) ? 60 : 4;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f595($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
f577(($l1 + 8) & 0xFFFFFFFF, $l0);
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = f586(unpack('V', $__astroPHP_M, $t0)[1], unpack('V', $__astroPHP_M, $t1)[1], 1064491, 2);
$l0 = $t2;
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return ($l0) ? 82 : 4;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f596($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
f577(($l1 + 8) & 0xFFFFFFFF, $l0);
$l0 = 42;
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = f586($l2, $l3, 1064546, 3);
$t3 = $t2;
if ($t3) { break 1; }
$t4 = f586($l2, $l3, 1064549, 5);
$l0 = ($t4) ? 61 : 4;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f597($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
f577(($l1 + 8) & 0xFFFFFFFF, $l0);
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l0 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = f586($l0, $l2, 1064554, 3);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$l0 = 91;
break 2;
} while (false);
do {
$t4 = f586($l0, $l2, 1064557, 2);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$l0 = 27;
break 2;
} while (false);
do {
$t6 = f586($l0, $l2, 1064559, 5);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$l0 = 67;
break 2;
} while (false);
do {
$t8 = f586($l0, $l2, 1064564, 8);
$t9 = ($t8 === 0);
if ($t9) { break 1; }
$l0 = 62;
break 2;
} while (false);
$t10 = f586($l0, $l2, 1064572, 4);
$l0 = ($t10) ? 63 : 4;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f598($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
f577(($l1 + 8) & 0xFFFFFFFF, $l0);
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l0 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = f586($l0, $l2, 1063888, 1);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$l0 = 43;
break 2;
} while (false);
do {
$t4 = f586($l0, $l2, 1064576, 5);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$l0 = 68;
break 2;
} while (false);
do {
$t6 = f586($l0, $l2, 1064581, 2);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$l0 = 64;
break 2;
} while (false);
$t8 = f586($l0, $l2, 1064583, 7);
$l0 = ($t8) ? 79 : 4;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f599($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
f577(($l1 + 8) & 0xFFFFFFFF, $l0);
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l0 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = f586($l0, $l2, 1064590, 6);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$l0 = 83;
break 2;
} while (false);
do {
$t4 = f586($l0, $l2, 1064596, 6);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$l0 = 84;
break 2;
} while (false);
do {
$t6 = f586($l0, $l2, 1064602, 8);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$l0 = 85;
break 2;
} while (false);
$t8 = f586($l0, $l2, 1064610, 5);
$l0 = ($t8) ? 86 : 4;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f600($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
f577(($l1 + 8) & 0xFFFFFFFF, $l0);
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l0 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = f586($l0, $l2, 1064615, 5);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$l0 = 28;
break 2;
} while (false);
do {
$t4 = f586($l0, $l2, 1064620, 6);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$l0 = 66;
break 2;
} while (false);
$t6 = f586($l0, $l2, 1064626, 7);
$l0 = ($t6) ? 65 : 4;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f601($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
f577(($l1 + 8) & 0xFFFFFFFF, $l0);
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l0 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = f586($l0, $l2, 1064491, 2);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$l0 = 44;
break 2;
} while (false);
do {
$t4 = f586($l0, $l2, 1064633, 4);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$l0 = 29;
break 2;
} while (false);
do {
$t6 = f586($l0, $l2, 1064637, 5);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$l0 = 30;
break 2;
} while (false);
do {
$t8 = f586($l0, $l2, 1064642, 5);
$t9 = ($t8 === 0);
if ($t9) { break 1; }
$l0 = 87;
break 2;
} while (false);
do {
$t10 = f586($l0, $l2, 1064647, 5);
$t11 = ($t10 === 0);
if ($t11) { break 1; }
$l0 = 71;
break 2;
} while (false);
do {
$t12 = f586($l0, $l2, 1064652, 5);
$t13 = ($t12 === 0);
if ($t13) { break 1; }
$l0 = 70;
break 2;
} while (false);
do {
$t14 = f586($l0, $l2, 1064657, 8);
$t15 = ($t14 === 0);
if ($t15) { break 1; }
$l0 = 69;
break 2;
} while (false);
$t16 = f586($l0, $l2, 1064665, 5);
$l0 = ($t16) ? 47 : 4;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f602($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
f577(($l1 + 8) & 0xFFFFFFFF, $l0);
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l0 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = f586($l0, $l2, 1064670, 3);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$l0 = 31;
break 2;
} while (false);
do {
$t4 = f586($l0, $l2, 1064673, 3);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$l0 = 89;
break 2;
} while (false);
do {
$t6 = f586($l0, $l2, 1064676, 4);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$l0 = 32;
break 2;
} while (false);
do {
$t8 = f586($l0, $l2, 1064680, 2);
$t9 = ($t8 === 0);
if ($t9) { break 1; }
$l0 = 33;
break 2;
} while (false);
do {
$t10 = f586($l0, $l2, 1064682, 5);
$t11 = ($t10 === 0);
if ($t11) { break 1; }
$l0 = 34;
break 2;
} while (false);
do {
$t12 = f586($l0, $l2, 1064687, 5);
$t13 = ($t12 === 0);
if ($t13) { break 1; }
$l0 = 45;
break 2;
} while (false);
$t14 = f586($l0, $l2, 1064692, 3);
$l0 = ($t14) ? 72 : 4;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f603($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
f577(($l1 + 8) & 0xFFFFFFFF, $l0);
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l0 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = f586($l0, $l2, 1064695, 8);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$l0 = 73;
break 2;
} while (false);
do {
$t4 = f586($l0, $l2, 1064703, 4);
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$l0 = 75;
break 2;
} while (false);
do {
$t6 = f586($l0, $l2, 1064707, 5);
$t7 = ($t6 === 0);
if ($t7) { break 1; }
$l0 = 74;
break 2;
} while (false);
$t8 = f586($l0, $l2, 1064712, 6);
$l0 = ($t8) ? 76 : 4;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f604($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
f577(($l1 + 8) & 0xFFFFFFFF, $l0);
$l0 = 35;
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = f586($l2, $l3, 1064718, 2);
$t3 = $t2;
if ($t3) { break 1; }
$t4 = f586($l2, $l3, 1064720, 3);
$l0 = ($t4) ? 36 : 4;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f605($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
f577(($l1 + 8) & 0xFFFFFFFF, $l0);
$l0 = 37;
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = f586($l2, $l3, 1064723, 4);
$t3 = $t2;
if ($t3) { break 1; }
$t4 = f586($l2, $l3, 1064727, 3);
$l0 = ($t4) ? 38 : 4;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f606($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
f577(($l1 + 8) & 0xFFFFFFFF, $l0);
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l1 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = f586(unpack('V', $__astroPHP_M, $t0)[1], unpack('V', $__astroPHP_M, $t1)[1], 1064730, 4);
$l0 = $t2;
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return ($l0) ? 88 : 4;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f607($l0) {
\AstroPHP\Internal\Budget::enter();
try {
$l1 = 0;
$t0 = f514($l0);
do {
$t1 = f608($l0);
$l1 = $t1;
$t2 = (($l1 & 255) !== 255);
if ($t2) { break 1; }
$t3 = f584($l0);
$l1 = 2;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f608($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l1 = 112;
do {
do {
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l2 === (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 1; }
$t3 = $l2; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l2 = ord($__astroPHP_M[$t3]);
$t4 = ($l2 === 61);
if ($t4) { break 2; }
$t5 = ($l2 !== 45);
if ($t5) { break 1; }
$t6 = f514($l0);
$l1 = 113;
$t7 = $l0 + 73; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$t8 = ((ord($__astroPHP_M[$t7])) === 0);
if ($t8) { break 1; }
$t9 = $l0 + 212; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = f2793(unpack('V', $__astroPHP_M, $t9)[1]);
$t11 = $t10;
if ($t11) { break 1; }
$t12 = $l0 + 56; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l2 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l0 + 52; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = ($l2 === (unpack('V', $__astroPHP_M, $t13)[1]));
if ($t14) { break 1; }
$t15 = $l2; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$t16 = ((ord($__astroPHP_M[$t15])) !== 62);
if ($t16) { break 1; }
$t17 = $l0 + 56; $t18 = ($l2 + 1) & 0xFFFFFFFF; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
f1250($l0, 3);
$l1 = 255;
} while (false);
$s0 = $l1;
return $s0;
} while (false);
$t19 = f514($l0);
return 114;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f609($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$t0 = f514($l0);
$l1 = 119;
do {
$t1 = $l0 + 56; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l0 + 52; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = ($l2 === (unpack('V', $__astroPHP_M, $t2)[1]));
if ($t3) { break 1; }
do {
$t4 = $l2; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$l2 = ord($__astroPHP_M[$t4]);
$t5 = ($l2 === 61);
if ($t5) { break 1; }
$t6 = ($l2 !== 124);
if ($t6) { break 2; }
$t7 = f514($l0);
$l1 = 120;
$t8 = $l0 + 56; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l2 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l0 + 52; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = ($l2 === (unpack('V', $__astroPHP_M, $t9)[1]));
if ($t10) { break 2; }
$t11 = $l2; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$t12 = ((ord($__astroPHP_M[$t11])) !== 61);
if ($t12) { break 2; }
$t13 = $l0 + 56; $t14 = ($l2 + 1) & 0xFFFFFFFF; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$s0 = 121;
return $s0;
} while (false);
$t15 = f514($l0);
$l1 = 122;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f610($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$t0 = f514($l0);
$l1 = 123;
do {
$t1 = $l0 + 56; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l0 + 52; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = ($l2 === (unpack('V', $__astroPHP_M, $t2)[1]));
if ($t3) { break 1; }
do {
do {
$t4 = $l2; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = ((ord($__astroPHP_M[$t4])) !== 43);
if ($t5) { break 1; }
$l1 = 124;
break 2;
} while (false);
$t6 = $l2; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$t7 = ((ord($__astroPHP_M[$t6])) !== 61);
if ($t7) { break 2; }
$l1 = 125;
} while (false);
$t8 = $l0 + 56; $t9 = ($l2 + 1) & 0xFFFFFFFF; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
} while (false);
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f611($l0) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f514($l0);
return 133;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f612($l0) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f514($l0);
return 110;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f613($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$t0 = f514($l0);
$l1 = 117;
do {
$t1 = $l0 + 56; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l0 + 52; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = ($l2 === (unpack('V', $__astroPHP_M, $t2)[1]));
if ($t3) { break 1; }
$t4 = $l2; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = ((ord($__astroPHP_M[$t4])) !== 61);
if ($t5) { break 1; }
$t6 = $l0 + 56; $t7 = ($l2 + 1) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$l1 = 118;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f614($l0) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f514($l0);
$t1 = f615($l0);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f615($l0) {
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
do {
do {
$l2 = ($l0 + 48) & 0xFFFFFFFF;
$t0 = f621($l2);
$t1 = (($t0 & 16776961) === 3026433);
if ($t1) { break 1; }
$l2 = 101;
$t2 = $l0 + 56; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l0 + 52; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ($l3 === (unpack('V', $__astroPHP_M, $t3)[1]));
if ($t4) { break 2; }
$t5 = $l3; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$t6 = (((((ord($__astroPHP_M[$t5])) + 4294967248) & 0xFFFFFFFF) & 255) >= 10);
if ($t6) { break 2; }
$t7 = f1252($l0);
$l2 = $t7;
break 2;
} while (false);
f1253(($l1 + 8) & 0xFFFFFFFF, $l2);
$t8 = $l1 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = ((unpack('V', $__astroPHP_M, $t8)[1]) === 4294967295);
if ($t9) { break 2; }
$l2 = 102;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
$s0 = $l2;
return $s0;
} while (false);
f2988(1065376);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f616($l0) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f617($l0);
return $t0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f617($l0) {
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
$t0 = $l0 + 220; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ord($__astroPHP_M[$t0]);
if ($t1) { break 1; }
$t2 = $l0 + 56; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l2 = ((unpack('V', $__astroPHP_M, $t2)[1]) + 1) & 0xFFFFFFFF;
$t3 = $l1 + 12; $t4 = $l2; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 60; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l3 = unpack('V', $__astroPHP_M, $t5)[1];
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
$t6 = ($l3 >= $l2);
if ($t6) { break 1; }
$t7 = $l0 + 52; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l4 = unpack('V', $__astroPHP_M, $t7)[1];
$l5 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = ($l2 + $l5) & 0xFFFFFFFF;
$t8 = ($l6 === $l4);
if ($t8) { break 2; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$t9 = $l6; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$l6 = ord($__astroPHP_M[$t9]);
$t10 = $l6 + 1081856; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$t11 = ((ord($__astroPHP_M[$t10])) === 0);
if ($t11) { continue 1; }
break;
}
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
break 3;
} while (false);
$t12 = $l0 + 56; $t13 = $l4; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0 + 64; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = $l0 + 48; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = f515(unpack('V', $__astroPHP_M, $t14)[1], ($l4 - (unpack('V', $__astroPHP_M, $t15)[1])) & 0xFFFFFFFF);
f306(($l0 + 152) & 0xFFFFFFFF, $t16);
break 8;
} while (false);
$l7 = ($l2 + 32) & 0xFFFFFFFF;
$l5 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t17 = ($l5 === 32);
if ($t17) { break 3; }
$l6 = ($l2 + $l5) & 0xFFFFFFFF;
$l4 = ($l5 + 1) & 0xFFFFFFFF;
$l5 = $l4;
$t18 = $l6; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$l6 = ord($__astroPHP_M[$t18]);
$t19 = $l6 + 1081856; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$t20 = ((ord($__astroPHP_M[$t19])) === 0);
if ($t20) { continue 1; }
break;
}
$l5 = ($l4 + 4294967295) & 0xFFFFFFFF;
} while (false);
$l5 = ($l2 + $l5) & 0xFFFFFFFF;
$t21 = $l0 + 56; $t22 = $l5; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = ($l6 === 34);
if ($t23) { break 3; }
$t24 = ($l6 === 92);
if ($t24) { break 4; }
$t25 = f513($l5, $l0);
break 6;
} while (false);
$l2 = $l7;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t26 = $l0 + 56; $t27 = ($l5 + 1) & 0xFFFFFFFF; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$l5 = 160;
break 4;
} while (false);
$t28 = f530($l0, ($l1 + 12) & 0xFFFFFFFF);
$l5 = $t28;
break 3;
} while (false);
$t29 = f1255($l0, 34);
$l5 = $t29;
break 2;
} while (false);
$l5 = 1;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l5;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f618($l0) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f619($l0);
return $t0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f619($l0) {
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
$t0 = $l0 + 220; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ord($__astroPHP_M[$t0]);
if ($t1) { break 1; }
$t2 = $l0 + 56; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l2 = ((unpack('V', $__astroPHP_M, $t2)[1]) + 1) & 0xFFFFFFFF;
$t3 = $l1 + 12; $t4 = $l2; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 60; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l3 = unpack('V', $__astroPHP_M, $t5)[1];
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
$t6 = ($l3 >= $l2);
if ($t6) { break 1; }
$t7 = $l0 + 52; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l4 = unpack('V', $__astroPHP_M, $t7)[1];
$l5 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = ($l2 + $l5) & 0xFFFFFFFF;
$t8 = ($l6 === $l4);
if ($t8) { break 2; }
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$t9 = $l6; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$l6 = ord($__astroPHP_M[$t9]);
$t10 = $l6 + 1082112; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$t11 = ((ord($__astroPHP_M[$t10])) === 0);
if ($t11) { continue 1; }
break;
}
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
break 3;
} while (false);
$t12 = $l0 + 56; $t13 = $l4; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0 + 64; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = $l0 + 48; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = f515(unpack('V', $__astroPHP_M, $t14)[1], ($l4 - (unpack('V', $__astroPHP_M, $t15)[1])) & 0xFFFFFFFF);
f306(($l0 + 152) & 0xFFFFFFFF, $t16);
break 8;
} while (false);
$l7 = ($l2 + 32) & 0xFFFFFFFF;
$l5 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t17 = ($l5 === 32);
if ($t17) { break 3; }
$l6 = ($l2 + $l5) & 0xFFFFFFFF;
$l4 = ($l5 + 1) & 0xFFFFFFFF;
$l5 = $l4;
$t18 = $l6; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$l6 = ord($__astroPHP_M[$t18]);
$t19 = $l6 + 1082112; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$t20 = ((ord($__astroPHP_M[$t19])) === 0);
if ($t20) { continue 1; }
break;
}
$l5 = ($l4 + 4294967295) & 0xFFFFFFFF;
} while (false);
$l5 = ($l2 + $l5) & 0xFFFFFFFF;
$t21 = $l0 + 56; $t22 = $l5; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = ($l6 === 39);
if ($t23) { break 3; }
$t24 = ($l6 === 92);
if ($t24) { break 4; }
$t25 = f513($l5, $l0);
break 6;
} while (false);
$l2 = $l7;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t26 = $l0 + 56; $t27 = ($l5 + 1) & 0xFFFFFFFF; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$l5 = 160;
break 4;
} while (false);
$t28 = f535($l0, ($l1 + 12) & 0xFFFFFFFF);
$l5 = $t28;
break 3;
} while (false);
$t29 = f1255($l0, 39);
$l5 = $t29;
break 2;
} while (false);
$l5 = 1;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l5;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

