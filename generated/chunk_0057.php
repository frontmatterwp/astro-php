<?php
namespace AstroPHP\Internal\Generated;
function f1565($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$l5 = (($l1 < $l3)) ? $l1 : $l3;
f1534($l4, $l0, $l1, $l5, 1091108);
$t0 = $l4 + 12; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l0 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l4 + 4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l6 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l7 = unpack('V', $__astroPHP_M, $t2)[1];
f1534($l4, $l2, $l3, $l5, 1091124);
$t3 = $l4 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l2 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l4 + 8; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l1 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l4 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = f1566($l7, $l6, unpack('V', $__astroPHP_M, $t5)[1], unpack('V', $__astroPHP_M, $t6)[1]);
$l3 = $t7;
do {
$t8 = $l0;
if ($t8) { break 1; }
do {
do {
$t9 = $l3 & 255;
if ($t9) { break 1; }
$l3 = ($l2 << (2 & 31)) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t10 = ($l3 === 0);
if ($t10) { break 3; }
$l3 = ($l3 + 4294967292) & 0xFFFFFFFF;
$t11 = $l1; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l0 = unpack('V', $__astroPHP_M, $t11)[1];
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$t12 = ($l0 === 0);
if ($t12) { continue 1; }
break;
}
} while (false);
f2957(1091040, 105, 1091192);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l4 + 16) & 0xFFFFFFFF;
return;
} while (false);
f2953(1091140, 33, 1091176);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1566($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
f1567(($l4 + 8) & 0xFFFFFFFF, $l0, ($l0 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l2, ($l2 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF);
$l3 = 0;
$t0 = $l4 + 28; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l4 + 24; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l1 = unpack('V', $__astroPHP_M, $t1)[1];
$l0 = ($l2 - $l1) & 0xFFFFFFFF;
$l0 = (($l0 > $l2)) ? 0 : $l0;
$l2 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$t2 = $l4 + 16; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l4 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l6 = unpack('V', $__astroPHP_M, $t3)[1];
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t4 = ($l0 === 0);
if ($t4) { break 2; }
$l1 = ($l5 + $l2) & 0xFFFFFFFF;
$t5 = (($l6 + $l2) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l7 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = $l1;
$l1 = unpack('V', $__astroPHP_M, $t6)[1];
$l8 = ($l7 - $l1) & 0xFFFFFFFF;
$l3 = $l3 & 255;
$t8 = $t7; $t9 = ($l8 - $l3) & 0xFFFFFFFF; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$l3 = ((int)(($l7 < $l1))) | ((int)(($l8 < $l3)));
$l0 = ($l0 + 4294967295) & 0xFFFFFFFF;
$l2 = ($l2 + 4) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l4 + 32) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1567($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l5 = 0;
$l6 = 0;
$l5 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
$t0 = $l5 + 12; $t1 = $l4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l5 + 8; $t3 = $l3; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = f2935(($l5 + 8) & 0xFFFFFFFF);
$l6 = $t4;
$t5 = $l0 + 16; $t6 = 0; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0 + 12; $t8 = $l4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0 + 8; $t10 = $l3; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0 + 4; $t12 = $l2; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0; $t14 = $l1; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$l4 = (($l2 - $l1) & 0xFFFFFFFF) >> (2 & 31);
$t15 = $l0 + 20; $t16 = (($l4 < $l6)) ? $l4 : $l6; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$__astroPHP_G0 = ($l5 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1568($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_G0;
$l3 = 0;
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
f1517(($l3 + 4) & 0xFFFFFFFF, $l1, $l2);
f1529(($l3 + 4) & 0xFFFFFFFF);
f1569($l0, ($l3 + 4) & 0xFFFFFFFF);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1569($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ((unpack('V', $__astroPHP_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = unpack('V', $__astroPHP_M, $t2)[1];
if ($t3) { break 2; }
break 3;
} while (false);
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ((unpack('V', $__astroPHP_M, $t4)[1]) !== 1);
if ($t5) { break 2; }
} while (false);
$t6 = $l0 + 12; $t7 = 2; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255);
$t8 = $l1; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$t9 = $l0; $t10 = unpack('P', $__astroPHP_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
__st64($__astroPHP_M, $t9, $t10);
$t11 = $l1 + 8; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = $l0 + 8; $t13 = unpack('V', $__astroPHP_M, $t11)[1]; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
return;
} while (false);
$t14 = 0 + 1091000; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
$t15 = $l0 + 8; $t16 = unpack('P', $__astroPHP_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
__st64($__astroPHP_M, $t15, $t16);
$t17 = 0 + 1090992; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$t18 = $l0; $t19 = unpack('P', $__astroPHP_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
f1473($l1);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1570($l0, $l1, $l2, $l3, $l4, $l5) {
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
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l6 = ($__astroPHP_G0 - 496) & 0xFFFFFFFF;
$__astroPHP_G0 = $l6;
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
do {
$t0 = $l3;
if ($t0) { break 1; }
$l7 = 0;
break 2;
} while (false);
$t1 = $l2; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ((unpack('V', $__astroPHP_M, $t1)[1]) === 0);
if ($t2) { break 2; }
$l7 = $l3;
} while (false);
$l8 = $l2;
break 2;
} while (false);
$l9 = ($l3 << (2 & 31)) & 0xFFFFFFFF;
$l10 = 0;
$l11 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t3 = ($l9 === $l10);
if ($t3) { break 7; }
do {
$t4 = (($l2 + $l10) & 0xFFFFFFFF); if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = unpack('V', $__astroPHP_M, $t4)[1];
if ($t5) { break 1; }
$l10 = ($l10 + 4) & 0xFFFFFFFF;
$l11 = ($l11 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
f1557(($l6 + 128) & 0xFFFFFFFF, $l11, $l2, $l3, 1091208);
$t6 = $l6 + 132; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l7 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l6 + 128; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l8 = unpack('V', $__astroPHP_M, $t7)[1];
f1557(($l6 + 120) & 0xFFFFFFFF, $l11, $l0, $l1, 1091224);
$t8 = $l6 + 124; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l1 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l6 + 120; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l0 = unpack('V', $__astroPHP_M, $t9)[1];
} while (false);
do {
do {
do {
do {
$t10 = $l5;
if ($t10) { break 1; }
$l3 = 0;
break 2;
} while (false);
$t11 = $l4; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = ((unpack('V', $__astroPHP_M, $t11)[1]) === 0);
if ($t12) { break 2; }
$l3 = $l5;
} while (false);
$l2 = $l4;
break 2;
} while (false);
$l2 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
$l10 = 0;
$l11 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t13 = ($l2 === $l10);
if ($t13) { break 7; }
do {
$t14 = (($l4 + $l10) & 0xFFFFFFFF); if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = unpack('V', $__astroPHP_M, $t14)[1];
if ($t15) { break 1; }
$l10 = ($l10 + 4) & 0xFFFFFFFF;
$l11 = ($l11 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
f1557(($l6 + 112) & 0xFFFFFFFF, $l11, $l4, $l5, 1091240);
$t16 = $l6 + 116; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l3 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = $l6 + 112; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l2 = unpack('V', $__astroPHP_M, $t17)[1];
f1557(($l6 + 104) & 0xFFFFFFFF, $l11, $l0, $l1, 1091256);
$t18 = $l6 + 108; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l1 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = $l6 + 104; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l0 = unpack('V', $__astroPHP_M, $t19)[1];
} while (false);
do {
do {
$t20 = ($l7 >= $l3);
if ($t20) { break 1; }
$l9 = $l3;
$l12 = $l2;
$l3 = $l7;
$l2 = $l8;
break 2;
} while (false);
$l9 = $l7;
$l12 = $l8;
} while (false);
do {
do {
do {
$t21 = ($l3 < 33);
if ($t21) { break 1; }
$t22 = ((($l3 << (1 & 31)) & 0xFFFFFFFF) <= $l9);
if ($t22) { break 2; }
$t23 = ($l3 < 257);
if ($t23) { break 7; }
$l4 = ((__divu($l9, 3)) + 1) & 0xFFFFFFFF;
$l10 = (($l3 < $l4)) ? $l3 : $l4;
f1568(($l6 + 136) & 0xFFFFFFFF, $l2, $l10);
$l11 = ($l3 - $l10) & 0xFFFFFFFF;
$l5 = (($l11 < $l4)) ? $l11 : $l4;
$l11 = ($l5 + $l10) & 0xFFFFFFFF;
$t24 = ($l11 > $l3);
if ($t24) { break 3; }
f1568(($l6 + 152) & 0xFFFFFFFF, ($l2 + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l5);
f1557(($l6 + 88) & 0xFFFFFFFF, $l11, $l2, $l3, 1091288);
$t25 = $l6 + 88; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = $l6 + 92; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
f1568(($l6 + 168) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t25)[1], unpack('V', $__astroPHP_M, $t26)[1]);
$t27 = ($l9 === 0);
if ($t27) { break 5; }
f1568(($l6 + 184) & 0xFFFFFFFF, $l12, $l4);
$l10 = ($l9 - $l4) & 0xFFFFFFFF;
$l2 = (($l10 < $l4)) ? $l10 : $l4;
$l10 = ($l2 + $l4) & 0xFFFFFFFF;
$t28 = ($l10 > $l9);
if ($t28) { break 6; }
f1568(($l6 + 200) & 0xFFFFFFFF, ($l12 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l2);
f1557(($l6 + 80) & 0xFFFFFFFF, $l10, $l12, $l9, 1091336);
$t29 = $l6 + 80; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = $l6 + 84; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
f1568(($l6 + 216) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t29)[1], unpack('V', $__astroPHP_M, $t30)[1]);
f1571(($l6 + 232) & 0xFFFFFFFF, ($l6 + 136) & 0xFFFFFFFF, ($l6 + 168) & 0xFFFFFFFF);
f1571(($l6 + 248) & 0xFFFFFFFF, ($l6 + 184) & 0xFFFFFFFF, ($l6 + 216) & 0xFFFFFFFF);
f1572(($l6 + 264) & 0xFFFFFFFF, ($l6 + 232) & 0xFFFFFFFF, ($l6 + 152) & 0xFFFFFFFF);
f1572(($l6 + 280) & 0xFFFFFFFF, ($l6 + 248) & 0xFFFFFFFF, ($l6 + 200) & 0xFFFFFFFF);
f1573(($l6 + 296) & 0xFFFFFFFF, ($l6 + 136) & 0xFFFFFFFF, ($l6 + 184) & 0xFFFFFFFF);
f1573(($l6 + 312) & 0xFFFFFFFF, ($l6 + 168) & 0xFFFFFFFF, ($l6 + 216) & 0xFFFFFFFF);
$t31 = $l6 + 240; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
$t32 = $l6 + 464; $t33 = unpack('P', $__astroPHP_M, $t31)[1]; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
__st64($__astroPHP_M, $t32, $t33);
$t34 = $l6 + 232; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
$t35 = $l6 + 456; $t36 = unpack('P', $__astroPHP_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
__st64($__astroPHP_M, $t35, $t36);
$t37 = $l6 + 160; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
$t38 = $l6 + 480; $t39 = unpack('P', $__astroPHP_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
__st64($__astroPHP_M, $t38, $t39);
$t40 = $l6 + 152; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
$t41 = $l6 + 472; $t42 = unpack('P', $__astroPHP_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
__st64($__astroPHP_M, $t41, $t42);
f1574(($l6 + 408) & 0xFFFFFFFF, ($l6 + 456) & 0xFFFFFFFF, ($l6 + 472) & 0xFFFFFFFF);
$t43 = $l6 + 256; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
$t44 = $l6 + 464; $t45 = unpack('P', $__astroPHP_M, $t43)[1]; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
__st64($__astroPHP_M, $t44, $t45);
$t46 = $l6 + 248; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
$t47 = $l6 + 456; $t48 = unpack('P', $__astroPHP_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
__st64($__astroPHP_M, $t47, $t48);
$t49 = $l6 + 208; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
$t50 = $l6 + 480; $t51 = unpack('P', $__astroPHP_M, $t49)[1]; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
__st64($__astroPHP_M, $t50, $t51);
$t52 = $l6 + 200; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
$t53 = $l6 + 472; $t54 = unpack('P', $__astroPHP_M, $t52)[1]; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
__st64($__astroPHP_M, $t53, $t54);
f1574(($l6 + 424) & 0xFFFFFFFF, ($l6 + 456) & 0xFFFFFFFF, ($l6 + 472) & 0xFFFFFFFF);
f1575(($l6 + 328) & 0xFFFFFFFF, ($l6 + 408) & 0xFFFFFFFF, ($l6 + 424) & 0xFFFFFFFF);
f1573(($l6 + 344) & 0xFFFFFFFF, ($l6 + 264) & 0xFFFFFFFF, ($l6 + 280) & 0xFFFFFFFF);
$t55 = $l6 + 272; if ($t55 < 0 || $t55 + 8 > $__astroPHP_N) __oob($t55);
$t56 = $l6 + 464; $t57 = unpack('P', $__astroPHP_M, $t55)[1]; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
__st64($__astroPHP_M, $t56, $t57);
$t58 = $l6 + 264; if ($t58 < 0 || $t58 + 8 > $__astroPHP_N) __oob($t58);
$t59 = $l6 + 456; $t60 = unpack('P', $__astroPHP_M, $t58)[1]; if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
__st64($__astroPHP_M, $t59, $t60);
$t61 = $l6 + 176; if ($t61 < 0 || $t61 + 8 > $__astroPHP_N) __oob($t61);
$t62 = $l6 + 480; $t63 = unpack('P', $__astroPHP_M, $t61)[1]; if ($t62 < 0 || $t62 + 8 > $__astroPHP_N) __oob($t62);
__st64($__astroPHP_M, $t62, $t63);
$t64 = $l6 + 168; if ($t64 < 0 || $t64 + 8 > $__astroPHP_N) __oob($t64);
$t65 = $l6 + 472; $t66 = unpack('P', $__astroPHP_M, $t64)[1]; if ($t65 < 0 || $t65 + 8 > $__astroPHP_N) __oob($t65);
__st64($__astroPHP_M, $t65, $t66);
f1574(($l6 + 424) & 0xFFFFFFFF, ($l6 + 456) & 0xFFFFFFFF, ($l6 + 472) & 0xFFFFFFFF);
f1576(($l6 + 456) & 0xFFFFFFFF, ($l6 + 424) & 0xFFFFFFFF);
$t67 = $l6 + 144; if ($t67 < 0 || $t67 + 8 > $__astroPHP_N) __oob($t67);
$t68 = $l6 + 480; $t69 = unpack('P', $__astroPHP_M, $t67)[1]; if ($t68 < 0 || $t68 + 8 > $__astroPHP_N) __oob($t68);
__st64($__astroPHP_M, $t68, $t69);
$t70 = $l6 + 136; if ($t70 < 0 || $t70 + 8 > $__astroPHP_N) __oob($t70);
$t71 = $l6 + 472; $t72 = unpack('P', $__astroPHP_M, $t70)[1]; if ($t71 < 0 || $t71 + 8 > $__astroPHP_N) __oob($t71);
__st64($__astroPHP_M, $t71, $t72);
f1577(($l6 + 408) & 0xFFFFFFFF, ($l6 + 456) & 0xFFFFFFFF, ($l6 + 472) & 0xFFFFFFFF);
$t73 = $l6 + 288; if ($t73 < 0 || $t73 + 8 > $__astroPHP_N) __oob($t73);
$t74 = $l6 + 464; $t75 = unpack('P', $__astroPHP_M, $t73)[1]; if ($t74 < 0 || $t74 + 8 > $__astroPHP_N) __oob($t74);
__st64($__astroPHP_M, $t74, $t75);
$t76 = $l6 + 280; if ($t76 < 0 || $t76 + 8 > $__astroPHP_N) __oob($t76);
$t77 = $l6 + 456; $t78 = unpack('P', $__astroPHP_M, $t76)[1]; if ($t77 < 0 || $t77 + 8 > $__astroPHP_N) __oob($t77);
__st64($__astroPHP_M, $t77, $t78);
$t79 = $l6 + 224; if ($t79 < 0 || $t79 + 8 > $__astroPHP_N) __oob($t79);
$t80 = $l6 + 480; $t81 = unpack('P', $__astroPHP_M, $t79)[1]; if ($t80 < 0 || $t80 + 8 > $__astroPHP_N) __oob($t80);
__st64($__astroPHP_M, $t80, $t81);
$t82 = $l6 + 216; if ($t82 < 0 || $t82 + 8 > $__astroPHP_N) __oob($t82);
$t83 = $l6 + 472; $t84 = unpack('P', $__astroPHP_M, $t82)[1]; if ($t83 < 0 || $t83 + 8 > $__astroPHP_N) __oob($t83);
__st64($__astroPHP_M, $t83, $t84);
f1574(($l6 + 424) & 0xFFFFFFFF, ($l6 + 456) & 0xFFFFFFFF, ($l6 + 472) & 0xFFFFFFFF);
f1576(($l6 + 456) & 0xFFFFFFFF, ($l6 + 424) & 0xFFFFFFFF);
$t85 = $l6 + 192; if ($t85 < 0 || $t85 + 8 > $__astroPHP_N) __oob($t85);
$t86 = $l6 + 480; $t87 = unpack('P', $__astroPHP_M, $t85)[1]; if ($t86 < 0 || $t86 + 8 > $__astroPHP_N) __oob($t86);
__st64($__astroPHP_M, $t86, $t87);
$t88 = $l6 + 184; if ($t88 < 0 || $t88 + 8 > $__astroPHP_N) __oob($t88);
$t89 = $l6 + 472; $t90 = unpack('P', $__astroPHP_M, $t88)[1]; if ($t89 < 0 || $t89 + 8 > $__astroPHP_N) __oob($t89);
__st64($__astroPHP_M, $t89, $t90);
f1577(($l6 + 424) & 0xFFFFFFFF, ($l6 + 456) & 0xFFFFFFFF, ($l6 + 472) & 0xFFFFFFFF);
f1575(($l6 + 360) & 0xFFFFFFFF, ($l6 + 408) & 0xFFFFFFFF, ($l6 + 424) & 0xFFFFFFFF);
f1578(($l6 + 440) & 0xFFFFFFFF, ($l6 + 360) & 0xFFFFFFFF, ($l6 + 328) & 0xFFFFFFFF);
$t91 = $l6 + 452; if ($t91 < 0 || $t91 + 1 > $__astroPHP_N) __oob($t91);
$l10 = ord($__astroPHP_M[$t91]);
f1512(($l6 + 472) & 0xFFFFFFFF, ($l6 + 440) & 0xFFFFFFFF, 3);
f1561(($l6 + 376) & 0xFFFFFFFF, $l10, ($l6 + 472) & 0xFFFFFFFF);
$t92 = $l6 + 336; if ($t92 < 0 || $t92 + 8 > $__astroPHP_N) __oob($t92);
$t93 = $l6 + 480; $t94 = unpack('P', $__astroPHP_M, $t92)[1]; if ($t93 < 0 || $t93 + 8 > $__astroPHP_N) __oob($t93);
__st64($__astroPHP_M, $t93, $t94);
$t95 = $l6 + 328; if ($t95 < 0 || $t95 + 8 > $__astroPHP_N) __oob($t95);
$t96 = $l6 + 472; $t97 = unpack('P', $__astroPHP_M, $t95)[1]; if ($t96 < 0 || $t96 + 8 > $__astroPHP_N) __oob($t96);
__st64($__astroPHP_M, $t96, $t97);
f1578(($l6 + 456) & 0xFFFFFFFF, ($l6 + 472) & 0xFFFFFFFF, ($l6 + 344) & 0xFFFFFFFF);
f1579(($l6 + 392) & 0xFFFFFFFF, ($l6 + 456) & 0xFFFFFFFF);
$t98 = $l6 + 352; if ($t98 < 0 || $t98 + 8 > $__astroPHP_N) __oob($t98);
$t99 = $l6 + 480; $t100 = unpack('P', $__astroPHP_M, $t98)[1]; if ($t99 < 0 || $t99 + 8 > $__astroPHP_N) __oob($t99);
__st64($__astroPHP_M, $t99, $t100);
$t101 = $l6 + 344; if ($t101 < 0 || $t101 + 8 > $__astroPHP_N) __oob($t101);
$t102 = $l6 + 472; $t103 = unpack('P', $__astroPHP_M, $t101)[1]; if ($t102 < 0 || $t102 + 8 > $__astroPHP_N) __oob($t102);
__st64($__astroPHP_M, $t102, $t103);
f1578(($l6 + 408) & 0xFFFFFFFF, ($l6 + 472) & 0xFFFFFFFF, ($l6 + 296) & 0xFFFFFFFF);
$t104 = $l6 + 384; if ($t104 < 0 || $t104 + 8 > $__astroPHP_N) __oob($t104);
$t105 = $l6 + 480; $t106 = unpack('P', $__astroPHP_M, $t104)[1]; if ($t105 < 0 || $t105 + 8 > $__astroPHP_N) __oob($t105);
__st64($__astroPHP_M, $t105, $t106);
$t107 = $l6 + 376; if ($t107 < 0 || $t107 + 8 > $__astroPHP_N) __oob($t107);
$t108 = $l6 + 472; $t109 = unpack('P', $__astroPHP_M, $t107)[1]; if ($t108 < 0 || $t108 + 8 > $__astroPHP_N) __oob($t108);
__st64($__astroPHP_M, $t108, $t109);
f1580(($l6 + 456) & 0xFFFFFFFF, ($l6 + 408) & 0xFFFFFFFF, ($l6 + 472) & 0xFFFFFFFF);
f1579(($l6 + 424) & 0xFFFFFFFF, ($l6 + 456) & 0xFFFFFFFF);
$t110 = $l6 + 324; if ($t110 < 0 || $t110 + 1 > $__astroPHP_N) __oob($t110);
$l10 = ord($__astroPHP_M[$t110]);
f1510(($l6 + 456) & 0xFFFFFFFF, ($l6 + 312) & 0xFFFFFFFF);
f1561(($l6 + 472) & 0xFFFFFFFF, $l10, ($l6 + 456) & 0xFFFFFFFF);
f1574(($l6 + 376) & 0xFFFFFFFF, ($l6 + 424) & 0xFFFFFFFF, ($l6 + 472) & 0xFFFFFFFF);
f1572(($l6 + 424) & 0xFFFFFFFF, ($l6 + 392) & 0xFFFFFFFF, ($l6 + 312) & 0xFFFFFFFF);
$t111 = $l6 + 408; if ($t111 < 0 || $t111 + 8 > $__astroPHP_N) __oob($t111);
$l18 = unpack('P', $__astroPHP_M, $t111)[1];
$t112 = 0 + 1090992; if ($t112 < 0 || $t112 + 8 > $__astroPHP_N) __oob($t112);
$l19 = unpack('P', $__astroPHP_M, $t112)[1];
$t113 = $l6 + 408; $t114 = $l19; if ($t113 < 0 || $t113 + 8 > $__astroPHP_N) __oob($t113);
__st64($__astroPHP_M, $t113, $t114);
$t115 = $l6 + 416; if ($t115 < 0 || $t115 + 8 > $__astroPHP_N) __oob($t115);
$l20 = unpack('P', $__astroPHP_M, $t115)[1];
$t116 = 0 + 1091000; if ($t116 < 0 || $t116 + 8 > $__astroPHP_N) __oob($t116);
$l21 = unpack('P', $__astroPHP_M, $t116)[1];
$t117 = $l6 + 416; $t118 = $l21; if ($t117 < 0 || $t117 + 8 > $__astroPHP_N) __oob($t117);
__st64($__astroPHP_M, $t117, $t118);
$t119 = $l6 + 464; $t120 = $l20; if ($t119 < 0 || $t119 + 8 > $__astroPHP_N) __oob($t119);
__st64($__astroPHP_M, $t119, $t120);
$t121 = $l6 + 456; $t122 = $l18; if ($t121 < 0 || $t121 + 8 > $__astroPHP_N) __oob($t121);
__st64($__astroPHP_M, $t121, $t122);
f1581(($l6 + 472) & 0xFFFFFFFF, ($l6 + 456) & 0xFFFFFFFF, ($l6 + 424) & 0xFFFFFFFF);
f1473(($l6 + 408) & 0xFFFFFFFF);
$t123 = $l6 + 480; if ($t123 < 0 || $t123 + 8 > $__astroPHP_N) __oob($t123);
$t124 = $l6 + 416; $t125 = unpack('P', $__astroPHP_M, $t123)[1]; if ($t124 < 0 || $t124 + 8 > $__astroPHP_N) __oob($t124);
__st64($__astroPHP_M, $t124, $t125);
$t126 = $l6 + 472; if ($t126 < 0 || $t126 + 8 > $__astroPHP_N) __oob($t126);
$t127 = $l6 + 408; $t128 = unpack('P', $__astroPHP_M, $t126)[1]; if ($t127 < 0 || $t127 + 8 > $__astroPHP_N) __oob($t127);
__st64($__astroPHP_M, $t127, $t128);
f1473(($l6 + 424) & 0xFFFFFFFF);
$t129 = $l6 + 392; if ($t129 < 0 || $t129 + 8 > $__astroPHP_N) __oob($t129);
$l18 = unpack('P', $__astroPHP_M, $t129)[1];
$t130 = $l6 + 392; $t131 = $l19; if ($t130 < 0 || $t130 + 8 > $__astroPHP_N) __oob($t130);
__st64($__astroPHP_M, $t130, $t131);
$t132 = $l6 + 400; if ($t132 < 0 || $t132 + 8 > $__astroPHP_N) __oob($t132);
$l19 = unpack('P', $__astroPHP_M, $t132)[1];
$t133 = $l6 + 400; $t134 = $l21; if ($t133 < 0 || $t133 + 8 > $__astroPHP_N) __oob($t133);
__st64($__astroPHP_M, $t133, $t134);
$t135 = $l6 + 464; $t136 = $l19; if ($t135 < 0 || $t135 + 8 > $__astroPHP_N) __oob($t135);
__st64($__astroPHP_M, $t135, $t136);
$t137 = $l6 + 456; $t138 = $l18; if ($t137 < 0 || $t137 + 8 > $__astroPHP_N) __oob($t137);
__st64($__astroPHP_M, $t137, $t138);
f1578(($l6 + 472) & 0xFFFFFFFF, ($l6 + 456) & 0xFFFFFFFF, ($l6 + 376) & 0xFFFFFFFF);
f1473(($l6 + 392) & 0xFFFFFFFF);
$t139 = $l6 + 480; if ($t139 < 0 || $t139 + 8 > $__astroPHP_N) __oob($t139);
$t140 = $l6 + 400; $t141 = unpack('P', $__astroPHP_M, $t139)[1]; if ($t140 < 0 || $t140 + 8 > $__astroPHP_N) __oob($t140);
__st64($__astroPHP_M, $t140, $t141);
$t142 = $l6 + 472; if ($t142 < 0 || $t142 + 8 > $__astroPHP_N) __oob($t142);
$t143 = $l6 + 392; $t144 = unpack('P', $__astroPHP_M, $t142)[1]; if ($t143 < 0 || $t143 + 8 > $__astroPHP_N) __oob($t143);
__st64($__astroPHP_M, $t143, $t144);
$t145 = $l6 + 488; $t146 = ($l6 + 312) & 0xFFFFFFFF; if ($t145 < 0 || $t145 + 4 > $__astroPHP_N) __oob($t145);
$__astroPHP_M[$t145] = chr($t146 & 255); $__astroPHP_M[$t145 + 1] = chr(($t146 >> 8) & 255); $__astroPHP_M[$t145 + 2] = chr(($t146 >> 16) & 255); $__astroPHP_M[$t145 + 3] = chr(($t146 >> 24) & 255);
$t147 = $l6 + 484; $t148 = ($l6 + 376) & 0xFFFFFFFF; if ($t147 < 0 || $t147 + 4 > $__astroPHP_N) __oob($t147);
$__astroPHP_M[$t147] = chr($t148 & 255); $__astroPHP_M[$t147 + 1] = chr(($t148 >> 8) & 255); $__astroPHP_M[$t147 + 2] = chr(($t148 >> 16) & 255); $__astroPHP_M[$t147 + 3] = chr(($t148 >> 24) & 255);
$t149 = $l6 + 480; $t150 = ($l6 + 408) & 0xFFFFFFFF; if ($t149 < 0 || $t149 + 4 > $__astroPHP_N) __oob($t149);
$__astroPHP_M[$t149] = chr($t150 & 255); $__astroPHP_M[$t149 + 1] = chr(($t150 >> 8) & 255); $__astroPHP_M[$t149 + 2] = chr(($t150 >> 16) & 255); $__astroPHP_M[$t149 + 3] = chr(($t150 >> 24) & 255);
$t151 = $l6 + 476; $t152 = ($l6 + 392) & 0xFFFFFFFF; if ($t151 < 0 || $t151 + 4 > $__astroPHP_N) __oob($t151);
$__astroPHP_M[$t151] = chr($t152 & 255); $__astroPHP_M[$t151 + 1] = chr(($t152 >> 8) & 255); $__astroPHP_M[$t151 + 2] = chr(($t152 >> 16) & 255); $__astroPHP_M[$t151 + 3] = chr(($t152 >> 24) & 255);
$t153 = $l6 + 472; $t154 = ($l6 + 296) & 0xFFFFFFFF; if ($t153 < 0 || $t153 + 4 > $__astroPHP_N) __oob($t153);
$__astroPHP_M[$t153] = chr($t154 & 255); $__astroPHP_M[$t153 + 1] = chr(($t154 >> 8) & 255); $__astroPHP_M[$t153 + 2] = chr(($t154 >> 16) & 255); $__astroPHP_M[$t153 + 3] = chr(($t154 >> 24) & 255);
$l10 = 16;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
do {
$t155 = ($l10 === 4294967292);
if ($t155) { break 1; }
$l2 = $l10 >> (2 & 31);
$l11 = ((($l6 + 472) & 0xFFFFFFFF) + $l10) & 0xFFFFFFFF;
$t156 = $l11; if ($t156 < 0 || $t156 + 4 > $__astroPHP_N) __oob($t156);
$t157 = (unpack('V', $__astroPHP_M, $t156)[1]) + 12; if ($t157 < 0 || $t157 + 1 > $__astroPHP_N) __oob($t157);
$t158 = ord($__astroPHP_M[$t157]);
if ($t158 === 0) { break 2; } elseif ($t158 === 1) { break 4; } elseif ($t158 === 2) { break 3; } else { break 2; }
} while (false);
f1473(($l6 + 408) & 0xFFFFFFFF);
f1473(($l6 + 392) & 0xFFFFFFFF);
f1473(($l6 + 376) & 0xFFFFFFFF);
f1473(($l6 + 312) & 0xFFFFFFFF);
f1473(($l6 + 296) & 0xFFFFFFFF);
break 12;
} while (false);
f1557(($l6 + 56) & 0xFFFFFFFF, __mul32($l2, $l4), $l0, $l1, 1091352);
$t159 = $l11; if ($t159 < 0 || $t159 + 4 > $__astroPHP_N) __oob($t159);
f1541(($l6 + 48) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t159)[1]);
$t160 = $l6 + 56; if ($t160 < 0 || $t160 + 4 > $__astroPHP_N) __oob($t160);
$t161 = $l6 + 60; if ($t161 < 0 || $t161 + 4 > $__astroPHP_N) __oob($t161);
$t162 = $l6 + 48; if ($t162 < 0 || $t162 + 4 > $__astroPHP_N) __oob($t162);
$t163 = $l6 + 52; if ($t163 < 0 || $t163 + 4 > $__astroPHP_N) __oob($t163);
f1564(unpack('V', $__astroPHP_M, $t160)[1], unpack('V', $__astroPHP_M, $t161)[1], unpack('V', $__astroPHP_M, $t162)[1], unpack('V', $__astroPHP_M, $t163)[1]);
break 2;
} while (false);
f1557(($l6 + 72) & 0xFFFFFFFF, __mul32($l2, $l4), $l0, $l1, 1091368);
$t164 = $l11; if ($t164 < 0 || $t164 + 4 > $__astroPHP_N) __oob($t164);
f1541(($l6 + 64) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t164)[1]);
$t165 = $l6 + 72; if ($t165 < 0 || $t165 + 4 > $__astroPHP_N) __oob($t165);
$t166 = $l6 + 76; if ($t166 < 0 || $t166 + 4 > $__astroPHP_N) __oob($t166);
$t167 = $l6 + 64; if ($t167 < 0 || $t167 + 4 > $__astroPHP_N) __oob($t167);
$t168 = $l6 + 68; if ($t168 < 0 || $t168 + 4 > $__astroPHP_N) __oob($t168);
$t169 = f1582(unpack('V', $__astroPHP_M, $t165)[1], unpack('V', $__astroPHP_M, $t166)[1], unpack('V', $__astroPHP_M, $t167)[1], unpack('V', $__astroPHP_M, $t168)[1]);
} while (false);
$l10 = ($l10 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l13 = ($l2 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l5 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t170 = ($l2 === $l13);
if ($t170) { break 8; }
f1557($l6, $l5, $l0, $l1, 1091528);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$t171 = $l2; if ($t171 < 0 || $t171 + 4 > $__astroPHP_N) __oob($t171);
$l11 = unpack('V', $__astroPHP_M, $t171)[1];
$t172 = $l6 + 4; if ($t172 < 0 || $t172 + 4 > $__astroPHP_N) __oob($t172);
$l10 = unpack('V', $__astroPHP_M, $t172)[1];
$t173 = $l6; if ($t173 < 0 || $t173 + 4 > $__astroPHP_N) __oob($t173);
$l3 = unpack('V', $__astroPHP_M, $t173)[1];
$l7 = ($l2 + 4) & 0xFFFFFFFF;
$l2 = $l7;
$t174 = ($l11 === 0);
if ($t174) { continue 1; }
f1534(($l6 + 472) & 0xFFFFFFFF, $l3, $l10, $l9, 1091576);
$t175 = $l6 + 484; if ($t175 < 0 || $t175 + 4 > $__astroPHP_N) __oob($t175);
$l8 = unpack('V', $__astroPHP_M, $t175)[1];
$t176 = $l6 + 480; if ($t176 < 0 || $t176 + 4 > $__astroPHP_N) __oob($t176);
$l14 = unpack('V', $__astroPHP_M, $t176)[1];
$t177 = $l6 + 472; if ($t177 < 0 || $t177 + 4 > $__astroPHP_N) __oob($t177);
$l10 = unpack('V', $__astroPHP_M, $t177)[1];
$t178 = $l6 + 476; if ($t178 < 0 || $t178 + 4 > $__astroPHP_N) __oob($t178);
f1506(($l6 + 472) & 0xFFFFFFFF, $l10, ($l10 + (((unpack('V', $__astroPHP_M, $t178)[1]) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, $l12, $l9);
$t179 = $l6 + 492; if ($t179 < 0 || $t179 + 4 > $__astroPHP_N) __oob($t179);
$l10 = unpack('V', $__astroPHP_M, $t179)[1];
$t180 = $l6 + 488; if ($t180 < 0 || $t180 + 4 > $__astroPHP_N) __oob($t180);
$l3 = unpack('V', $__astroPHP_M, $t180)[1];
$l2 = ($l10 - $l3) & 0xFFFFFFFF;
$l2 = (($l2 > $l10)) ? 0 : $l2;
$l10 = ($l3 << (2 & 31)) & 0xFFFFFFFF;
$t181 = $l6 + 480; if ($t181 < 0 || $t181 + 4 > $__astroPHP_N) __oob($t181);
$l3 = unpack('V', $__astroPHP_M, $t181)[1];
$t182 = $l6 + 472; if ($t182 < 0 || $t182 + 4 > $__astroPHP_N) __oob($t182);
$l4 = unpack('V', $__astroPHP_M, $t182)[1];
$l19 = $l11;
$l18 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t183 = ($l2 === 0);
if ($t183) { break 2; }
$l11 = ($l4 + $l10) & 0xFFFFFFFF;
$t184 = $l11; if ($t184 < 0 || $t184 + 4 > $__astroPHP_N) __oob($t184);
$t185 = (($l3 + $l10) & 0xFFFFFFFF); if ($t185 < 0 || $t185 + 4 > $__astroPHP_N) __oob($t185);
$l18 = __add64((__add64($l18, (unpack('V', $__astroPHP_M, $t184)[1]))), (__mul64((unpack('V', $__astroPHP_M, $t185)[1]), $l19)));
$t186 = $l11; $t187 = $l18; if ($t186 < 0 || $t186 + 4 > $__astroPHP_N) __oob($t186);
$__astroPHP_M[$t186] = chr($t187 & 255); $__astroPHP_M[$t186 + 1] = chr(($t187 >> 8) & 255); $__astroPHP_M[$t186 + 2] = chr(($t187 >> 16) & 255); $__astroPHP_M[$t186 + 3] = chr(($t187 >> 24) & 255);
$l18 = __shru64($l18, 32);
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
$l10 = ($l10 + 4) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t188 = $l6 + 472; $t189 = $l18; if ($t188 < 0 || $t188 + 4 > $__astroPHP_N) __oob($t188);
$__astroPHP_M[$t188] = chr($t189 & 255); $__astroPHP_M[$t188 + 1] = chr(($t189 >> 8) & 255); $__astroPHP_M[$t188 + 2] = chr(($t189 >> 16) & 255); $__astroPHP_M[$t188 + 3] = chr(($t189 >> 24) & 255);
$t190 = f1582($l14, $l8, ($l6 + 472) & 0xFFFFFFFF, 1);
$l10 = $t190;
$t191 = $l6 + 456; $t192 = $l10; if ($t191 < 0 || $t191 + 4 > $__astroPHP_N) __oob($t191);
$__astroPHP_M[$t191] = chr($t192 & 255); $__astroPHP_M[$t191 + 1] = chr(($t192 >> 8) & 255); $__astroPHP_M[$t191 + 2] = chr(($t192 >> 16) & 255); $__astroPHP_M[$t191 + 3] = chr(($t192 >> 24) & 255);
do {
$t193 = $l10;
if ($t193) { break 1; }
$l2 = $l7;
continue 2;
} while (false);
break;
}
f1489(0, ($l6 + 456) & 0xFFFFFFFF, 1091592, 1091596, 75, 1091636);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = $l9 >> (1 & 31);
f1534(($l6 + 472) & 0xFFFFFFFF, $l12, $l9, $l10, 1091496);
$t194 = $l6 + 484; if ($t194 < 0 || $t194 + 4 > $__astroPHP_N) __oob($t194);
$l5 = unpack('V', $__astroPHP_M, $t194)[1];
$t195 = $l6 + 480; if ($t195 < 0 || $t195 + 4 > $__astroPHP_N) __oob($t195);
$l4 = unpack('V', $__astroPHP_M, $t195)[1];
$t196 = $l6 + 472; if ($t196 < 0 || $t196 + 4 > $__astroPHP_N) __oob($t196);
$t197 = $l6 + 476; if ($t197 < 0 || $t197 + 4 > $__astroPHP_N) __oob($t197);
f1570($l0, $l1, $l2, $l3, unpack('V', $__astroPHP_M, $t196)[1], unpack('V', $__astroPHP_M, $t197)[1]);
f1557(($l6 + 96) & 0xFFFFFFFF, $l10, $l0, $l1, 1091512);
$t198 = $l6 + 100; if ($t198 < 0 || $t198 + 4 > $__astroPHP_N) __oob($t198);
$l1 = unpack('V', $__astroPHP_M, $t198)[1];
$t199 = $l6 + 96; if ($t199 < 0 || $t199 + 4 > $__astroPHP_N) __oob($t199);
$l0 = unpack('V', $__astroPHP_M, $t199)[1];
continue 2;
} while (false);
break;
}
f2958($l10, $l11, $l3, 1091272);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2958(0, $l4, 0, 1091304);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2958($l4, $l10, $l9, 1091320);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = $l3 >> (1 & 31);
f1534(($l6 + 472) & 0xFFFFFFFF, $l2, $l3, $l10, 1091384);
$t200 = $l6 + 480; if ($t200 < 0 || $t200 + 4 > $__astroPHP_N) __oob($t200);
$l4 = unpack('V', $__astroPHP_M, $t200)[1];
$t201 = $l6 + 476; if ($t201 < 0 || $t201 + 4 > $__astroPHP_N) __oob($t201);
$l5 = unpack('V', $__astroPHP_M, $t201)[1];
$t202 = $l6 + 472; if ($t202 < 0 || $t202 + 4 > $__astroPHP_N) __oob($t202);
$l7 = unpack('V', $__astroPHP_M, $t202)[1];
$t203 = $l6 + 484; if ($t203 < 0 || $t203 + 4 > $__astroPHP_N) __oob($t203);
$l2 = unpack('V', $__astroPHP_M, $t203)[1];
f1534(($l6 + 472) & 0xFFFFFFFF, $l12, $l9, $l10, 1091400);
$t204 = $l6 + 480; if ($t204 < 0 || $t204 + 4 > $__astroPHP_N) __oob($t204);
$l9 = unpack('V', $__astroPHP_M, $t204)[1];
$t205 = $l6 + 476; if ($t205 < 0 || $t205 + 4 > $__astroPHP_N) __oob($t205);
$l12 = unpack('V', $__astroPHP_M, $t205)[1];
$t206 = $l6 + 472; if ($t206 < 0 || $t206 + 4 > $__astroPHP_N) __oob($t206);
$l8 = unpack('V', $__astroPHP_M, $t206)[1];
$l11 = 0;
$t207 = $l6 + 484; if ($t207 < 0 || $t207 + 4 > $__astroPHP_N) __oob($t207);
$l14 = unpack('V', $__astroPHP_M, $t207)[1];
$l13 = ((($l2 + $l14) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
f1483(($l6 + 408) & 0xFFFFFFFF, 0, $l13);
do {
do {
$t208 = $l6 + 408; if ($t208 < 0 || $t208 + 4 > $__astroPHP_N) __oob($t208);
$t209 = ((unpack('V', $__astroPHP_M, $t208)[1]) === 4294967295);
if ($t209) { break 1; }
$t210 = $l6 + 416; if ($t210 < 0 || $t210 + 4 > $__astroPHP_N) __oob($t210);
$l11 = unpack('V', $__astroPHP_M, $t210)[1];
$t211 = $l6 + 412; if ($t211 < 0 || $t211 + 4 > $__astroPHP_N) __oob($t211);
$l15 = unpack('V', $__astroPHP_M, $t211)[1];
break 2;
} while (false);
$l15 = 4;
$t212 = $l6 + 412; if ($t212 < 0 || $t212 + 4 > $__astroPHP_N) __oob($t212);
$t213 = ((unpack('V', $__astroPHP_M, $t212)[1]) !== 1);
if ($t213) { break 1; }
$l15 = ($l6 + 416) & 0xFFFFFFFF;
$l11 = 1;
} while (false);
f1570($l15, $l11, $l4, $l2, $l9, $l14);
f1529(($l6 + 408) & 0xFFFFFFFF);
f1557(($l6 + 40) & 0xFFFFFFFF, $l10, $l0, $l1, 1091416);
$t214 = $l6 + 44; if ($t214 < 0 || $t214 + 4 > $__astroPHP_N) __oob($t214);
$l15 = unpack('V', $__astroPHP_M, $t214)[1];
$t215 = $l6 + 40; if ($t215 < 0 || $t215 + 4 > $__astroPHP_N) __oob($t215);
$l16 = unpack('V', $__astroPHP_M, $t215)[1];
do {
do {
$t216 = $l6 + 408; if ($t216 < 0 || $t216 + 4 > $__astroPHP_N) __oob($t216);
$t217 = ((unpack('V', $__astroPHP_M, $t216)[1]) === 4294967295);
if ($t217) { break 1; }
$t218 = $l6 + 416; if ($t218 < 0 || $t218 + 4 > $__astroPHP_N) __oob($t218);
$l11 = unpack('V', $__astroPHP_M, $t218)[1];
$t219 = $l6 + 412; if ($t219 < 0 || $t219 + 4 > $__astroPHP_N) __oob($t219);
$l17 = unpack('V', $__astroPHP_M, $t219)[1];
break 2;
} while (false);
$l11 = 1;
do {
$t220 = $l6 + 412; if ($t220 < 0 || $t220 + 4 > $__astroPHP_N) __oob($t220);
$t221 = ((unpack('V', $__astroPHP_M, $t220)[1]) === 1);
if ($t221) { break 1; }
$l17 = 4;
$l11 = 0;
break 2;
} while (false);
$l17 = ($l6 + 416) & 0xFFFFFFFF;
} while (false);
$t222 = f1582($l16, $l15, $l17, $l11);
f1557(($l6 + 32) & 0xFFFFFFFF, $l3 & 510, $l0, $l1, 1091432);
$t223 = $l6 + 36; if ($t223 < 0 || $t223 + 4 > $__astroPHP_N) __oob($t223);
$l3 = unpack('V', $__astroPHP_M, $t223)[1];
$t224 = $l6 + 32; if ($t224 < 0 || $t224 + 4 > $__astroPHP_N) __oob($t224);
$l15 = unpack('V', $__astroPHP_M, $t224)[1];
do {
do {
$t225 = $l6 + 408; if ($t225 < 0 || $t225 + 4 > $__astroPHP_N) __oob($t225);
$t226 = ((unpack('V', $__astroPHP_M, $t225)[1]) === 4294967295);
if ($t226) { break 1; }
$t227 = $l6 + 416; if ($t227 < 0 || $t227 + 4 > $__astroPHP_N) __oob($t227);
$l11 = unpack('V', $__astroPHP_M, $t227)[1];
$t228 = $l6 + 412; if ($t228 < 0 || $t228 + 4 > $__astroPHP_N) __oob($t228);
$l16 = unpack('V', $__astroPHP_M, $t228)[1];
break 2;
} while (false);
$l11 = 1;
do {
$t229 = $l6 + 412; if ($t229 < 0 || $t229 + 4 > $__astroPHP_N) __oob($t229);
$t230 = ((unpack('V', $__astroPHP_M, $t229)[1]) === 1);
if ($t230) { break 1; }
$l16 = 4;
$l11 = 0;
break 2;
} while (false);
$l16 = ($l6 + 416) & 0xFFFFFFFF;
} while (false);
$t231 = f1582($l15, $l3, $l16, $l11);
$t232 = $l6 + 408; if ($t232 < 0 || $t232 + 4 > $__astroPHP_N) __oob($t232);
$t233 = (((($l6 + 408) & 0xFFFFFFFF) + ((((unpack('V', $__astroPHP_M, $t232)[1]) === 4294967295)) ? 4 : 8)) & 0xFFFFFFFF); $t234 = 0; if ($t233 < 0 || $t233 + 4 > $__astroPHP_N) __oob($t233);
$__astroPHP_M[$t233] = chr($t234 & 255); $__astroPHP_M[$t233 + 1] = chr(($t234 >> 8) & 255); $__astroPHP_M[$t233 + 2] = chr(($t234 >> 16) & 255); $__astroPHP_M[$t233 + 3] = chr(($t234 >> 24) & 255);
f1524(($l6 + 408) & 0xFFFFFFFF, $l13);
$l11 = ((($l6 + 408) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$t235 = $l6 + 412; if ($t235 < 0 || $t235 + 4 > $__astroPHP_N) __oob($t235);
$l3 = unpack('V', $__astroPHP_M, $t235)[1];
$t236 = $l6 + 408; if ($t236 < 0 || $t236 + 4 > $__astroPHP_N) __oob($t236);
$l15 = (int)(((unpack('V', $__astroPHP_M, $t236)[1]) === 4294967295));
$t237 = $l6 + 416; if ($t237 < 0 || $t237 + 4 > $__astroPHP_N) __oob($t237);
f1570(($l15) ? (($l3 & 1) ? $l11 : 4) : $l3, ($l15) ? $l3 : (unpack('V', $__astroPHP_M, $t237)[1]), $l7, $l5, $l8, $l12);
f1529(($l6 + 408) & 0xFFFFFFFF);
$t238 = $l6 + 412; if ($t238 < 0 || $t238 + 4 > $__astroPHP_N) __oob($t238);
$l3 = unpack('V', $__astroPHP_M, $t238)[1];
$t239 = $l6 + 408; if ($t239 < 0 || $t239 + 4 > $__astroPHP_N) __oob($t239);
$l15 = (int)(((unpack('V', $__astroPHP_M, $t239)[1]) === 4294967295));
$t240 = $l6 + 416; if ($t240 < 0 || $t240 + 4 > $__astroPHP_N) __oob($t240);
$t241 = f1582($l0, $l1, ($l15) ? (($l3 & 1) ? $l11 : 4) : $l3, ($l15) ? $l3 : (unpack('V', $__astroPHP_M, $t240)[1]));
f1557(($l6 + 24) & 0xFFFFFFFF, $l10, $l0, $l1, 1091448);
$t242 = $l6 + 24; if ($t242 < 0 || $t242 + 4 > $__astroPHP_N) __oob($t242);
$t243 = $l6 + 28; if ($t243 < 0 || $t243 + 4 > $__astroPHP_N) __oob($t243);
$t244 = $l6 + 412; if ($t244 < 0 || $t244 + 4 > $__astroPHP_N) __oob($t244);
$l3 = unpack('V', $__astroPHP_M, $t244)[1];
$t245 = $l6 + 408; if ($t245 < 0 || $t245 + 4 > $__astroPHP_N) __oob($t245);
$l15 = (int)(((unpack('V', $__astroPHP_M, $t245)[1]) === 4294967295));
$t246 = $l6 + 416; if ($t246 < 0 || $t246 + 4 > $__astroPHP_N) __oob($t246);
$t247 = f1582(unpack('V', $__astroPHP_M, $t242)[1], unpack('V', $__astroPHP_M, $t243)[1], ($l15) ? (($l3 & 1) ? $l11 : 4) : $l3, ($l15) ? $l3 : (unpack('V', $__astroPHP_M, $t246)[1]));
f1583(($l6 + 472) & 0xFFFFFFFF, $l4, $l2, $l7, $l5);
$t248 = $l6 + 472; if ($t248 < 0 || $t248 + 1 > $__astroPHP_N) __oob($t248);
$l2 = ord($__astroPHP_M[$t248]);
$t249 = $l6 + 484; if ($t249 < 0 || $t249 + 4 > $__astroPHP_N) __oob($t249);
$t250 = $l6 + 432; $t251 = unpack('V', $__astroPHP_M, $t249)[1]; if ($t250 < 0 || $t250 + 4 > $__astroPHP_N) __oob($t250);
$__astroPHP_M[$t250] = chr($t251 & 255); $__astroPHP_M[$t250 + 1] = chr(($t251 >> 8) & 255); $__astroPHP_M[$t250 + 2] = chr(($t251 >> 16) & 255); $__astroPHP_M[$t250 + 3] = chr(($t251 >> 24) & 255);
$t252 = $l6 + 476; if ($t252 < 0 || $t252 + 8 > $__astroPHP_N) __oob($t252);
$t253 = $l6 + 424; $t254 = unpack('P', $__astroPHP_M, $t252)[1]; if ($t253 < 0 || $t253 + 8 > $__astroPHP_N) __oob($t253);
__st64($__astroPHP_M, $t253, $t254);
f1583(($l6 + 472) & 0xFFFFFFFF, $l9, $l14, $l8, $l12);
$t255 = $l6 + 472; if ($t255 < 0 || $t255 + 1 > $__astroPHP_N) __oob($t255);
$l3 = ord($__astroPHP_M[$t255]);
$t256 = $l6 + 484; if ($t256 < 0 || $t256 + 4 > $__astroPHP_N) __oob($t256);
$t257 = $l6 + 464; $t258 = unpack('V', $__astroPHP_M, $t256)[1]; if ($t257 < 0 || $t257 + 4 > $__astroPHP_N) __oob($t257);
$__astroPHP_M[$t257] = chr($t258 & 255); $__astroPHP_M[$t257 + 1] = chr(($t258 >> 8) & 255); $__astroPHP_M[$t257 + 2] = chr(($t258 >> 16) & 255); $__astroPHP_M[$t257 + 3] = chr(($t258 >> 24) & 255);
$t259 = $l6 + 476; if ($t259 < 0 || $t259 + 8 > $__astroPHP_N) __oob($t259);
$t260 = $l6 + 456; $t261 = unpack('P', $__astroPHP_M, $t259)[1]; if ($t260 < 0 || $t260 + 8 > $__astroPHP_N) __oob($t260);
__st64($__astroPHP_M, $t260, $t261);
do {
do {
do {
$t262 = f1584($l2, $l3);
$t263 = $t262 & 255;
if ($t263 === 0) { break 1; } elseif ($t263 === 1) { break 3; } elseif ($t263 === 2) { break 2; } else { break 1; }
} while (false);
f1557(($l6 + 8) & 0xFFFFFFFF, $l10, $l0, $l1, 1091464);
do {
do {
$t264 = $l6 + 424; if ($t264 < 0 || $t264 + 4 > $__astroPHP_N) __oob($t264);
$t265 = ((unpack('V', $__astroPHP_M, $t264)[1]) === 4294967295);
if ($t265) { break 1; }
$t266 = $l6 + 432; if ($t266 < 0 || $t266 + 4 > $__astroPHP_N) __oob($t266);
$l10 = unpack('V', $__astroPHP_M, $t266)[1];
$t267 = $l6 + 428; if ($t267 < 0 || $t267 + 4 > $__astroPHP_N) __oob($t267);
$l11 = unpack('V', $__astroPHP_M, $t267)[1];
break 2;
} while (false);
$l10 = 1;
do {
$t268 = $l6 + 428; if ($t268 < 0 || $t268 + 4 > $__astroPHP_N) __oob($t268);
$t269 = ((unpack('V', $__astroPHP_M, $t268)[1]) === 1);
if ($t269) { break 1; }
$l11 = 4;
$l10 = 0;
break 2;
} while (false);
$l11 = ($l6 + 432) & 0xFFFFFFFF;
} while (false);
$t270 = $l6 + 12; if ($t270 < 0 || $t270 + 4 > $__astroPHP_N) __oob($t270);
$l3 = unpack('V', $__astroPHP_M, $t270)[1];
$t271 = $l6 + 8; if ($t271 < 0 || $t271 + 4 > $__astroPHP_N) __oob($t271);
$l4 = unpack('V', $__astroPHP_M, $t271)[1];
do {
do {
$t272 = $l6 + 456; if ($t272 < 0 || $t272 + 4 > $__astroPHP_N) __oob($t272);
$t273 = ((unpack('V', $__astroPHP_M, $t272)[1]) === 4294967295);
if ($t273) { break 1; }
$t274 = $l6 + 464; if ($t274 < 0 || $t274 + 4 > $__astroPHP_N) __oob($t274);
$l2 = unpack('V', $__astroPHP_M, $t274)[1];
$t275 = $l6 + 460; if ($t275 < 0 || $t275 + 4 > $__astroPHP_N) __oob($t275);
$l9 = unpack('V', $__astroPHP_M, $t275)[1];
break 2;
} while (false);
$l2 = 1;
do {
$t276 = $l6 + 460; if ($t276 < 0 || $t276 + 4 > $__astroPHP_N) __oob($t276);
$t277 = ((unpack('V', $__astroPHP_M, $t276)[1]) === 1);
if ($t277) { break 1; }
$l9 = 4;
$l2 = 0;
break 2;
} while (false);
$l9 = ($l6 + 464) & 0xFFFFFFFF;
} while (false);
f1570($l4, $l3, $l11, $l10, $l9, $l2);
break 2;
} while (false);
$t278 = $l6 + 408; if ($t278 < 0 || $t278 + 4 > $__astroPHP_N) __oob($t278);
$t279 = (((($l6 + 408) & 0xFFFFFFFF) + ((((unpack('V', $__astroPHP_M, $t278)[1]) === 4294967295)) ? 4 : 8)) & 0xFFFFFFFF); $t280 = 0; if ($t279 < 0 || $t279 + 4 > $__astroPHP_N) __oob($t279);
$__astroPHP_M[$t279] = chr($t280 & 255); $__astroPHP_M[$t279 + 1] = chr(($t280 >> 8) & 255); $__astroPHP_M[$t279 + 2] = chr(($t280 >> 16) & 255); $__astroPHP_M[$t279 + 3] = chr(($t280 >> 24) & 255);
f1524(($l6 + 408) & 0xFFFFFFFF, $l13);
$t281 = $l6 + 412; if ($t281 < 0 || $t281 + 4 > $__astroPHP_N) __oob($t281);
$l2 = unpack('V', $__astroPHP_M, $t281)[1];
$l9 = ($l2 & 1) ? $l11 : 4;
$t282 = $l6 + 408; if ($t282 < 0 || $t282 + 4 > $__astroPHP_N) __oob($t282);
$l3 = (int)(((unpack('V', $__astroPHP_M, $t282)[1]) === 4294967295));
$t283 = $l6 + 416; if ($t283 < 0 || $t283 + 4 > $__astroPHP_N) __oob($t283);
$l5 = unpack('V', $__astroPHP_M, $t283)[1];
do {
do {
$t284 = $l6 + 424; if ($t284 < 0 || $t284 + 4 > $__astroPHP_N) __oob($t284);
$t285 = ((unpack('V', $__astroPHP_M, $t284)[1]) === 4294967295);
if ($t285) { break 1; }
$t286 = $l6 + 432; if ($t286 < 0 || $t286 + 4 > $__astroPHP_N) __oob($t286);
$l4 = unpack('V', $__astroPHP_M, $t286)[1];
$t287 = $l6 + 428; if ($t287 < 0 || $t287 + 4 > $__astroPHP_N) __oob($t287);
$l7 = unpack('V', $__astroPHP_M, $t287)[1];
break 2;
} while (false);
$l4 = 1;
do {
$t288 = $l6 + 428; if ($t288 < 0 || $t288 + 4 > $__astroPHP_N) __oob($t288);
$t289 = ((unpack('V', $__astroPHP_M, $t288)[1]) === 1);
if ($t289) { break 1; }
$l7 = 4;
$l4 = 0;
break 2;
} while (false);
$l7 = ($l6 + 432) & 0xFFFFFFFF;
} while (false);
$l9 = ($l3) ? $l9 : $l2;
$l3 = ($l3) ? $l2 : $l5;
do {
do {
$t290 = $l6 + 456; if ($t290 < 0 || $t290 + 4 > $__astroPHP_N) __oob($t290);
$t291 = ((unpack('V', $__astroPHP_M, $t290)[1]) === 4294967295);
if ($t291) { break 1; }
$t292 = $l6 + 464; if ($t292 < 0 || $t292 + 4 > $__astroPHP_N) __oob($t292);
$l2 = unpack('V', $__astroPHP_M, $t292)[1];
$t293 = $l6 + 460; if ($t293 < 0 || $t293 + 4 > $__astroPHP_N) __oob($t293);
$l5 = unpack('V', $__astroPHP_M, $t293)[1];
break 2;
} while (false);
$l2 = 1;
do {
$t294 = $l6 + 460; if ($t294 < 0 || $t294 + 4 > $__astroPHP_N) __oob($t294);
$t295 = ((unpack('V', $__astroPHP_M, $t294)[1]) === 1);
if ($t295) { break 1; }
$l5 = 4;
$l2 = 0;
break 2;
} while (false);
$l5 = ($l6 + 464) & 0xFFFFFFFF;
} while (false);
f1570($l9, $l3, $l7, $l4, $l5, $l2);
f1529(($l6 + 408) & 0xFFFFFFFF);
f1557(($l6 + 16) & 0xFFFFFFFF, $l10, $l0, $l1, 1091480);
$t296 = $l6 + 16; if ($t296 < 0 || $t296 + 4 > $__astroPHP_N) __oob($t296);
$t297 = $l6 + 20; if ($t297 < 0 || $t297 + 4 > $__astroPHP_N) __oob($t297);
$t298 = $l6 + 412; if ($t298 < 0 || $t298 + 4 > $__astroPHP_N) __oob($t298);
$l10 = unpack('V', $__astroPHP_M, $t298)[1];
$t299 = $l6 + 408; if ($t299 < 0 || $t299 + 4 > $__astroPHP_N) __oob($t299);
$l2 = (int)(((unpack('V', $__astroPHP_M, $t299)[1]) === 4294967295));
$t300 = $l6 + 416; if ($t300 < 0 || $t300 + 4 > $__astroPHP_N) __oob($t300);
f1564(unpack('V', $__astroPHP_M, $t296)[1], unpack('V', $__astroPHP_M, $t297)[1], ($l2) ? (($l10 & 1) ? $l11 : 4) : $l10, ($l2) ? $l10 : (unpack('V', $__astroPHP_M, $t300)[1]));
} while (false);
f1473(($l6 + 456) & 0xFFFFFFFF);
f1473(($l6 + 424) & 0xFFFFFFFF);
f1473(($l6 + 408) & 0xFFFFFFFF);
} while (false);
$__astroPHP_G0 = ($l6 + 496) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1571($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l4 = ord($__astroPHP_M[$t0]);
$t1 = ($l4 !== 1);
if ($t1) { break 1; }
f1604($l0, $l1);
break 2;
} while (false);
do {
do {
do {
do {
do {
$t2 = $l1 + 12; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l5 = ord($__astroPHP_M[$t2]);
$t3 = $l5;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 5; } elseif ($t3 === 2) { break 2; } else { break 1; }
} while (false);
$t4 = ($l4 === 0);
if ($t4) { break 2; }
break 3;
} while (false);
$t5 = ($l4 === 0);
if ($t5) { break 2; }
} while (false);
f1605(($l3 + 4) & 0xFFFFFFFF, $l1, $l2);
f1561($l0, $l5, ($l3 + 4) & 0xFFFFFFFF);
break 3;
} while (false);
do {
do {
do {
$t6 = f1592($l1, $l2);
$t7 = $t6 & 255;
if ($t7 === 0) { break 2; } elseif ($t7 === 1) { break 3; } else { break 1; }
} while (false);
f1606(($l3 + 4) & 0xFFFFFFFF, $l2, $l1);
f1561($l0, $l4, ($l3 + 4) & 0xFFFFFFFF);
break 4;
} while (false);
$t8 = 0 + 1091000; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$t9 = $l0 + 8; $t10 = unpack('P', $__astroPHP_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
__st64($__astroPHP_M, $t9, $t10);
$t11 = 0 + 1090992; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$t12 = $l0; $t13 = unpack('P', $__astroPHP_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
break 3;
} while (false);
f1606(($l3 + 4) & 0xFFFFFFFF, $l1, $l2);
f1561($l0, $l5, ($l3 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
f1604($l0, $l2);
} while (false);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1572($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l4 = ord($__astroPHP_M[$t0]);
$t1 = ($l4 !== 1);
if ($t1) { break 1; }
f1604($l0, $l1);
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
$t2 = $l1 + 12; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l5 = ord($__astroPHP_M[$t2]);
$t3 = $l5;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 8; } elseif ($t3 === 2) { break 2; } else { break 1; }
} while (false);
$t4 = ($l4 === 0);
if ($t4) { break 2; }
break 3;
} while (false);
$t5 = ($l4 === 0);
if ($t5) { break 2; }
} while (false);
$t6 = f1592($l1, $l2);
$t7 = $t6 & 255;
if ($t7 === 0) { break 3; } elseif ($t7 === 1) { break 4; } else { break 2; }
} while (false);
f1605($l3, $l1, $l2);
f1561($l0, $l5, $l3);
break 5;
} while (false);
f1606($l3, $l2, $l1);
f1561($l0, (2 - $l5) & 0xFFFFFFFF, $l3);
break 4;
} while (false);
$t8 = 0 + 1091000; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$t9 = $l0 + 8; $t10 = unpack('P', $__astroPHP_M, $t8)[1]; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
__st64($__astroPHP_M, $t9, $t10);
$t11 = 0 + 1090992; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$t12 = $l0; $t13 = unpack('P', $__astroPHP_M, $t11)[1]; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
__st64($__astroPHP_M, $t12, $t13);
break 3;
} while (false);
f1606($l3, $l1, $l2);
f1561($l0, $l5, $l3);
break 2;
} while (false);
f1604($l3, $l2);
$t14 = $l3; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
$t15 = $l0; $t16 = unpack('P', $__astroPHP_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
__st64($__astroPHP_M, $t15, $t16);
$t17 = $l3 + 12; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$t18 = $l3 + 12; $t19 = (2 - (ord($__astroPHP_M[$t17]))) & 0xFFFFFFFF; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255);
$t20 = $l3 + 8; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$t21 = $l0 + 8; $t22 = unpack('P', $__astroPHP_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
__st64($__astroPHP_M, $t21, $t22);
} while (false);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1573($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l1 + 12; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = $l2 + 12; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = f1584(ord($__astroPHP_M[$t0]), ord($__astroPHP_M[$t1]));
$l4 = $t2;
f1509(($l3 + 4) & 0xFFFFFFFF, $l1, $l2);
f1561($l0, $l4 & 255, ($l3 + 4) & 0xFFFFFFFF);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1574($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l4 = ord($__astroPHP_M[$t0]);
$t1 = ($l4 !== 1);
if ($t1) { break 1; }
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$t3 = $l0 + 8; $t4 = unpack('P', $__astroPHP_M, $t2)[1]; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
__st64($__astroPHP_M, $t3, $t4);
$t5 = $l1; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$t6 = $l0; $t7 = unpack('P', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
__st64($__astroPHP_M, $t6, $t7);
f1473($l2);
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
$t8 = $l1 + 12; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$l5 = ord($__astroPHP_M[$t8]);
$t9 = $l5;
if ($t9 === 0) { break 2; } elseif ($t9 === 1) { break 1; } elseif ($t9 === 2) { break 3; } else { break 2; }
} while (false);
$t10 = $l2 + 8; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$t11 = $l0 + 8; $t12 = unpack('P', $__astroPHP_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
__st64($__astroPHP_M, $t11, $t12);
$t13 = $l2; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$t14 = $l0; $t15 = unpack('P', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
break 5;
} while (false);
$t16 = ($l4 === 0);
if ($t16) { break 2; }
break 3;
} while (false);
$t17 = ($l4 === 0);
if ($t17) { break 2; }
} while (false);
$t18 = $l1 + 8; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l3 + 24; $t20 = unpack('V', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l1; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$t22 = $l3 + 16; $t23 = unpack('P', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
$t24 = $l2 + 8; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = $l3 + 40; $t26 = unpack('V', $__astroPHP_M, $t24)[1]; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l2; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
$t28 = $l3 + 32; $t29 = unpack('P', $__astroPHP_M, $t27)[1]; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
__st64($__astroPHP_M, $t28, $t29);
f1511(($l3 + 4) & 0xFFFFFFFF, ($l3 + 16) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF);
f1561($l0, $l5, ($l3 + 4) & 0xFFFFFFFF);
break 3;
} while (false);
do {
do {
do {
$t30 = f1592($l1, $l2);
$t31 = $t30 & 255;
if ($t31 === 0) { break 2; } elseif ($t31 === 1) { break 3; } else { break 1; }
} while (false);
$t32 = $l2 + 8; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = $l3 + 24; $t34 = unpack('V', $__astroPHP_M, $t32)[1]; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l2; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
$t36 = $l3 + 16; $t37 = unpack('P', $__astroPHP_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
__st64($__astroPHP_M, $t36, $t37);
$t38 = $l1 + 8; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = $l3 + 40; $t40 = unpack('V', $__astroPHP_M, $t38)[1]; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l1; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
$t42 = $l3 + 32; $t43 = unpack('P', $__astroPHP_M, $t41)[1]; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
__st64($__astroPHP_M, $t42, $t43);
f1556(($l3 + 4) & 0xFFFFFFFF, ($l3 + 16) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF);
f1561($l0, $l4, ($l3 + 4) & 0xFFFFFFFF);
break 4;
} while (false);
$t44 = 0 + 1091000; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
$t45 = $l0 + 8; $t46 = unpack('P', $__astroPHP_M, $t44)[1]; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
__st64($__astroPHP_M, $t45, $t46);
$t47 = 0 + 1090992; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
$t48 = $l0; $t49 = unpack('P', $__astroPHP_M, $t47)[1]; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
__st64($__astroPHP_M, $t48, $t49);
f1473($l2);
break 2;
} while (false);
$t50 = $l1 + 8; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$t51 = $l3 + 24; $t52 = unpack('V', $__astroPHP_M, $t50)[1]; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroPHP_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroPHP_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l1; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
$t54 = $l3 + 16; $t55 = unpack('P', $__astroPHP_M, $t53)[1]; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
__st64($__astroPHP_M, $t54, $t55);
$t56 = $l2 + 8; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$t57 = $l3 + 40; $t58 = unpack('V', $__astroPHP_M, $t56)[1]; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l2; if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
$t60 = $l3 + 32; $t61 = unpack('P', $__astroPHP_M, $t59)[1]; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
__st64($__astroPHP_M, $t60, $t61);
f1556(($l3 + 4) & 0xFFFFFFFF, ($l3 + 16) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF);
f1561($l0, $l5, ($l3 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
f1473($l1);
} while (false);
$__astroPHP_G0 = ($l3 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1575($l0, $l1, $l2) {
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
$l3 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l3 + 8; $t2 = unpack('V', $__astroPHP_M, $t0)[1]; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l1; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$l10 = unpack('P', $__astroPHP_M, $t3)[1];
$t4 = $l3; $t5 = $l10; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
__st64($__astroPHP_M, $t4, $t5);
$t6 = $l2 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = $l3 + 24; $t8 = unpack('V', $__astroPHP_M, $t6)[1]; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l2; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l3 + 16; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
do {
do {
$t12 = ((($l10 & 0xFFFFFFFF)) === 4294967295);
if ($t12) { break 1; }
$t13 = $l3 + 8; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l4 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = $l3 + 4; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l5 = unpack('V', $__astroPHP_M, $t14)[1];
break 2;
} while (false);
$l4 = 1;
do {
$t15 = $l3 + 4; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = ((unpack('V', $__astroPHP_M, $t15)[1]) === 1);
if ($t16) { break 1; }
$l5 = 4;
$l4 = 0;
break 2;
} while (false);
$l5 = ($l3 + 8) & 0xFFFFFFFF;
} while (false);
$t17 = $l1 + 12; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$l6 = ord($__astroPHP_M[$t17]);
$t18 = $l2 + 12; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$l7 = ord($__astroPHP_M[$t18]);
do {
do {
do {
do {
do {
do {
$t19 = $l3 + 16; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = ((unpack('V', $__astroPHP_M, $t19)[1]) === 4294967295);
if ($t20) { break 1; }
$t21 = $l3 + 24; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l8 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = $l3 + 20; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l9 = unpack('V', $__astroPHP_M, $t22)[1];
break 2;
} while (false);
$l8 = 1;
$t23 = $l3 + 20; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = ((unpack('V', $__astroPHP_M, $t23)[1]) !== 1);
if ($t24) { break 2; }
$l9 = ($l3 + 24) & 0xFFFFFFFF;
} while (false);
$t25 = ($l4 === 0);
if ($t25) { break 1; }
$t26 = $l8;
if ($t26) { break 2; }
} while (false);
$t27 = 0 + 1090856; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = $l3 + 40; $t29 = unpack('V', $__astroPHP_M, $t27)[1]; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = 0 + 1090848; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
$t31 = $l3 + 32; $t32 = unpack('P', $__astroPHP_M, $t30)[1]; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
__st64($__astroPHP_M, $t31, $t32);
break 2;
} while (false);
do {
$t33 = ($l8 === 1);
if ($t33) { break 1; }
do {
$t34 = ($l4 !== 1);
if ($t34) { break 1; }
$t35 = $l5; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l4 = unpack('V', $__astroPHP_M, $t35)[1];
$t36 = $l2 + 8; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = $l3 + 56; $t38 = unpack('V', $__astroPHP_M, $t36)[1]; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l2; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
$t40 = $l3 + 48; $t41 = unpack('P', $__astroPHP_M, $t39)[1]; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
__st64($__astroPHP_M, $t40, $t41);
f1516(($l3 + 48) & 0xFFFFFFFF, $l4);
$t42 = $l3 + 56; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = $l3 + 40; $t44 = unpack('V', $__astroPHP_M, $t42)[1]; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l3 + 48; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
$t46 = $l3 + 32; $t47 = unpack('P', $__astroPHP_M, $t45)[1]; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
__st64($__astroPHP_M, $t46, $t47);
break 4;
} while (false);
f1554(($l3 + 32) & 0xFFFFFFFF, $l5, $l4, $l9, $l8);
break 2;
} while (false);
$t48 = $l9; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l4 = unpack('V', $__astroPHP_M, $t48)[1];
$t49 = $l1 + 8; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$t50 = $l3 + 56; $t51 = unpack('V', $__astroPHP_M, $t49)[1]; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l1; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
$t53 = $l3 + 48; $t54 = unpack('P', $__astroPHP_M, $t52)[1]; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
__st64($__astroPHP_M, $t53, $t54);
f1516(($l3 + 48) & 0xFFFFFFFF, $l4);
$t55 = $l3 + 56; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$t56 = $l3 + 40; $t57 = unpack('V', $__astroPHP_M, $t55)[1]; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l3 + 48; if ($t58 < 0 || $t58 + 8 > $__astroPHP_N) __oob($t58);
$t59 = $l3 + 32; $t60 = unpack('P', $__astroPHP_M, $t58)[1]; if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
__st64($__astroPHP_M, $t59, $t60);
$l1 = $l2;
break 2;
} while (false);
f1473($l2);
} while (false);
f1473($l1);
$t61 = f1584($l6, $l7);
f1561($l0, $t61 & 255, ($l3 + 32) & 0xFFFFFFFF);
$__astroPHP_G0 = ($l3 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

