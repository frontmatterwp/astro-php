<?php
namespace AstroPHP\Internal\Generated;
function f989($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l2 + 16; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$l3 = ($l1 + 320) & 0xFFFFFFFF;
$l4 = ($l2 + 16) & 0xFFFFFFFF;
$l5 = 0;
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t2 = $l1 + 288; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$l12 = unpack('P', $__astroPHP_M, $t2)[1];
do {
do {
do {
do {
do {
do {
$t3 = $l1 + 296; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$l6 = (((unpack('P', $__astroPHP_M, $t3)[1]) & 0xFFFFFFFF)) & 255;
$t4 = ($l6 === 80);
if ($t4) { break 1; }
$t5 = ($l6 !== 19);
if ($t5) { break 8; }
$t6 = $l5;
if ($t6) { break 2; }
$t7 = $l2 + 16; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = ((unpack('V', $__astroPHP_M, $t7)[1]) === 0);
if ($t8) { break 4; }
$t9 = $l2 + 8; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = $l2 + 12; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = f1005(($l12 & 0xFFFFFFFF), ((__shru64($l12, 32)) & 0xFFFFFFFF), unpack('V', $__astroPHP_M, $t9)[1], unpack('V', $__astroPHP_M, $t10)[1]);
$l6 = $t11;
break 3;
} while (false);
$l13 = __shru64($l12, 32);
$t12 = $l2 + 16; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l6 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l6;
if ($t13) { break 4; }
$l7 = ($l13 & 0xFFFFFFFF);
break 5;
} while (false);
$t14 = f1006(($l12 & 0xFFFFFFFF), ((__shru64($l12, 32)) & 0xFFFFFFFF));
$l6 = $t14;
} while (false);
f306($l3, $l6);
} while (false);
f1000(($l2 + 32) & 0xFFFFFFFF, $l1);
$t15 = $l2 + 32; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l5 = unpack('V', $__astroPHP_M, $t15)[1];
continue 3;
} while (false);
$t16 = $l2 + 8; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = $l2 + 12; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = f1007(($l12 & 0xFFFFFFFF), ($l13 & 0xFFFFFFFF), unpack('V', $__astroPHP_M, $t16)[1], unpack('V', $__astroPHP_M, $t17)[1]);
f306($l3, $t18);
$t19 = $l1 + 288; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$l12 = unpack('P', $__astroPHP_M, $t19)[1];
$l7 = ((__shru64($l12, 32)) & 0xFFFFFFFF);
} while (false);
$l8 = ($l12 & 0xFFFFFFFF);
do {
$t20 = $l1 + 552; if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$t21 = ord($__astroPHP_M[$t20]);
if ($t21) { break 1; }
$t22 = f1008($l8, $l7);
f306($l3, $t22);
} while (false);
do {
$t23 = ($l6 === 0);
if ($t23) { break 1; }
f1009(($l2 + 64) & 0xFFFFFFFF, $l1);
$t24 = $l2 + 64; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l6 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = $l2 + 68; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
f491($l4, $l6, ($l6 + (__mul32((unpack('V', $__astroPHP_M, $t25)[1]), 24))) & 0xFFFFFFFF, $l2);
continue 2;
} while (false);
$t26 = $l1 + 544; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l9 = unpack('V', $__astroPHP_M, $t26)[1];
f1009(($l2 + 48) & 0xFFFFFFFF, $l1);
$t27 = $l2 + 52; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l7 = unpack('V', $__astroPHP_M, $t27)[1];
$l13 = __mul64($l7, 24);
$t28 = ((__shru64($l13, 32)) & 0xFFFFFFFF);
if ($t28) { break 3; }
$l6 = ($l13 & 0xFFFFFFFF);
$t29 = (__s32($l6) <= __s32(4294967295));
if ($t29) { break 4; }
$t30 = $l2 + 48; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l8 = unpack('V', $__astroPHP_M, $t30)[1];
do {
do {
$t31 = $l6;
if ($t31) { break 1; }
$l10 = 4;
break 2;
} while (false);
do {
$t32 = $l9 + 8; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l11 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = $l11 + 16; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l10 = unpack('V', $__astroPHP_M, $t33)[1];
$t34 = ($l6 > $l10);
if ($t34) { break 1; }
$l10 = (($l10 - $l6) & 0xFFFFFFFF) & 4294967292;
$t35 = $l11; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = ($l10 < (unpack('V', $__astroPHP_M, $t35)[1]));
if ($t36) { break 1; }
$t37 = $l11 + 16; $t38 = $l10; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
break 2;
} while (false);
$t39 = f2853($l9, 4, $l6);
$l10 = $t39;
$t40 = ($l10 === 0);
if ($t40) { break 6; }
} while (false);
$t41 = $l2 + 76; $t42 = $l9; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l2 + 68; $t44 = 0; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l2 + 64; $t46 = $l10; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l2 + 72; $t48 = $l7; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
f491(($l2 + 64) & 0xFFFFFFFF, $l8, ($l8 + (__mul32($l7, 24))) & 0xFFFFFFFF, $l2);
$t49 = $l2 + 72; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
$t50 = $l4 + 8; $t51 = unpack('P', $__astroPHP_M, $t49)[1]; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
__st64($__astroPHP_M, $t50, $t51);
$t52 = $l2 + 64; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
$t53 = $l4; $t54 = unpack('P', $__astroPHP_M, $t52)[1]; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
__st64($__astroPHP_M, $t53, $t54);
$t55 = $l2 + 8; $t56 = $l12; if ($t55 < 0 || $t55 + 8 > $__astroPHP_N) __oob($t55);
__st64($__astroPHP_M, $t55, $t56);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t57 = $l2 + 44; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$t58 = $l0 + 12; $t59 = unpack('V', $__astroPHP_M, $t57)[1]; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l2 + 36; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
$t61 = $l0 + 4; $t62 = unpack('P', $__astroPHP_M, $t60)[1]; if ($t61 < 0 || $t61 + 8 > $__astroPHP_N) __oob($t61);
__st64($__astroPHP_M, $t61, $t62);
$t63 = $l2 + 8; if ($t63 < 0 || $t63 + 8 > $__astroPHP_N) __oob($t63);
$t64 = $l0 + 16; $t65 = unpack('P', $__astroPHP_M, $t63)[1]; if ($t64 < 0 || $t64 + 8 > $__astroPHP_N) __oob($t64);
__st64($__astroPHP_M, $t64, $t65);
$t66 = $l2 + 16; if ($t66 < 0 || $t66 + 8 > $__astroPHP_N) __oob($t66);
$t67 = $l0 + 24; $t68 = unpack('P', $__astroPHP_M, $t66)[1]; if ($t67 < 0 || $t67 + 8 > $__astroPHP_N) __oob($t67);
__st64($__astroPHP_M, $t67, $t68);
$t69 = $l2 + 24; if ($t69 < 0 || $t69 + 8 > $__astroPHP_N) __oob($t69);
$t70 = $l0 + 32; $t71 = unpack('P', $__astroPHP_M, $t69)[1]; if ($t70 < 0 || $t70 + 8 > $__astroPHP_N) __oob($t70);
__st64($__astroPHP_M, $t70, $t71);
$t72 = $l0; $t73 = $l5; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 80) & 0xFFFFFFFF;
return;
} while (false);
f702();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2866();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f990($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f509(1077587, 4, 1077591, 39);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1077630, 70);
return $t2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f991($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l0 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l5 = unpack('P', $__astroPHP_M, $t0)[1];
f333($l1, $l0, 109, 132);
$t1 = $l0 + 548; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
do {
do {
$t2 = $l0 + 544; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l3 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l4 + 16; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l0 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = ($l0 < 28);
if ($t5) { break 1; }
$l0 = (($l0 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t6 = $l4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ($l0 < (unpack('V', $__astroPHP_M, $t6)[1]));
if ($t7) { break 1; }
$t8 = $l4 + 16; $t9 = $l0; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
break 2;
} while (false);
$t10 = f2853($l3, 4, 28);
$l0 = $t10;
$t11 = $l0;
if ($t11) { break 1; }
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t12 = $l0 + 4; $t13 = $l2; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l0; $t15 = $l5; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l1; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$t17 = $l0 + 8; $t18 = unpack('P', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
__st64($__astroPHP_M, $t17, $t18);
$t19 = $l1 + 8; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$t20 = $l0 + 16; $t21 = unpack('P', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__st64($__astroPHP_M, $t20, $t21);
$t22 = $l0 + 24; $t23 = 4294967295; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f992($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
$t0 = $l1 + 44; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = f2538(((unpack('V', $__astroPHP_M, $t0)[1]) + 8) & 0xFFFFFFFF);
$t2 = $t1;
if ($t2) { break 1; }
$t3 = $l1 + 44; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l1 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = f993(unpack('V', $__astroPHP_M, $t4)[1], unpack('V', $__astroPHP_M, $t5)[1]);
f306(($l0 + 320) & 0xFFFFFFFF, $t6);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f993($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1070206, 53);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1070259, 28);
return $t2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f994($l0, $l1) {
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
do {
$t0 = $l1 + 44; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l3 + 24; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = ($l4 === 0);
if ($t2) { break 1; }
$t3 = $l4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l4 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = f995(unpack('V', $__astroPHP_M, $t3)[1], unpack('V', $__astroPHP_M, $t4)[1]);
$l1 = $t5;
break 2;
} while (false);
do {
$t6 = f2559($l3);
$t7 = ($t6 === 1);
if ($t7) { break 1; }
$t8 = $l1 + 44; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l1 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = $l1 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = unpack('V', $__astroPHP_M, $t9)[1];
$t12 = unpack('V', $__astroPHP_M, $t10)[1];
$t13 = f2559($l1);
$t14 = f996($t11, $t12, $t13);
$l1 = $t14;
break 2;
} while (false);
$t15 = $l0 + 552; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$t16 = ((ord($__astroPHP_M[$t15])) === 0);
if ($t16) { break 2; }
$t17 = $l1 + 44; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
f2604(($l2 + 8) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t17)[1]) + 8) & 0xFFFFFFFF);
do {
$t18 = $l2 + 12; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = ((unpack('V', $__astroPHP_M, $t18)[1]) === 0);
if ($t19) { break 1; }
$t20 = $l2 + 8; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l3 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = ($l3 === 0);
if ($t21) { break 1; }
$t22 = $l3 + 36; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = ((unpack('V', $__astroPHP_M, $t22)[1]) === 0);
if ($t23) { break 3; }
$t24 = $l1 + 44; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l1 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = $l1; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = $l1 + 4; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = f997(unpack('V', $__astroPHP_M, $t25)[1], unpack('V', $__astroPHP_M, $t26)[1]);
$l1 = $t27;
break 2;
} while (false);
f2988(1065840);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f306(($l0 + 320) & 0xFFFFFFFF, $l1);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f995($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1074461, 44);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f996($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f509(1073192, 4, 1073196, 49);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, ($l2) ? 1073265 : 1073245, ($l2) ? 43 : 20);
return $t2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f997($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1073492, 44);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f998($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 128) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
f838(($l2 + 76) & 0xFFFFFFFF, $l1);
f914(($l2 + 92) & 0xFFFFFFFF, $l1, 1, 1);
do {
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ((ord($__astroPHP_M[$t1])) !== 87);
if ($t2) { break 1; }
f764(($l2 + 112) & 0xFFFFFFFF, $l1);
$t3 = $l2 + 120; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = ((ord($__astroPHP_M[$t3])) === 109);
if ($t4) { break 2; }
} while (false);
do {
$t5 = $l2 + 108; if ($t5 < 0 || $t5 + 2 > $__astroPHP_N) __oob($t5);
$t6 = (__s32((__s16_32(ord($__astroPHP_M[$t5]) | (ord($__astroPHP_M[$t5 + 1]) << 8)))) > __s32(4294967295));
if ($t6) { break 1; }
f662($l1, ($l2 + 92) & 0xFFFFFFFF, 28671, 0);
} while (false);
$t7 = f1017(($l2 + 92) & 0xFFFFFFFF, 0);
$l4 = $t7;
do {
$t8 = f1018($l1, 41);
$t9 = $t8;
if ($t9) { break 1; }
do {
$t10 = f1018($l1, 44);
$t11 = $t10;
if ($t11) { break 1; }
do {
do {
$t12 = $l1 + 296; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$l5 = ord($__astroPHP_M[$t12]);
$t13 = ($l5 === 55);
if ($t13) { break 1; }
$t14 = ($l5 !== 160);
if ($t14) { break 2; }
} while (false);
$t15 = f1017(($l2 + 92) & 0xFFFFFFFF, 10);
$t16 = $t15;
if ($t16) { break 1; }
f1010(($l2 + 64) & 0xFFFFFFFF, $l1);
$t17 = $l2 + 64; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$l5 = ord($__astroPHP_M[$t17]);
$t18 = ($l5 === 255);
if ($t18) { break 1; }
$t19 = $l2 + 68; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
f1019(($l2 + 56) & 0xFFFFFFFF, $l1, $l3, $l4, $l5, unpack('V', $__astroPHP_M, $t19)[1], ($l2 + 92) & 0xFFFFFFFF, ($l2 + 76) & 0xFFFFFFFF);
$l4 = 1;
$t20 = $l2 + 60; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l3 = unpack('V', $__astroPHP_M, $t20)[1];
break 5;
} while (false);
do {
$t21 = f1020($l1);
$t22 = $t21;
if ($t22) { break 1; }
do {
do {
do {
$t23 = $l1 + 296; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$l5 = ord($__astroPHP_M[$t23]);
$t24 = ($l5 === 108);
if ($t24) { break 1; }
$t25 = ($l5 === 143);
if ($t25) { break 1; }
$t26 = ($l5 === 166);
if ($t26) { break 1; }
$t27 = (((($l5 + 107) & 0xFFFFFFFF) & 255) < 12);
if ($t27) { break 1; }
$t28 = (((($l5 + 4294967292) & 0xFFFFFFFF) & 255) >= 88);
if ($t28) { break 2; }
} while (false);
$t29 = f1017(($l2 + 92) & 0xFFFFFFFF, 4);
$t30 = $t29;
if ($t30) { break 2; }
f1021(($l2 + 40) & 0xFFFFFFFF, $l1, $l3, $l4, ($l2 + 92) & 0xFFFFFFFF, ($l2 + 76) & 0xFFFFFFFF);
$t31 = $l2 + 44; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l3 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = $l2 + 40; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$l4 = ord($__astroPHP_M[$t32]);
break 7;
} while (false);
f252(($l2 + 48) & 0xFFFFFFFF, $l1);
$t33 = $l2 + 52; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l3 = unpack('V', $__astroPHP_M, $t33)[1];
$t34 = $l2 + 48; if ($t34 < 0 || $t34 + 1 > $__astroPHP_N) __oob($t34);
$l4 = ord($__astroPHP_M[$t34]);
break 6;
} while (false);
$t35 = $l1 + 553; if ($t35 < 0 || $t35 + 1 > $__astroPHP_N) __oob($t35);
$l5 = ord($__astroPHP_M[$t35]);
$t36 = $l1 + 553; $t37 = $l5 | 64; if ($t36 < 0 || $t36 + 1 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255);
$t38 = $l2 + 84; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
$t39 = $l2 + 120; $t40 = unpack('P', $__astroPHP_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
__st64($__astroPHP_M, $t39, $t40);
$t41 = $l2 + 76; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
$t42 = $l2 + 112; $t43 = unpack('P', $__astroPHP_M, $t41)[1]; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
__st64($__astroPHP_M, $t42, $t43);
f1021(($l2 + 32) & 0xFFFFFFFF, $l1, $l3, $l4, ($l2 + 92) & 0xFFFFFFFF, ($l2 + 112) & 0xFFFFFFFF);
$t44 = $l2 + 36; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l3 = unpack('V', $__astroPHP_M, $t44)[1];
$t45 = $l2 + 32; if ($t45 < 0 || $t45 + 1 > $__astroPHP_N) __oob($t45);
$l4 = ord($__astroPHP_M[$t45]);
$t46 = $l1 + 553; $t47 = $l5; if ($t46 < 0 || $t46 + 1 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255);
break 5;
} while (false);
$t48 = $l2 + 76; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l4 = unpack('V', $__astroPHP_M, $t48)[1];
$t49 = $l2 + 80; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l6 = __mul32((unpack('V', $__astroPHP_M, $t49)[1]), 20);
$l5 = ($l4 + $l6) & 0xFFFFFFFF;
$t50 = $l2 + 116; $t51 = $l5; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$l7 = ($l4 + 20) & 0xFFFFFFFF;
$l8 = ($l1 + 320) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
$t52 = ($l6 === 0);
if ($t52) { break 1; }
$t53 = $l4 + 8; if ($t53 < 0 || $t53 + 1 > $__astroPHP_N) __oob($t53);
$t54 = ((ord($__astroPHP_M[$t53])) !== 255);
if ($t54) { break 2; }
$l5 = $l7;
} while (false);
$t55 = $l2 + 112; $t56 = $l5; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
f496(($l2 + 112) & 0xFFFFFFFF);
f485($l1, ($l2 + 92) & 0xFFFFFFFF, 48);
$l4 = 4;
$t57 = f1022($l1, $l3, ($l2 + 92) & 0xFFFFFFFF);
$l3 = $t57;
break 6;
} while (false);
$t58 = $l4; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$t59 = $l4 + 4; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$t60 = f1023(unpack('V', $__astroPHP_M, $t58)[1], unpack('V', $__astroPHP_M, $t59)[1]);
f306($l8, $t60);
$l6 = ($l6 + 4294967276) & 0xFFFFFFFF;
$l7 = ($l7 + 20) & 0xFFFFFFFF;
$l4 = ($l4 + 20) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f1024(($l2 + 24) & 0xFFFFFFFF, $l1, $l3, $l4, 3, ($l2 + 92) & 0xFFFFFFFF, ($l2 + 76) & 0xFFFFFFFF);
$l4 = 1;
$t61 = $l2 + 28; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$l3 = unpack('V', $__astroPHP_M, $t61)[1];
break 3;
} while (false);
f1024(($l2 + 16) & 0xFFFFFFFF, $l1, $l3, $l4, 2, ($l2 + 92) & 0xFFFFFFFF, ($l2 + 76) & 0xFFFFFFFF);
$l4 = 1;
$t62 = $l2 + 20; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$l3 = unpack('V', $__astroPHP_M, $t62)[1];
break 2;
} while (false);
$t63 = $l2 + 76; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l4 = unpack('V', $__astroPHP_M, $t63)[1];
$t64 = $l2 + 80; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l6 = __mul32((unpack('V', $__astroPHP_M, $t64)[1]), 20);
$l5 = ($l4 + $l6) & 0xFFFFFFFF;
$t65 = $l2 + 116; $t66 = $l5; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$l7 = ($l4 + 20) & 0xFFFFFFFF;
$l8 = ($l1 + 320) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
$t67 = ($l6 === 0);
if ($t67) { break 1; }
$t68 = $l4 + 8; if ($t68 < 0 || $t68 + 1 > $__astroPHP_N) __oob($t68);
$t69 = ((ord($__astroPHP_M[$t68])) !== 255);
if ($t69) { break 2; }
$l5 = $l7;
} while (false);
$t70 = $l2 + 112; $t71 = $l5; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255); $__astroPHP_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroPHP_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroPHP_M[$t70 + 3] = chr(($t71 >> 24) & 255);
f496(($l2 + 112) & 0xFFFFFFFF);
do {
$t72 = $l2 + 108; if ($t72 < 0 || $t72 + 2 > $__astroPHP_N) __oob($t72);
$t73 = ((((ord($__astroPHP_M[$t72]) | (ord($__astroPHP_M[$t72 + 1]) << 8))) & 61439) === 0);
if ($t73) { break 1; }
f658($l1, ($l2 + 92) & 0xFFFFFFFF, 0, 0);
} while (false);
f1025(($l2 + 8) & 0xFFFFFFFF, $l1, $l3);
$l4 = 0;
$t74 = $l2 + 12; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$l3 = unpack('V', $__astroPHP_M, $t74)[1];
break 3;
} while (false);
$t75 = $l4; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$t76 = $l4 + 4; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$t77 = f1023(unpack('V', $__astroPHP_M, $t75)[1], unpack('V', $__astroPHP_M, $t76)[1]);
f306($l8, $t77);
$l6 = ($l6 + 4294967276) & 0xFFFFFFFF;
$l7 = ($l7 + 20) & 0xFFFFFFFF;
$l4 = ($l4 + 20) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t78 = $l0 + 4; $t79 = $l3; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255); $__astroPHP_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroPHP_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroPHP_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l0; $t81 = $l4; if ($t80 < 0 || $t80 + 1 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255);
$__astroPHP_G0 = ($l2 + 128) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f999($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f509(1071702, 4, 1071706, 71);
$t1 = f2628($t0, $l0, $l1);
$t2 = f2633($t1, 1071777, 33);
return $t2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1000($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f337($l1);
$l3 = 0;
$t0 = $l2 + 24; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l2 + 16; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l2 + 28; $t6 = unpack('V', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$l4 = 4;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t7 = $l1 + 288; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l5 = unpack('V', $__astroPHP_M, $t7)[1];
f835(($l2 + 8) & 0xFFFFFFFF, $l1);
$t8 = $l2 + 12; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l6 = unpack('V', $__astroPHP_M, $t8)[1];
do {
do {
$t9 = $l2 + 8; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$l7 = ord($__astroPHP_M[$t9]);
$t10 = ($l7 !== 38);
if ($t10) { break 1; }
$t11 = $l6 + 16; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l8 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = $l6 + 12; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l9 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l6 + 8; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$l7 = ord($__astroPHP_M[$t13]);
break 2;
} while (false);
$t14 = f1001($l1);
$l8 = $t14;
$l9 = $l6;
} while (false);
$t15 = $l1 + 548; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l10 = unpack('V', $__astroPHP_M, $t15)[1];
do {
$t16 = $l2 + 24; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = ($l3 !== (unpack('V', $__astroPHP_M, $t16)[1]));
if ($t17) { break 1; }
$t18 = f638(($l2 + 16) & 0xFFFFFFFF, $l3, 1);
$t19 = (($t18 & 255) !== 2);
if ($t19) { break 3; }
$t20 = $l2 + 16; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l4 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l2 + 20; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l3 = unpack('V', $__astroPHP_M, $t21)[1];
} while (false);
$l6 = ($l4 + (__mul32($l3, 24))) & 0xFFFFFFFF;
$t22 = $l6 + 20; $t23 = 4294967295; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l6 + 16; $t25 = $l8; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l6 + 12; $t27 = $l9; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l6 + 8; $t29 = $l7; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255);
$t30 = $l6 + 4; $t31 = $l10; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l6; $t33 = $l5; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t34 = $l2 + 20; $t35 = $l3; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = f334($l1, 100);
$t37 = $t36;
if ($t37) { continue 1; }
break;
}
$t38 = $l2 + 24; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
$t39 = $l0 + 8; $t40 = unpack('P', $__astroPHP_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
__st64($__astroPHP_M, $t39, $t40);
$t41 = $l2 + 16; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
$t42 = $l0; $t43 = unpack('P', $__astroPHP_M, $t41)[1]; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
__st64($__astroPHP_M, $t42, $t43);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1001($l0) {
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
$l1 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$l2 = 0;
do {
$t0 = f783($l0);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = $l0 + 288; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$l6 = unpack('P', $__astroPHP_M, $t2)[1];
f283($l0, 107);
$l3 = ($l6 & 0xFFFFFFFF);
f322(($l1 + 8) & 0xFFFFFFFF, $l0, 130, 100, $l3, ((__shru64($l6, 32)) & 0xFFFFFFFF));
$t3 = $l1 + 16; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$l6 = unpack('P', $__astroPHP_M, $t3)[1];
$t4 = $l1 + 12; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l2 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l1 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l4 = unpack('V', $__astroPHP_M, $t5)[1];
f283($l0, 130);
$t6 = $l0 + 548; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l5 = unpack('V', $__astroPHP_M, $t6)[1];
do {
$t7 = $l2;
if ($t7) { break 1; }
$t8 = f1203($l3, $l5);
f306(($l0 + 320) & 0xFFFFFFFF, $t8);
} while (false);
$t9 = $l0 + 544; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l0 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l1 + 16; $t11 = $l6; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l1 + 12; $t13 = $l2; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l1 + 8; $t15 = $l4; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = f821($l0, $l3, $l5, ($l1 + 8) & 0xFFFFFFFF);
$l2 = $t16;
} while (false);
$__astroPHP_G0 = ($l1 + 32) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1002($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = f1003($l1, $l2, $l4, $l5);
$l5 = $t0;
do {
$t1 = (($l3 & 255) === 0);
if ($t1) { break 1; }
$t2 = $l5; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l5 + 84; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = (unpack('V', $__astroPHP_M, $t3)[1]); if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = f1004(unpack('V', $__astroPHP_M, $t2)[1], unpack('V', $__astroPHP_M, $t4)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t5);
} while (false);
$t6 = $l0 + 4; $t7 = $l5; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0; $t9 = 34; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1003($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f988($l0, $l1, 0, $l2, $l3);
return $t0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1004($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1069930, 25);
$t1 = f2633($t0, 1069955, 59);
$t2 = f2628($t1, $l0, $l1);
return $t2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1005($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = f509(1078007, 4, 1078011, 49);
$l5 = $t0;
f393($l4, $l2, $l3, 1078060, 30);
f391(($l4 + 24) & 0xFFFFFFFF, $l0, $l1, 1078090, 27);
$t1 = f440($l5, $l4);
$t2 = f2633($t1, 1078117, 56);
$l3 = $t2;
$__astroPHP_G0 = ($l4 + 48) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1006($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f509(1074533, 4, 1074537, 29);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1007($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = f509(1075932, 4, 1075936, 32);
$l5 = $t0;
$t1 = $l4 + 12; $t2 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l4 + 8; $t4 = $l0; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l4 + 4; $t6 = $l3; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4; $t8 = $l2; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = f442($l5, $l4);
$t10 = f2633($t9, 1075968, 52);
$l1 = $t10;
$__astroPHP_G0 = ($l4 + 16) & 0xFFFFFFFF;
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1008($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f509(1073407, 4, 1073411, 58);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1009($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f283($l1, 80);
f1201($l2, $l1);
do {
do {
do {
do {
do {
$t0 = $l1 + 544; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l3 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l4 + 16; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l5 < 24);
if ($t3) { break 1; }
$l5 = (($l5 + 4294967272) & 0xFFFFFFFF) & 4294967292;
$t4 = $l4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ($l5 < (unpack('V', $__astroPHP_M, $t4)[1]));
if ($t5) { break 1; }
$t6 = $l4 + 16; $t7 = $l5; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
break 2;
} while (false);
$t8 = f2853($l3, 4, 24);
$l5 = $t8;
$t9 = ($l5 === 0);
if ($t9) { break 2; }
} while (false);
$t10 = $l2 + 16; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$t11 = $l5 + 16; $t12 = unpack('P', $__astroPHP_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
__st64($__astroPHP_M, $t11, $t12);
$t13 = $l2 + 8; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$t14 = $l5 + 8; $t15 = unpack('P', $__astroPHP_M, $t13)[1]; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
__st64($__astroPHP_M, $t14, $t15);
$t16 = $l2; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
$t17 = $l5; $t18 = unpack('P', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
__st64($__astroPHP_M, $t17, $t18);
$t19 = $l2 + 36; $t20 = $l3; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l2 + 28; $t22 = 4294967297; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
__st64($__astroPHP_M, $t21, $t22);
$t23 = $l2 + 24; $t24 = $l5; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$l4 = 1;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t25 = f334($l1, 100);
$t26 = ($t25 === 0);
if ($t26) { break 3; }
f1201(($l2 + 40) & 0xFFFFFFFF, $l1);
do {
$t27 = $l2 + 32; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = ($l4 !== (unpack('V', $__astroPHP_M, $t27)[1]));
if ($t28) { break 1; }
$t29 = f638(($l2 + 24) & 0xFFFFFFFF, $l4, 1);
$t30 = (($t29 & 255) !== 2);
if ($t30) { break 5; }
$t31 = $l2 + 24; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l5 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = $l2 + 28; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l4 = unpack('V', $__astroPHP_M, $t32)[1];
} while (false);
$l3 = ($l5 + (__mul32($l4, 24))) & 0xFFFFFFFF;
$t33 = $l2 + 56; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
$t34 = $l3 + 16; $t35 = unpack('P', $__astroPHP_M, $t33)[1]; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
__st64($__astroPHP_M, $t34, $t35);
$t36 = $l2 + 48; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
$t37 = $l3 + 8; $t38 = unpack('P', $__astroPHP_M, $t36)[1]; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
__st64($__astroPHP_M, $t37, $t38);
$t39 = $l2 + 40; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
$t40 = $l3; $t41 = unpack('P', $__astroPHP_M, $t39)[1]; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
__st64($__astroPHP_M, $t40, $t41);
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$t42 = $l2 + 28; $t43 = $l4; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t44 = $l2 + 32; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
$t45 = $l0 + 8; $t46 = unpack('P', $__astroPHP_M, $t44)[1]; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
__st64($__astroPHP_M, $t45, $t46);
$t47 = $l2 + 24; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
$t48 = $l0; $t49 = unpack('P', $__astroPHP_M, $t47)[1]; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
__st64($__astroPHP_M, $t48, $t49);
$__astroPHP_G0 = ($l2 + 64) & 0xFFFFFFFF;
return;
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1010($l0, $l1) {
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
$l3 = 255;
$l4 = 0;
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l5 = ord($__astroPHP_M[$t0]);
$t1 = ($l5 === 160);
if ($t1) { break 1; }
$t2 = ($l5 !== 55);
if ($t2) { break 2; }
f864(($l2 + 16) & 0xFFFFFFFF, $l1);
$t3 = f423($l1, ($l2 + 16) & 0xFFFFFFFF);
$l4 = $t3;
$l3 = 64;
break 2;
} while (false);
f764(($l2 + 16) & 0xFFFFFFFF, $l1);
$t4 = $l2 + 24; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = ((ord($__astroPHP_M[$t4])) !== 110);
if ($t5) { break 1; }
f379(($l2 + 8) & 0xFFFFFFFF, $l1);
$t6 = $l2 + 12; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l4 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l2 + 8; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l3 = ord($__astroPHP_M[$t7]);
} while (false);
$t8 = $l0 + 4; $t9 = $l4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l0; $t11 = $l3; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255);
$__astroPHP_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1011($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
$t0 = $l1 + 42; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ord($__astroPHP_M[$t0]);
if ($t1) { break 1; }
f1470(($l2 + 8) & 0xFFFFFFFF, ($l1 + 24) & 0xFFFFFFFF);
$t2 = $l2 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l3 === 0);
if ($t3) { break 1; }
$t4 = $l2 + 12; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l2 + 28; $t6 = unpack('V', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l2 + 24; $t8 = $l3; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l2 + 20; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l3 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l2 + 16; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l4 = unpack('V', $__astroPHP_M, $t10)[1];
do {
do {
$t11 = $l1 + 43; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$t12 = ord($__astroPHP_M[$t11]);
if ($t12) { break 1; }
$t13 = f693(($l2 + 24) & 0xFFFFFFFF, 1064780);
$t14 = ($t13 === 0);
if ($t14) { break 3; }
do {
$t15 = $l1 + 41; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$t16 = ((ord($__astroPHP_M[$t15])) < 2);
if ($t16) { break 1; }
$t17 = f1012($l4, $l3);
f306(($l0 + 320) & 0xFFFFFFFF, $t17);
} while (false);
do {
$t18 = $l1 + 32; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l5 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = $l5 + 66; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$t20 = ((ord($__astroPHP_M[$t19])) !== 1);
if ($t20) { break 1; }
$t21 = f1013($l4, $l3);
f306(($l0 + 320) & 0xFFFFFFFF, $t21);
$t22 = $l1 + 32; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l5 = unpack('V', $__astroPHP_M, $t22)[1];
} while (false);
$t23 = $l5 + 65; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$t24 = ((ord($__astroPHP_M[$t23])) !== 1);
if ($t24) { break 3; }
$t25 = f1014($l4, $l3);
$l3 = $t25;
break 2;
} while (false);
$t26 = f693(($l2 + 24) & 0xFFFFFFFF, 1065868);
$t27 = ($t26 === 0);
if ($t27) { break 2; }
$t28 = $l0 + 553; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$t29 = (ord($__astroPHP_M[$t28])) & 64;
if ($t29) { break 2; }
$t30 = f1015($l4, $l3);
$l3 = $t30;
} while (false);
f306(($l0 + 320) & 0xFFFFFFFF, $l3);
} while (false);
do {
$t31 = $l0 + 553; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$t32 = (((ord($__astroPHP_M[$t31])) & 64) === 0);
if ($t32) { break 1; }
$t33 = $l1 + 32; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = (unpack('V', $__astroPHP_M, $t33)[1]) + 52; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l1 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = ($l1 === 0);
if ($t35) { break 1; }
$t36 = $l1; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
f2786($l2, unpack('V', $__astroPHP_M, $t36)[1]);
$t37 = $l2; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = $l2 + 4; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = f1016(unpack('V', $__astroPHP_M, $t37)[1], unpack('V', $__astroPHP_M, $t38)[1]);
f306(($l0 + 320) & 0xFFFFFFFF, $t39);
} while (false);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1012($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1073837, 39);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1013($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1070014, 36);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1014($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1071670, 32);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1015($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1069529, 56);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1016($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f509(1073906, 4, 1073910, 57);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1017($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = f645($l1);
$l1 = $t0 & 65535;
$t1 = $l0 + 16; if ($t1 < 0 || $t1 + 2 > $__astroPHP_N) __oob($t1);
return (int)((($l1 & ((ord($__astroPHP_M[$t1]) | (ord($__astroPHP_M[$t1 + 1]) << 8)))) === $l1));
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1018($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l2 = 0;
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = (($l1 & 255) !== (ord($__astroPHP_M[$t0])));
if ($t1) { break 1; }
$t2 = f387($l0);
$l2 = $t2;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1019($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l8 = 0;
$l9 = 0;
$l8 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l8;
$t0 = $l8 + 24; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l8 + 8; $t3 = 1; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l8 + 16; $t5 = 0; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l6; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = $l8 + 12; $t8 = (unpack('V', $__astroPHP_M, $t6)[1]) ? $l6 : 0; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
do {
do {
$t9 = f683(($l8 + 12) & 0xFFFFFFFF, $l8, ($l8 + 16) & 0xFFFFFFFF);
$l9 = $t9;
$t10 = $l9;
if ($t10) { break 1; }
$t11 = $l8 + 16; $t12 = 0; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l8 + 24; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = ((unpack('V', $__astroPHP_M, $t13)[1]) === 0);
if ($t14) { break 2; }
$t15 = f684(($l8 + 24) & 0xFFFFFFFF);
$l9 = $t15;
$t16 = ($l9 === 0);
if ($t16) { break 2; }
} while (false);
$t17 = $l9; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = $l9 + 4; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = f1039(unpack('V', $__astroPHP_M, $t17)[1], unpack('V', $__astroPHP_M, $t18)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t19);
} while (false);
$t20 = f1017($l6, 2);
$t21 = f1031($l1, $t20, 0, 0);
$l9 = $t21;
$t22 = $l1 + 544; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = $l1 + 548; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = unpack('V', $__astroPHP_M, $t22)[1];
$t25 = unpack('V', $__astroPHP_M, $t23)[1];
$t26 = f1017($l6, 10);
$t27 = f1017($l6, 12);
$t28 = f1032($l6);
$t29 = f409($t24, $l2, $t25, $l3, $l7, $l4, $l5, $l9, 0, 0, $t26, $t27, 0, $t28);
$l6 = $t29;
f1040($l1, $l6);
$t30 = $l0 + 4; $t31 = $l6; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l0; $t33 = 1; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255);
$__astroPHP_G0 = ($l8 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1020($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l1 = 0;
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) !== 108);
if ($t1) { break 1; }
$t2 = f367($l0);
$l1 = $t2;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1021($l0, $l1, $l2, $l3, $l4, $l5) {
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
$l6 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l6;
$t0 = f334($l1, 143);
$l7 = $t0;
f1026(($l6 + 52) & 0xFFFFFFFF, $l1, $l4);
$t1 = $l6 + 56; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l8 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l6 + 48; $t3 = $l8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l6 + 52; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$l9 = ord($__astroPHP_M[$t4]);
$t5 = $l6 + 44; $t6 = $l9; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255);
$t7 = $l6 + 60; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l10 = ord($__astroPHP_M[$t7]);
do {
do {
$t8 = $l1 + 296; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
$l11 = ((unpack('P', $__astroPHP_M, $t8)[1]) & 0xFFFFFFFF);
$t9 = (($l11 & 255) === 126);
if ($t9) { break 1; }
$l12 = 0;
break 2;
} while (false);
$t10 = $l1 + 288; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$l13 = unpack('P', $__astroPHP_M, $t10)[1];
f337($l1);
$l12 = 1;
} while (false);
do {
do {
do {
$t11 = $l7;
if ($t11) { break 1; }
$t12 = $l1 + 296; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$t13 = ((ord($__astroPHP_M[$t12])) + 4294967189) & 0xFFFFFFFF;
if ($t13 === 0) { break 1; } elseif ($t13 === 1) { break 2; } elseif ($t13 === 2) { break 2; } elseif ($t13 === 3) { break 1; } else { break 2; }
} while (false);
do {
$t14 = $l4 + 16; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$t15 = (((ord($__astroPHP_M[$t14])) & 33) === 0);
if ($t15) { break 1; }
f648($l1, $l4, 61406, $l6);
} while (false);
$l12 = 1;
f1030($l6, $l1, $l2, $l3, $l7, $l9, $l8, $l10 & 1, (int)((($l11 & 255) === 126)), $l4, $l5);
$t16 = $l6 + 4; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l1 = unpack('V', $__astroPHP_M, $t16)[1];
break 2;
} while (false);
do {
$t17 = f334($l1, 96);
$l7 = $t17;
$t18 = ($l7 === 0);
if ($t18) { break 1; }
$t19 = ($l12 === 0);
if ($t19) { break 1; }
f2785(($l6 + 32) & 0xFFFFFFFF, ($l13 & 0xFFFFFFFF), ((__shru64($l13, 32)) & 0xFFFFFFFF), 1);
$t20 = $l6 + 32; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = $l6 + 36; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = f1046(unpack('V', $__astroPHP_M, $t20)[1], unpack('V', $__astroPHP_M, $t21)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t22);
} while (false);
do {
$t23 = f1017($l4, 1);
$t24 = $t23;
if ($t24) { break 1; }
$t25 = $l6 + 56; $t26 = $l13; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
$t27 = $l6 + 52; $t28 = $l12; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
f1035(($l6 + 24) & 0xFFFFFFFF, $l1, $l2, $l9, $l8, $l10 & 1, ($l6 + 52) & 0xFFFFFFFF, $l7, $l4, $l5);
$t29 = $l6 + 28; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l1 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = $l6 + 24; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$l12 = ord($__astroPHP_M[$t30]);
break 2;
} while (false);
do {
$t31 = ($l12 === 0);
if ($t31) { break 1; }
$t32 = f1047(($l13 & 0xFFFFFFFF), ((__shru64($l13, 32)) & 0xFFFFFFFF));
f306(($l1 + 320) & 0xFFFFFFFF, $t32);
} while (false);
$t33 = f2545(($l6 + 44) & 0xFFFFFFFF, 1064766, 11);
$l3 = $t33;
do {
$l12 = $l10 & 1;
$t34 = $l12;
if ($t34) { break 1; }
$t35 = ($l3 === 0);
if ($t35) { break 1; }
f2577(($l6 + 16) & 0xFFFFFFFF, ($l6 + 44) & 0xFFFFFFFF);
$t36 = $l6 + 16; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = $l6 + 20; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = f1048(unpack('V', $__astroPHP_M, $t36)[1], unpack('V', $__astroPHP_M, $t37)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t38);
} while (false);
f1038(($l6 + 8) & 0xFFFFFFFF, $l1, $l2, $l9, $l8, $l12, $l7, $l4, $l5);
$l12 = 3;
$t39 = $l6 + 12; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l1 = unpack('V', $__astroPHP_M, $t39)[1];
} while (false);
$t40 = $l0 + 4; $t41 = $l1; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l0; $t43 = $l12; if ($t42 < 0 || $t42 + 1 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255);
$__astroPHP_G0 = ($l6 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1022($l0, $l1, $l2) {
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
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l0 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l11 = unpack('P', $__astroPHP_M, $t0)[1];
f283($l0, 108);
f327(($l3 + 8) & 0xFFFFFFFF, $l0, 131, 100, ($l11 & 0xFFFFFFFF), ((__shru64($l11, 32)) & 0xFFFFFFFF));
$t1 = $l3 + 16; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$l11 = unpack('P', $__astroPHP_M, $t1)[1];
$t2 = $l3 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l3 + 8; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l5 = unpack('V', $__astroPHP_M, $t3)[1];
do {
$t4 = $l3 + 24; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ((unpack('V', $__astroPHP_M, $t4)[1]) !== 1);
if ($t5) { break 1; }
$t6 = $l3 + 28; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = $l0 + 548; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = f939(1066041, 28, unpack('V', $__astroPHP_M, $t6)[1], unpack('V', $__astroPHP_M, $t7)[1]);
f306(($l0 + 320) & 0xFFFFFFFF, $t8);
} while (false);
f283($l0, 131);
do {
$t9 = ($l4 === 1);
if ($t9) { break 1; }
$t10 = $l0 + 548; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = f1212($l1, unpack('V', $__astroPHP_M, $t10)[1]);
f306(($l0 + 320) & 0xFFFFFFFF, $t11);
} while (false);
do {
do {
do {
$t12 = f963($l0);
$l6 = $t12;
$t13 = ($l6 === 0);
if ($t13) { break 1; }
f1199($l0);
$t14 = $l0 + 548; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l7 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = f1017($l2, 9);
$l8 = $t15;
$t16 = f1017($l2, 10);
$l9 = $t16;
do {
do {
$t17 = $l0 + 544; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l10 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l10 + 8; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l2 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = $l2 + 16; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l0 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = ($l0 < 36);
if ($t20) { break 1; }
$l0 = (($l0 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t21 = $l2; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = ($l0 < (unpack('V', $__astroPHP_M, $t21)[1]));
if ($t22) { break 1; }
$t23 = $l2 + 16; $t24 = $l0; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
break 2;
} while (false);
$t25 = f2853($l10, 4, 36);
$l0 = $t25;
$t26 = ($l0 === 0);
if ($t26) { break 4; }
} while (false);
$t27 = $l0 + 33; $t28 = $l9; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255);
$t29 = $l0 + 32; $t30 = $l8; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255);
$t31 = $l0 + 28; $t32 = 4294967295; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l0 + 24; $t34 = $l6; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l0 + 16; $t36 = $l11; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
__st64($__astroPHP_M, $t35, $t36);
$t37 = $l0 + 12; $t38 = $l4; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l0 + 8; $t40 = $l5; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l0 + 4; $t42 = $l7; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l0; $t44 = $l1; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
break 2;
} while (false);
$t45 = $l0 + 548; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = f1213($l1, unpack('V', $__astroPHP_M, $t45)[1]);
$t47 = f268($l0, $t46);
$l0 = $t47;
} while (false);
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
$s0 = $l0;
return $s0;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1023($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1075151, 30);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f1024($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l7 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l7;
f1026(($l7 + 4) & 0xFFFFFFFF, $l1, $l5);
$t0 = $l7 + 12; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l8 = ord($__astroPHP_M[$t0]);
$t1 = $l7 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l9 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l7 + 4; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l10 = ord($__astroPHP_M[$t2]);
$t3 = f1017($l5, 2);
$t4 = f1031($l1, $t3, 0, 1);
$l11 = $t4;
$t5 = $l1 + 544; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1 + 548; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = unpack('V', $__astroPHP_M, $t5)[1];
$t8 = unpack('V', $__astroPHP_M, $t6)[1];
$t9 = f1017($l5, 10);
$t10 = f1017($l5, 12);
$t11 = f1032($l5);
$t12 = f409($t7, $l2, $t8, $l3, $l6, $l10, $l9, $l11, $l4, $l8, $t9, $t10, 0, $t11);
$l4 = $t12;
f1034($l1, $l4);
f483($l1, $l5, 61182, 0);
$t13 = $l0 + 4; $t14 = $l4; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0; $t16 = 1; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255);
$__astroPHP_G0 = ($l7 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

