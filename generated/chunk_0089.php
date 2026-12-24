<?php
namespace AstroPHP\Internal\Generated;
function f2635($l0, $l1, $l2, $l3, $l4) {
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
f2636(($l5 + 48) & 0xFFFFFFFF, $l7, 8, (($l3 > $l2)) ? $l3 : $l2, $l4);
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
$t21 = $l5 + 24; $t22 = 34359738376; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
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
$l2 = (($l3 ^ 4294967295) << (3 & 31)) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t28 = ($l14 !== 0);
if ($t28) { break 2; }
$l2 = ($l2 + 4294967232) & 0xFFFFFFFF;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$t29 = $l4; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
$l14 = ((unpack('P', $__astroPHP_M, $t29)[1]) ^ -1) & -9187201950435737472;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = ((__ctz64($l14)) & 0xFFFFFFFF);
$t30 = f2637(($l5 + 16) & 0xFFFFFFFF, $l1, (($l12 >> (3 & 31)) + $l3) & 0xFFFFFFFF);
$l15 = $t30;
$t31 = f2638($l11, $l15);
$l7 = $t31;
$l13 = ((__shru64($l15, 25)) & 0xFFFFFFFF);
$t32 = (($l10 + $l7) & 0xFFFFFFFF); $t33 = $l13; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255);
$t34 = (((($l10 + ($l9 & (($l7 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t35 = $l13; if ($t34 < 0 || $t34 + 1 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255);
$t36 = $l1; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = (((((unpack('V', $__astroPHP_M, $t36)[1]) - ($l12 & 120)) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF); if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
$t38 = (($l10 + ((($l7 ^ 4294967295) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t39 = unpack('P', $__astroPHP_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
__st64($__astroPHP_M, $t38, $t39);
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l14 = (__add64($l14, -1)) & $l14;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t40 = $l1 + 12; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l3 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = $l5 + 44; $t42 = $l3; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l5 + 40; $t44 = ($l8 - $l3) & 0xFFFFFFFF; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
f454($l1, $l11);
f2639(($l5 + 20) & 0xFFFFFFFF);
break 2;
} while (false);
f2640($l1, ($l5 + 16) & 0xFFFFFFFF, 1102500, 8);
} while (false);
$l9 = 4294967295;
break 2;
} while (false);
f2933($l5, $l4);
$t45 = $l5 + 4; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l8 = unpack('V', $__astroPHP_M, $t45)[1];
$t46 = $l5; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l9 = unpack('V', $__astroPHP_M, $t46)[1];
} while (false);
$t47 = $l0 + 4; $t48 = $l8; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l0; $t50 = $l9; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$__astroPHP_G0 = ($l5 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2636($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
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
f2647(($l5 + 16) & 0xFFFFFFFF, $l5, $l2, 8, $l3, $l4);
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
$l6 = unpack('V', $__astroPHP_M, $t12)[1];
do {
$l7 = ($l3 + 9) & 0xFFFFFFFF;
$t13 = ($l7 === 0);
if ($t13) { break 1; }
__fill($__astroPHP_M, $l2, 255, $l7);
} while (false);
$t14 = $l0 + 12; $t15 = $l6; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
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

function f2637($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = (unpack('V', $__astroPHP_M, $t0)[1]); if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = f2668(unpack('V', $__astroPHP_M, $t1)[1], ((((unpack('V', $__astroPHP_M, $t2)[1]) - (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF);
return $t3;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2638($l0, $l1) {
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

function f2639($l0) {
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

function f2640($l0, $l1, $l2, $l3) {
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
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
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
$l8 = $l3 & 1;
$l9 = $l3 & 12;
$l10 = $l3 >> (2 & 31);
$l11 = $l3 & 3;
$t8 = $l2 + 20; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l12 = unpack('V', $__astroPHP_M, $t8)[1];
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
$l13 = ($l6 + (__mul32($l3, ($l7 ^ 4294967295)))) & 0xFFFFFFFF;
$l14 = ($l13 + $l9) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
global $__astroPHP_T;
$t13 = ($__astroPHP_T[$l12])($l1, $l0, $l7);
$l19 = $t13;
$t14 = f2638($l0, $l19);
$l2 = $t14;
$t15 = $l0 + 4; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l6 = unpack('V', $__astroPHP_M, $t15)[1];
$l15 = ($l19 & 0xFFFFFFFF);
$l16 = $l6 & $l15;
$t16 = ((((($l7 - $l16) & 0xFFFFFFFF) ^ (($l2 - $l16) & 0xFFFFFFFF)) & $l6) < 8);
if ($t16) { break 3; }
$t17 = $l0; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l16 = unpack('V', $__astroPHP_M, $t17)[1];
$l17 = ($l16 + $l2) & 0xFFFFFFFF;
$t18 = $l17; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$l18 = ord($__astroPHP_M[$t18]);
$l15 = $l15 >> (25 & 31);
$t19 = $l17; $t20 = $l15; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255);
$t21 = $l0; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = (((((unpack('V', $__astroPHP_M, $t21)[1]) + ((($l2 + 4294967288) & 0xFFFFFFFF) & $l6)) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t23 = $l15; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255);
$l6 = ($l16 + (__mul32($l3, ($l2 ^ 4294967295)))) & 0xFFFFFFFF;
do {
$t24 = ($l18 !== 255);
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
__copy($__astroPHP_M, $l6, $l13, $l3);
continue 5;
} while (false);
f2834($l13, $l6, $l10);
$t33 = ($l11 === 0);
if ($t33) { continue 1; }
$l2 = ($l6 + $l9) & 0xFFFFFFFF;
$l6 = 0;
do {
$t34 = ($l11 === 1);
if ($t34) { break 1; }
$t35 = $l14; if ($t35 < 0 || $t35 + 2 > $__astroPHP_N) __oob($t35);
$l6 = (ord($__astroPHP_M[$t35]) | (ord($__astroPHP_M[$t35 + 1]) << 8));
$t36 = $l2; if ($t36 < 0 || $t36 + 2 > $__astroPHP_N) __oob($t36);
$t37 = $l14; $t38 = (ord($__astroPHP_M[$t36]) | (ord($__astroPHP_M[$t36 + 1]) << 8)); if ($t37 < 0 || $t37 + 2 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255);
$t39 = $l2; $t40 = $l6; if ($t39 < 0 || $t39 + 2 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255);
$l6 = 2;
$t41 = ($l8 === 0);
if ($t41) { continue 2; }
} while (false);
$l15 = ($l14 + $l6) & 0xFFFFFFFF;
$t42 = $l15; if ($t42 < 0 || $t42 + 1 > $__astroPHP_N) __oob($t42);
$l16 = ord($__astroPHP_M[$t42]);
$l6 = ($l2 + $l6) & 0xFFFFFFFF;
$t43 = $l6; if ($t43 < 0 || $t43 + 1 > $__astroPHP_N) __oob($t43);
$t44 = $l15; $t45 = ord($__astroPHP_M[$t43]); if ($t44 < 0 || $t44 + 1 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255);
$t46 = $l6; $t47 = $l16; if ($t46 < 0 || $t46 + 1 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t48 = $l0 + 4; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l7 = unpack('V', $__astroPHP_M, $t48)[1];
$t49 = $l0 + 12; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$t50 = $l0 + 8; $t51 = (((($l7 < 8)) ? $l7 : (__mul32(((($l7 + 1) & 0xFFFFFFFF) >> (3 & 31)), 7))) - (unpack('V', $__astroPHP_M, $t49)[1])) & 0xFFFFFFFF; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
return;
} while (false);
$t52 = $l0; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l2 = $l15 >> (25 & 31);
$t53 = (((unpack('V', $__astroPHP_M, $t52)[1]) + $l7) & 0xFFFFFFFF); $t54 = $l2; if ($t53 < 0 || $t53 + 1 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255);
$t55 = $l0; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$t56 = (((((unpack('V', $__astroPHP_M, $t55)[1]) + ($l6 & (($l7 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t57 = $l2; if ($t56 < 0 || $t56 + 1 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t58 = $l7; if ($t58 < 0 || $t58 + 8 > $__astroPHP_N) __oob($t58);
$l19 = unpack('P', $__astroPHP_M, $t58)[1];
$t59 = $l7; $t60 = __add64(((__shru64(($l19 ^ -1), 7)) & 72340172838076673), ($l19 | 9187201950435737471)); if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
__st64($__astroPHP_M, $t59, $t60);
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$l5 = ($l5 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2641($l0, $l1, $l2) {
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
f2635(($l3 + 8) & 0xFFFFFFFF, $l0, $l1, $l2, 1);
} while (false);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2642($l0, $l1, $l2, $l3, $l4) {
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
f2636(($l5 + 48) & 0xFFFFFFFF, $l7, 4, (($l3 > $l2)) ? $l3 : $l2, $l4);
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
$t21 = $l5 + 24; $t22 = 34359738372; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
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
$l2 = (($l3 ^ 4294967295) << (2 & 31)) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t28 = ($l14 !== 0);
if ($t28) { break 2; }
$l2 = ($l2 + 4294967264) & 0xFFFFFFFF;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$t29 = $l4; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
$l14 = ((unpack('P', $__astroPHP_M, $t29)[1]) ^ -1) & -9187201950435737472;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = (((__ctz64($l14)) & 0xFFFFFFFF)) >> (3 & 31);
$t30 = f2643(($l5 + 16) & 0xFFFFFFFF, $l1, ($l12 + $l3) & 0xFFFFFFFF);
$l15 = $t30;
$t31 = f2638($l11, $l15);
$l7 = $t31;
$l13 = ((__shru64($l15, 25)) & 0xFFFFFFFF);
$t32 = (($l10 + $l7) & 0xFFFFFFFF); $t33 = $l13; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255);
$t34 = (((($l10 + ($l9 & (($l7 + 4294967288) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF); $t35 = $l13; if ($t34 < 0 || $t34 + 1 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255);
$t36 = $l1; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = (((((unpack('V', $__astroPHP_M, $t36)[1]) - (($l12 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF); if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = (($l10 + ((($l7 ^ 4294967295) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t39 = unpack('V', $__astroPHP_M, $t37)[1]; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$l14 = (__add64($l14, -1)) & $l14;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t40 = $l1 + 12; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l3 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = $l5 + 44; $t42 = $l3; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l5 + 40; $t44 = ($l8 - $l3) & 0xFFFFFFFF; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
f454($l1, $l11);
f2639(($l5 + 20) & 0xFFFFFFFF);
break 2;
} while (false);
f2640($l1, ($l5 + 16) & 0xFFFFFFFF, 1102544, 4);
} while (false);
$l9 = 4294967295;
break 2;
} while (false);
f2933($l5, $l4);
$t45 = $l5 + 4; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l8 = unpack('V', $__astroPHP_M, $t45)[1];
$t46 = $l5; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l9 = unpack('V', $__astroPHP_M, $t46)[1];
} while (false);
$t47 = $l0 + 4; $t48 = $l8; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l0; $t50 = $l9; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$__astroPHP_G0 = ($l5 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2643($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = (unpack('V', $__astroPHP_M, $t0)[1]); if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = f2621(unpack('V', $__astroPHP_M, $t1)[1], ((((unpack('V', $__astroPHP_M, $t2)[1]) - (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF);
return $t3;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2644($l0, $l1, $l2) {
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
f2642(($l3 + 8) & 0xFFFFFFFF, $l0, $l1, $l2, 1);
} while (false);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2645($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l2 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l1 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ((unpack('V', $__astroPHP_M, $t0)[1]) > $l1);
if ($t2) { break 1; }
$t3 = $l0 + 8; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l2 = ord($__astroPHP_M[$t3]);
$t4 = (($l0 + (($l2) ? 0 : 4)) & 0xFFFFFFFF); if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l0 = unpack('V', $__astroPHP_M, $t4)[1];
do {
$t5 = $l2;
if ($t5) { break 1; }
$s0 = (int)(($l1 <= $l0));
return $s0;
} while (false);
$l2 = (int)(($l1 < $l0));
} while (false);
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2646($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
do {
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l5 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l5 === 0);
if ($t1) { break 1; }
f488(($l4 + 4) & 0xFFFFFFFF, $l2, $l3, ($l5 + 1) & 0xFFFFFFFF);
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l4 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l4 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l4 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
f174(((unpack('V', $__astroPHP_M, $t2)[1]) - (unpack('V', $__astroPHP_M, $t3)[1])) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t4)[1], unpack('V', $__astroPHP_M, $t5)[1]);
} while (false);
$__astroPHP_G0 = ($l4 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2647($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l6 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l6;
f488(($l6 + 36) & 0xFFFFFFFF, $l2, $l3, $l4);
do {
do {
$t0 = $l6 + 36; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l7 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l7 === 0);
if ($t1) { break 1; }
$t2 = $l6 + 44; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l8 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l6 + 40; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l9 = unpack('V', $__astroPHP_M, $t3)[1];
f2648(($l6 + 24) & 0xFFFFFFFF, $l7, $l9);
do {
$t4 = $l6 + 24; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l10 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l10;
if ($t5) { break 1; }
f2934(($l6 + 16) & 0xFFFFFFFF, $l5, $l7, $l9);
$t6 = $l6 + 16; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$t7 = $l0 + 4; $t8 = unpack('P', $__astroPHP_M, $t6)[1]; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
__st64($__astroPHP_M, $t7, $t8);
$t9 = $l0; $t10 = 0; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
break 3;
} while (false);
do {
do {
$t11 = $l6 + 28; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l7 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = ($l7 === $l9);
if ($t12) { break 1; }
$l4 = ($l2 + 1) & 0xFFFFFFFF;
$t13 = ($l4 === 0);
if ($t13) { break 2; }
$l4 = 2147483648 >> ((__clz32((__divu((($l7 + 4294967288) & 0xFFFFFFFF), $l4)))) & 31);
f488(($l6 + 36) & 0xFFFFFFFF, $l2, $l3, $l4);
$t14 = $l6 + 44; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l8 = unpack('V', $__astroPHP_M, $t14)[1];
} while (false);
$t15 = $l0 + 12; $t16 = 0; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$l2 = ($l4 + 4294967295) & 0xFFFFFFFF;
$t17 = $l0 + 4; $t18 = $l2; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0; $t20 = ($l10 + $l8) & 0xFFFFFFFF; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0 + 8; $t22 = (($l2 < 8)) ? $l2 : (__mul32(($l4 >> (3 & 31)), 7)); if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
break 3;
} while (false);
f2995(1102588);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2933(($l6 + 8) & 0xFFFFFFFF, $l5);
$t23 = $l6 + 8; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$t24 = $l0 + 4; $t25 = unpack('P', $__astroPHP_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
$t26 = $l0; $t27 = 0; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l6 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2648($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
f142();
$t1 = f138($l2, $l1);
$l1 = $t1;
} while (false);
$t2 = $l0 + 4; $t3 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0; $t5 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2649($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 12; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
f2806($l0, (((unpack('V', $__astroPHP_M, $t0)[1]) - (unpack('V', $__astroPHP_M, $t1)[1])) & 0xFFFFFFFF) >> (3 & 31));
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$l3 = unpack('P', $__astroPHP_M, $t2)[1];
$t3 = $l2 + 4; $t4 = ($l0 + 8) & 0xFFFFFFFF; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l2 + 8; $t6 = __rotl64($l3, 32); if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
__st64($__astroPHP_M, $t5, $t6);
f2650($l1, ($l2 + 4) & 0xFFFFFFFF);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2650($l0, $l1) {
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
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$l4 = ((unpack('V', $__astroPHP_M, $t0)[1]) + (__mul32($l3, 24))) & 0xFFFFFFFF;
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l0 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l6 = unpack('V', $__astroPHP_M, $t3)[1];
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t4 = ($l5 === $l6);
if ($t4) { break 2; }
$t5 = $l5; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = (($l5 + 4) & 0xFFFFFFFF); if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
f2781(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t5)[1], unpack('V', $__astroPHP_M, $t6)[1]);
$t7 = $l2 + 24; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$t8 = $l4 + 16; $t9 = unpack('P', $__astroPHP_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
__st64($__astroPHP_M, $t8, $t9);
$t10 = $l2 + 16; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$t11 = $l4 + 8; $t12 = unpack('P', $__astroPHP_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
__st64($__astroPHP_M, $t11, $t12);
$t13 = $l2 + 8; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$t14 = $l4; $t15 = unpack('P', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l4 = ($l4 + 24) & 0xFFFFFFFF;
$l3 = ($l3 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t16 = $l0 + 8; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l5 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = $l0; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = $l2 + 12; $t19 = unpack('V', $__astroPHP_M, $t17)[1]; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l2 + 8; $t21 = $l5; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
f2666(($l2 + 8) & 0xFFFFFFFF);
$t22 = $l1; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = (unpack('V', $__astroPHP_M, $t22)[1]); $t24 = $l3; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2651($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
f2652($l0, (((unpack('V', $__astroPHP_M, $t0)[1]) - (unpack('V', $__astroPHP_M, $t1)[1])) & 0xFFFFFFFF) >> (3 & 31));
$t2 = $l0 + 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$l3 = unpack('P', $__astroPHP_M, $t2)[1];
$t3 = $l2 + 4; $t4 = ($l0 + 8) & 0xFFFFFFFF; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l2 + 8; $t6 = __rotl64($l3, 32); if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
__st64($__astroPHP_M, $t5, $t6);
f2653($l1, ($l2 + 4) & 0xFFFFFFFF);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2652($l0, $l1) {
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
f2835($l0, $l2, $l1, 4, 8);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2653($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
do {
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l5 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l4 === $l5);
if ($t4) { break 1; }
$t5 = $l0 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l6 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l1 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l0 = ((unpack('V', $__astroPHP_M, $t6)[1]) + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l1 = (($l5 - $l4) & 0xFFFFFFFF) >> (3 & 31);
$l2 = ($l2 + $l1) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t7 = $l6; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l5 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l0; $t10 = ($l5 + (unpack('V', $__astroPHP_M, $t8)[1])) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = (($l4 + 4) & 0xFFFFFFFF); if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = (($l0 + 4) & 0xFFFFFFFF); $t13 = ($l5 + (unpack('V', $__astroPHP_M, $t11)[1])) & 0xFFFFFFFF; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$l0 = ($l0 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$t14 = $l1;
if ($t14) { continue 1; }
break;
}
} while (false);
$t15 = $l3; $t16 = $l2; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2654($l0, $l1) {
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
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
f2655(($l2 + 8) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l3 === 0);
if ($t1) { break 2; }
$t2 = $l2 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
do {
$t3 = $l0 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l5 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l0; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ($l5 !== (unpack('V', $__astroPHP_M, $t4)[1]));
if ($t5) { break 1; }
$t6 = $l1 + 24; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l6 = ((unpack('V', $__astroPHP_M, $t6)[1]) + 1) & 0xFFFFFFFF;
f2652($l0, ($l6) ? $l6 : 4294967295);
} while (false);
$t7 = $l0 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l6 = ((unpack('V', $__astroPHP_M, $t7)[1]) + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t8 = $l6 + 4; $t9 = $l4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l6; $t11 = $l3; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0 + 8; $t13 = ($l5 + 1) & 0xFFFFFFFF; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2655($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f2762(($l2 + 8) & 0xFFFFFFFF, $l1);
do {
do {
$t0 = $l2 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1;
if ($t1) { break 1; }
$l1 = 0;
break 2;
} while (false);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l1 = unpack('V', $__astroPHP_M, $t3)[1];
} while (false);
$t4 = $l0 + 4; $t5 = $l3; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0; $t7 = $l1; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2656($l0, $l1) {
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
do {
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l3;
if ($t1) { break 1; }
$l3 = 0;
break 2;
} while (false);
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = (((unpack('V', $__astroPHP_M, $t2)[1]) - (unpack('V', $__astroPHP_M, $t3)[1])) & 0xFFFFFFFF) >> (2 & 31);
$l3 = (($l4 < $l3)) ? $l4 : $l3;
} while (false);
f1321($l0, $l3);
$t4 = $l0 + 4; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l5 = unpack('P', $__astroPHP_M, $t4)[1];
$t5 = $l2 + 4; $t6 = ($l0 + 8) & 0xFFFFFFFF; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l2 + 8; $t8 = __rotl64($l5, 32); if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
__st64($__astroPHP_M, $t7, $t8);
f2657($l1, ($l2 + 4) & 0xFFFFFFFF);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2657($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
$l0 = (((unpack('V', $__astroPHP_M, $t1)[1]) - $l3) & 0xFFFFFFFF) >> (2 & 31);
$l0 = (($l2 < $l0)) ? $l2 : $l0;
$t3 = $l1 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l4 = unpack('V', $__astroPHP_M, $t4)[1];
$l2 = ((unpack('V', $__astroPHP_M, $t3)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t5 = $l1; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l1 = unpack('V', $__astroPHP_M, $t5)[1];
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t6 = ($l0 === 0);
if ($t6) { break 2; }
$t7 = $l3; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = $l2; $t9 = unpack('V', $__astroPHP_M, $t7)[1]; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$l0 = ($l0 + 4294967295) & 0xFFFFFFFF;
$l3 = ($l3 + 4) & 0xFFFFFFFF;
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t10 = $l1; $t11 = $l4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2658($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
$t0 = ($l2 >= $l3);
if ($t0) { break 1; }
f2957(1102848, 19, 1102632);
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

function f2659($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ((unpack('V', $__astroPHP_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
f1769($l0);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2660($l0) {
\AstroPHP\Internal\Budget::enter();
try {
f1451($l0);
f1815($l0);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2661($l0) {
\AstroPHP\Internal\Budget::enter();
try {
f2662($l0);
f2663(($l0 + 28) & 0xFFFFFFFF);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2662($l0) {
\AstroPHP\Internal\Budget::enter();
try {
f2828($l0, 4, 16);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2663($l0) {
\AstroPHP\Internal\Budget::enter();
try {
f2646($l0, $l0, 8, 8);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2664($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l6 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l6 + 16; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l7 = unpack('V', $__astroPHP_M, $t1)[1];
do {
do {
do {
do {
do {
$t2 = ($l2 < $l4);
if ($t2) { break 1; }
$t3 = ($l7 !== $l1);
if ($t3) { break 1; }
$t4 = $l2 & (($l2 + 4294967295) & 0xFFFFFFFF);
if ($t4) { break 2; }
$l8 = ($l5 - $l3) & 0xFFFFFFFF;
$t5 = ($l8 > ((2147483648 - $l2) & 0xFFFFFFFF));
if ($t5) { break 2; }
$t6 = ($l8 > $l1);
if ($t6) { break 1; }
$l2 = (($l7 - $l8) & 0xFFFFFFFF) & ((0 - $l2) & 0xFFFFFFFF);
$t7 = $l6; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = ($l2 < (unpack('V', $__astroPHP_M, $t7)[1]));
if ($t8) { break 1; }
$t9 = $l6 + 16; $t10 = $l2; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = ($l3 === 0);
if ($t11) { break 5; }
break 4;
} while (false);
do {
$t12 = ($l5 > $l7);
if ($t12) { break 1; }
$l2 = (($l7 - $l5) & 0xFFFFFFFF) & ((0 - $l4) & 0xFFFFFFFF);
$t13 = $l6; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = ($l2 < (unpack('V', $__astroPHP_M, $t13)[1]));
if ($t14) { break 1; }
$t15 = $l6 + 16; $t16 = $l2; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
break 3;
} while (false);
$t17 = f2853($l0, $l4, $l5);
$l2 = $t17;
$t18 = $l2;
if ($t18) { break 2; }
} while (false);
f2941($l4, $l5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t19 = ($l3 === 0);
if ($t19) { break 2; }
} while (false);
__copy($__astroPHP_M, $l2, $l1, $l3);
} while (false);
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2665($l0, $l1, $l2) {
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
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
do {
do {
do {
do {
$t0 = ($l1 < 17);
if ($t0) { break 1; }
$l4 = (($l1 + 4294967295) & 0xFFFFFFFF) & 2147483632;
$l7 = 2611923443488327891;
$l8 = 1376283091369227076;
$l5 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l9 = $l8;
$t1 = ($l4 === $l5);
if ($t1) { break 2; }
$l6 = ($l0 + $l5) & 0xFFFFFFFF;
$t2 = (($l6 + 8) & 0xFFFFFFFF); if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$l8 = (unpack('P', $__astroPHP_M, $t2)[1]) ^ -6626703657320631856;
$t3 = $l6; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$l7 = (unpack('P', $__astroPHP_M, $t3)[1]) ^ $l7;
$l8 = (__rotl64((__mul64(($l8 & 4294967295), (__shru64($l7, 32)))), 32)) ^ (__mul64((__shru64($l8, 32)), ($l7 & 4294967295)));
$l5 = ($l5 + 16) & 0xFFFFFFFF;
$l7 = $l9;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f678(($l3 + 16) & 0xFFFFFFFF, ($l1 + 4294967280) & 0xFFFFFFFF, $l0, $l1, 1102720);
$t4 = $l3 + 20; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l5 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = ($l5 <= 7);
if ($t5) { break 3; }
$t6 = ($l5 <= 15);
if ($t6) { break 4; }
$t7 = $l3 + 16; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l5 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l5 + 8; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l8 = (unpack('P', $__astroPHP_M, $t8)[1]) ^ $l9;
$t9 = $l5; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l7 = (unpack('P', $__astroPHP_M, $t9)[1]) ^ $l7;
break 2;
} while (false);
do {
do {
do {
$t10 = ($l1 > 7);
if ($t10) { break 1; }
$t11 = ($l1 > 3);
if ($t11) { break 2; }
$t12 = $l1;
if ($t12) { break 3; }
$l7 = 2611923443488327891;
$l8 = 1376283091369227076;
break 4;
} while (false);
$t13 = $l0; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$l8 = unpack('P', $__astroPHP_M, $t13)[1];
f678($l3, ($l1 + 4294967288) & 0xFFFFFFFF, $l0, $l1, 1102800);
$t14 = $l3 + 4; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = ((unpack('V', $__astroPHP_M, $t14)[1]) !== 8);
if ($t15) { break 6; }
$l7 = $l8 ^ 2611923443488327891;
$t16 = $l3; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = (unpack('V', $__astroPHP_M, $t16)[1]); if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$l8 = (unpack('P', $__astroPHP_M, $t17)[1]) ^ 1376283091369227076;
break 3;
} while (false);
$t18 = $l0; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l8 = unpack('V', $__astroPHP_M, $t18)[1];
f678(($l3 + 8) & 0xFFFFFFFF, ($l1 + 4294967292) & 0xFFFFFFFF, $l0, $l1, 1102768);
$t19 = $l3 + 12; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = ((unpack('V', $__astroPHP_M, $t19)[1]) !== 4);
if ($t20) { break 6; }
$l7 = $l8 ^ 2611923443488327891;
$t21 = $l3 + 8; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = (unpack('V', $__astroPHP_M, $t21)[1]); if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l8 = (unpack('V', $__astroPHP_M, $t22)[1]) ^ 1376283091369227076;
break 2;
} while (false);
$t23 = (((($l0 + $l1) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF); if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$t24 = (($l0 + ($l1 >> (1 & 31))) & 0xFFFFFFFF); if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$l8 = (((ord($__astroPHP_M[$t23])) << (8 & 63)) | (ord($__astroPHP_M[$t24]))) ^ 1376283091369227076;
$t25 = $l0; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$l7 = (ord($__astroPHP_M[$t25])) ^ 2611923443488327891;
} while (false);
$t26 = $l2; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l8 = ((__mul64(($l7 & 4294967295), (__shru64($l8, 32)))) ^ $l1) ^ (__rotl64((__mul64((__shru64($l7, 32)), ($l8 & 4294967295))), 32));
$t27 = $l2; $t28 = ((__mul32((((__mul32((((unpack('V', $__astroPHP_M, $t26)[1]) + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF), 2480367069)) + (((__shru64($l8, 32)) & 0xFFFFFFFF))) & 0xFFFFFFFF), 264118473)) + 1133410083) & 0xFFFFFFFF; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
return;
} while (false);
f2958(0, 8, $l5, 1102736);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2958(8, 16, $l5, 1102752);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2990(1102876, 43, ($l3 + 31) & 0xFFFFFFFF, 1102860, 1102816);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2990(1102876, 43, ($l3 + 31) & 0xFFFFFFFF, 1102860, 1102784);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2666($l0) {
\AstroPHP\Internal\Budget::enter();
try {
f2828($l0, 4, 8);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2667($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
f2536(($l3 + 8) & 0xFFFFFFFF, $l2, 1, 1);
$t0 = $l3 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l3 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l5 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l0 + 8; $t3 = 0; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0 + 4; $t5 = $l5; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0; $t7 = $l4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
do {
$t8 = ($l2 === 0);
if ($t8) { break 1; }
do {
$t9 = ($l2 === 0);
if ($t9) { break 1; }
__copy($__astroPHP_M, $l5, $l1, $l2);
} while (false);
$t10 = $l0 + 8; $t11 = $l2; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f2668($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = f2872($l0);
$t1 = $l2 + 12; $t2 = $t0; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
f2665(unpack('V', $__astroPHP_M, $t3)[1], unpack('V', $__astroPHP_M, $t4)[1], ($l2 + 12) & 0xFFFFFFFF);
$t5 = $l2 + 12; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l1 = unpack('V', $__astroPHP_M, $t5)[1];
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return ($l1 ^ (__rotl32($l1, 15)));
} finally { \AstroPHP\Internal\Budget::leave(); }
}

