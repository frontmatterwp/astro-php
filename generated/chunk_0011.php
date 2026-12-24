<?php
namespace AstroPHP\Internal\Generated;
function f333($l0, $l1, $l2, $l3) {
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
$l4 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l10 = unpack('P', $__astroPHP_M, $t0)[1];
f283($l1, $l2);
$l2 = 0;
$t1 = $l4 + 24; $t2 = 0; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l4 + 16; $t4 = 4; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
__st64($__astroPHP_M, $t3, $t4);
$t5 = $l1 + 544; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l4 + 28; $t7 = unpack('V', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$l5 = 4;
$l6 = $l3 & 255;
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t8 = $l1 + 296; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$l7 = ord($__astroPHP_M[$t8]);
$t9 = ($l6 === $l7);
if ($t9) { break 2; }
$t10 = ($l7 < 2);
if ($t10) { break 2; }
$t11 = $l1 + 312; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = unpack('V', $__astroPHP_M, $t11)[1];
if ($t12) { break 2; }
do {
$t13 = f334($l1, 134);
$t14 = ($t13 === 0);
if ($t14) { break 1; }
while (true) {
\AstroPHP\Internal\Budget::tick();
$t15 = f334($l1, 134);
$t16 = $t15;
if ($t16) { continue 1; }
break;
}
$t17 = $l1 + 296; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$t18 = ((ord($__astroPHP_M[$t17])) === 132);
if ($t18) { break 3; }
} while (false);
f335(($l4 + 8) & 0xFFFFFFFF, $l1);
$t19 = $l4 + 8; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$l7 = ord($__astroPHP_M[$t19]);
$t20 = ($l7 === 255);
if ($t20) { break 2; }
$t21 = $l4 + 12; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l8 = unpack('V', $__astroPHP_M, $t21)[1];
do {
$t22 = $l4 + 24; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = ($l2 !== (unpack('V', $__astroPHP_M, $t22)[1]));
if ($t23) { break 1; }
$t24 = f292(($l4 + 16) & 0xFFFFFFFF, $l2, 1);
$t25 = (($t24 & 255) !== 2);
if ($t25) { break 4; }
$t26 = $l4 + 16; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l5 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = $l4 + 20; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l2 = unpack('V', $__astroPHP_M, $t27)[1];
} while (false);
$l9 = ($l5 + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t28 = $l9 + 4; $t29 = $l8; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l9; $t31 = $l7; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t32 = $l4 + 20; $t33 = $l2; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f284($l1, $l3, ($l10 & 0xFFFFFFFF), ((__shru64($l10, 32)) & 0xFFFFFFFF));
$t34 = $l4 + 24; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
$t35 = $l0 + 8; $t36 = unpack('P', $__astroPHP_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
__st64($__astroPHP_M, $t35, $t36);
$t37 = $l4 + 16; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
$t38 = $l0; $t39 = unpack('P', $__astroPHP_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
__st64($__astroPHP_M, $t38, $t39);
$__astroPHP_G0 = ($l4 + 32) & 0xFFFFFFFF;
return;
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f334($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
do {
$l2 = $l1 & 255;
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l3 = ord($__astroPHP_M[$t0]);
$t1 = ($l2 !== $l3);
if ($t1) { break 1; }
f297($l0, $l1);
} while (false);
return (int)(($l2 === $l3));
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f335($l0, $l1) {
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
f998(($l2 + 8) & 0xFFFFFFFF, $l1);
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
do {
$t1 = $l2 + 8; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l4 = ord($__astroPHP_M[$t1]);
$t2 = ($l4 !== 1);
if ($t2) { break 1; }
$t3 = $l3 + 32; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = (unpack('V', $__astroPHP_M, $t3)[1]) + 52; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = unpack('V', $__astroPHP_M, $t4)[1];
if ($t5) { break 1; }
$l5 = ($l3 + 8) & 0xFFFFFFFF;
$t6 = f2538($l5);
$t7 = $t6;
if ($t7) { break 1; }
f2604($l2, $l5);
$l6 = ($l1 + 320) & 0xFFFFFFFF;
$t8 = $l2 + 4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l5 = __mul32((unpack('V', $__astroPHP_M, $t8)[1]), 20);
$t9 = $l2; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l1 = unpack('V', $__astroPHP_M, $t9)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$t10 = ($l5 === 0);
if ($t10) { break 2; }
$t11 = $l1; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = $l1 + 4; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = f999(unpack('V', $__astroPHP_M, $t11)[1], unpack('V', $__astroPHP_M, $t12)[1]);
f306($l6, $t13);
$l5 = ($l5 + 4294967276) & 0xFFFFFFFF;
$l1 = ($l1 + 20) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t14 = $l0; $t15 = $l4; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255);
$t16 = $l0 + 4; $t17 = $l3; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f336($l0, $l1, $l2, $l3, $l4) {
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
$l5 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
$l6 = 0;
$t0 = $l5 + 36; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l5 + 28; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l5 + 40; $t6 = unpack('V', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$l7 = 4;
$l8 = 1;
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l9 = 255;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l10 = $l2 & 255;
$t7 = $l1 + 296; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$l11 = ((unpack('P', $__astroPHP_M, $t7)[1]) & 0xFFFFFFFF);
$l12 = $l11 & 255;
$t8 = ($l10 === $l12);
if ($t8) { break 4; }
$t9 = ($l12 < 2);
if ($t9) { break 4; }
$t10 = $l1 + 312; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = unpack('V', $__astroPHP_M, $t10)[1];
if ($t11) { break 4; }
do {
do {
$t12 = $l8 & 1;
if ($t12) { break 1; }
$t13 = $l1 + 288; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$l15 = unpack('P', $__astroPHP_M, $t13)[1];
$t14 = ($l12 !== 100);
if ($t14) { break 2; }
f337($l1);
$t15 = $l1 + 296; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$l11 = ord($__astroPHP_M[$t15]);
$t16 = ($l10 !== $l11);
if ($t16) { break 1; }
$l12 = 255;
$t17 = (($l9 & 255) === 255);
if ($t17) { break 7; }
$t18 = $l1 + 553; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$t19 = (ord($__astroPHP_M[$t18])) & 64;
if ($t19) { break 6; }
$t20 = f338(($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF));
f306(($l1 + 320) & 0xFFFFFFFF, $t20);
break 6;
} while (false);
do {
$t21 = (($l9 & 255) === 255);
if ($t21) { break 1; }
$t22 = f339($l14, $l13);
f267($l1, $t22);
break 6;
} while (false);
do {
$t23 = (($l11 & 255) === 102);
if ($t23) { break 1; }
f340(($l5 + 64) & 0xFFFFFFFF, $l1);
do {
$t24 = $l5 + 36; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = ($l6 !== (unpack('V', $__astroPHP_M, $t24)[1]));
if ($t25) { break 1; }
$t26 = f341(($l5 + 28) & 0xFFFFFFFF, $l6, 1);
$t27 = (($t26 & 255) !== 2);
if ($t27) { break 6; }
$t28 = $l5 + 28; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l7 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = $l5 + 32; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l6 = unpack('V', $__astroPHP_M, $t29)[1];
} while (false);
$l12 = ($l7 + (($l6 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t30 = $l5 + 88; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
$t31 = $l12 + 24; $t32 = unpack('P', $__astroPHP_M, $t30)[1]; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
__st64($__astroPHP_M, $t31, $t32);
$t33 = $l5 + 80; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
$t34 = $l12 + 16; $t35 = unpack('P', $__astroPHP_M, $t33)[1]; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
__st64($__astroPHP_M, $t34, $t35);
$t36 = $l5 + 72; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
$t37 = $l12 + 8; $t38 = unpack('P', $__astroPHP_M, $t36)[1]; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
__st64($__astroPHP_M, $t37, $t38);
$t39 = $l5 + 64; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
$t40 = $l12; $t41 = unpack('P', $__astroPHP_M, $t39)[1]; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
__st64($__astroPHP_M, $t40, $t41);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$t42 = $l5 + 32; $t43 = $l6; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$l8 = 0;
continue 4;
} while (false);
f342(($l5 + 44) & 0xFFFFFFFF, $l1);
$l8 = 0;
$t44 = $l5 + 52; if ($t44 < 0 || $t44 + 1 > $__astroPHP_N) __oob($t44);
$l9 = ord($__astroPHP_M[$t44]);
$t45 = $l5 + 48; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l13 = unpack('V', $__astroPHP_M, $t45)[1];
$t46 = $l5 + 44; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l14 = unpack('V', $__astroPHP_M, $t46)[1];
continue 2;
} while (false);
break;
}
break;
}
f295(($l5 + 16) & 0xFFFFFFFF, $l2);
f295(($l5 + 8) & 0xFFFFFFFF, $l11);
$t47 = $l5 + 16; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$t48 = $l5 + 20; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$t49 = $l5 + 8; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$t50 = $l5 + 12; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$t51 = f296(unpack('V', $__astroPHP_M, $t47)[1], unpack('V', $__astroPHP_M, $t48)[1], 1066748, 1, unpack('V', $__astroPHP_M, $t49)[1], unpack('V', $__astroPHP_M, $t50)[1], ($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF), $l3, $l4);
f267($l1, $t51);
break 2;
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = $l9;
} while (false);
$t52 = $l5 + 36; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
$t53 = $l0 + 8; $t54 = unpack('P', $__astroPHP_M, $t52)[1]; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
__st64($__astroPHP_M, $t53, $t54);
$t55 = $l5 + 28; if ($t55 < 0 || $t55 + 8 > $__astroPHP_N) __oob($t55);
$t56 = $l0; $t57 = unpack('P', $__astroPHP_M, $t55)[1]; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
__st64($__astroPHP_M, $t56, $t57);
$t58 = $l5 + 53; if ($t58 < 0 || $t58 + 8 > $__astroPHP_N) __oob($t58);
$t59 = $l0 + 25; $t60 = unpack('P', $__astroPHP_M, $t58)[1]; if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
__st64($__astroPHP_M, $t59, $t60);
$t61 = $l5 + 60; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$t62 = $l0 + 32; $t63 = unpack('V', $__astroPHP_M, $t61)[1]; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l0 + 24; $t65 = $l12; if ($t64 < 0 || $t64 + 1 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255);
$t66 = $l0 + 20; $t67 = $l13; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l0 + 16; $t69 = $l14; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$__astroPHP_G0 = ($l5 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f337($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
f297($l0, ord($__astroPHP_M[$t0]));
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f338($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f939(1074671, 35, $l0, $l1);
return $t0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f339($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1073783, 54);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f340($l0, $l1) {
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
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = f353($l4);
$l5 = $t2;
f1027(($l2 + 16) & 0xFFFFFFFF, $l1);
$t3 = $l2 + 24; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l6 = ord($__astroPHP_M[$t3]);
$t4 = $l2 + 20; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l7 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = $l2 + 16; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$l8 = ord($__astroPHP_M[$t5]);
do {
do {
do {
$t6 = ($l5 === 0);
if ($t6) { break 1; }
$t7 = $l1 + 296; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$t8 = ((ord($__astroPHP_M[$t7])) === 99);
if ($t8) { break 1; }
do {
$t9 = (($l8 & 255) !== 64);
if ($t9) { break 1; }
$t10 = $l1 + 553; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$t11 = $l7; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = $l7 + 4; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
f837($l1, $l4, ord($__astroPHP_M[$t10]), unpack('V', $__astroPHP_M, $t11)[1], unpack('V', $__astroPHP_M, $t12)[1]);
$t13 = $l7 + 4; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l5 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = $l7; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l4 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l1 + 544; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l9 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = $l7 + 16; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = $l2 + 24; $t18 = unpack('V', $__astroPHP_M, $t16)[1]; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l7 + 8; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$t20 = $l2 + 16; $t21 = unpack('P', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__st64($__astroPHP_M, $t20, $t21);
$t22 = f410($l9, $l4, $l5, ($l2 + 16) & 0xFFFFFFFF);
$l4 = $t22;
$l5 = 1;
$t23 = $l1 + 553; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$l10 = ord($__astroPHP_M[$t23]);
$t24 = $l1 + 553; $t25 = $l10 | 1; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255);
f1099(($l2 + 8) & 0xFFFFFFFF, $l1, $l3, 0, $l4);
$t26 = $l2 + 12; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l4 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = $l2 + 8; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$l9 = ord($__astroPHP_M[$t27]);
$t28 = $l1 + 553; $t29 = $l10; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255);
break 3;
} while (false);
f254($l0, $l1);
break 3;
} while (false);
f283($l1, 99);
f1103($l2, $l1);
$l5 = 0;
$t30 = $l2 + 4; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l4 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = $l2; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$l9 = ord($__astroPHP_M[$t31]);
} while (false);
$t32 = $l0 + 29; $t33 = $l6; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255);
$t34 = $l0 + 28; $t35 = $l5; if ($t34 < 0 || $t34 + 1 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255);
$t36 = $l0 + 24; $t37 = 4294967295; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l0 + 16; $t39 = $l9; if ($t38 < 0 || $t38 + 1 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255);
$t40 = $l0 + 12; $t41 = $l7; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l0 + 8; $t43 = $l8; if ($t42 < 0 || $t42 + 1 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255);
$t44 = $l0; $t45 = $l3; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l0 + 20; $t47 = $l4; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l1 + 548; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$t49 = $l0 + 4; $t50 = unpack('V', $__astroPHP_M, $t48)[1]; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f341($l0, $l1, $l2) {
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
$t2 = ($l2 > 67108863);
if ($t2) { break 1; }
$l3 = ($l2 << (5 & 31)) & 0xFFFFFFFF;
do {
do {
$t3 = ($l4 === 0);
if ($t3) { break 1; }
$t4 = $l0 + 12; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l0; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = f2664(unpack('V', $__astroPHP_M, $t4)[1], unpack('V', $__astroPHP_M, $t5)[1], 4, ($l4 << (5 & 31)) & 0xFFFFFFFF, 4, $l3);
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

function f342($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l8 = unpack('P', $__astroPHP_M, $t0)[1];
f337($l1);
$t1 = $l1 + 288; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
f961(($l2 + 8) & 0xFFFFFFFF, $l1);
$t2 = $l1 + 552; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l4 = ord($__astroPHP_M[$t2]);
$t3 = $l2 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l5 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l2 + 8; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$l6 = ord($__astroPHP_M[$t4]);
do {
do {
do {
do {
$t5 = $l1 + 296; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$t6 = (((((unpack('P', $__astroPHP_M, $t5)[1]) & 0xFFFFFFFF)) & 255) !== 126);
if ($t6) { break 1; }
$t7 = $l4 & 1;
if ($t7) { break 2; }
} while (false);
$t8 = (($l4 & 1) === 0);
if ($t8) { break 3; }
break 2;
} while (false);
$t9 = $l1 + 288; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l9 = unpack('P', $__astroPHP_M, $t9)[1];
f337($l1);
$t10 = f1100(($l9 & 0xFFFFFFFF), ((__shru64($l9, 32)) & 0xFFFFFFFF));
f306(($l1 + 320) & 0xFFFFFFFF, $t10);
$t11 = $l1 + 552; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$t12 = ((ord($__astroPHP_M[$t11])) === 0);
if ($t12) { break 2; }
} while (false);
$t13 = $l1 + 296; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$t14 = ((ord($__astroPHP_M[$t13])) !== 99);
if ($t14) { break 1; }
$t15 = f963($l1);
$l4 = $t15;
$t16 = ($l4 === 0);
if ($t16) { break 1; }
$t17 = $l4; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = $l4 + 4; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = f1101(unpack('V', $__astroPHP_M, $t17)[1], unpack('V', $__astroPHP_M, $t18)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t19);
} while (false);
$t20 = $l1 + 553; if ($t20 < 0 || $t20 + 1 > $__astroPHP_N) __oob($t20);
$l7 = ord($__astroPHP_M[$t20]);
$t21 = $l1 + 553; $t22 = $l7 | 1; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255);
f1099($l2, $l1, $l3, $l6, $l5);
$t23 = $l2 + 4; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l3 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = $l2; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$l4 = ord($__astroPHP_M[$t24]);
$t25 = $l1 + 553; $t26 = $l7; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255);
do {
$t27 = ($l4 !== 3);
if ($t27) { break 1; }
$t28 = $l3; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = $l3 + 4; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = f1102(unpack('V', $__astroPHP_M, $t28)[1], unpack('V', $__astroPHP_M, $t29)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t30);
} while (false);
$t31 = $l0 + 16; $t32 = 4294967295; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l0 + 12; $t34 = $l3; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l0 + 8; $t36 = $l4; if ($t35 < 0 || $t35 + 1 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255);
$t37 = $l0; $t38 = $l8; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l1 + 548; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$t40 = $l0 + 4; $t41 = unpack('V', $__astroPHP_M, $t39)[1]; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f343($l0, $l1, $l2, $l3, $l4) {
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
$l6 = 0;
$t0 = $l5 + 36; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l5 + 28; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l5 + 40; $t6 = unpack('V', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
$l7 = 4;
$l8 = 1;
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l9 = 255;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l10 = $l2 & 255;
$t7 = $l1 + 296; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$l11 = ((unpack('P', $__astroPHP_M, $t7)[1]) & 0xFFFFFFFF);
$l12 = $l11 & 255;
$t8 = ($l10 === $l12);
if ($t8) { break 4; }
$t9 = ($l12 < 2);
if ($t9) { break 4; }
$t10 = $l1 + 312; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = unpack('V', $__astroPHP_M, $t10)[1];
if ($t11) { break 4; }
do {
do {
$t12 = $l8 & 1;
if ($t12) { break 1; }
$t13 = $l1 + 288; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
$l15 = unpack('P', $__astroPHP_M, $t13)[1];
$t14 = ($l12 !== 100);
if ($t14) { break 2; }
f337($l1);
$t15 = $l1 + 296; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$l11 = ord($__astroPHP_M[$t15]);
$t16 = ($l10 !== $l11);
if ($t16) { break 1; }
$l12 = 255;
$t17 = (($l9 & 255) === 255);
if ($t17) { break 7; }
$t18 = $l1 + 553; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$t19 = (ord($__astroPHP_M[$t18])) & 64;
if ($t19) { break 6; }
$t20 = f338(($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF));
f306(($l1 + 320) & 0xFFFFFFFF, $t20);
break 6;
} while (false);
do {
$t21 = (($l9 & 255) === 255);
if ($t21) { break 1; }
$t22 = f339($l14, $l13);
f267($l1, $t22);
break 6;
} while (false);
do {
$t23 = (($l11 & 255) === 102);
if ($t23) { break 1; }
f344($l5, $l1);
$t24 = $l5 + 4; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l12 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = $l5; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$l11 = ord($__astroPHP_M[$t25]);
do {
$t26 = $l5 + 36; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = ($l6 !== (unpack('V', $__astroPHP_M, $t26)[1]));
if ($t27) { break 1; }
$t28 = f292(($l5 + 28) & 0xFFFFFFFF, $l6, 1);
$t29 = (($t28 & 255) !== 2);
if ($t29) { break 6; }
$t30 = $l5 + 28; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l7 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = $l5 + 32; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l6 = unpack('V', $__astroPHP_M, $t31)[1];
} while (false);
$l9 = ($l7 + (($l6 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t32 = $l9 + 4; $t33 = $l12; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l9; $t35 = $l11; if ($t34 < 0 || $t34 + 1 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$t36 = $l5 + 32; $t37 = $l6; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$l8 = 0;
continue 4;
} while (false);
f342(($l5 + 44) & 0xFFFFFFFF, $l1);
$l8 = 0;
$t38 = $l5 + 52; if ($t38 < 0 || $t38 + 1 > $__astroPHP_N) __oob($t38);
$l9 = ord($__astroPHP_M[$t38]);
$t39 = $l5 + 48; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l13 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = $l5 + 44; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l14 = unpack('V', $__astroPHP_M, $t40)[1];
continue 2;
} while (false);
break;
}
break;
}
f295(($l5 + 16) & 0xFFFFFFFF, $l2);
f295(($l5 + 8) & 0xFFFFFFFF, $l11);
$t41 = $l5 + 16; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$t42 = $l5 + 20; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = $l5 + 8; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = $l5 + 12; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$t45 = f296(unpack('V', $__astroPHP_M, $t41)[1], unpack('V', $__astroPHP_M, $t42)[1], 1066748, 1, unpack('V', $__astroPHP_M, $t43)[1], unpack('V', $__astroPHP_M, $t44)[1], ($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF), $l3, $l4);
f267($l1, $t45);
break 2;
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = $l9;
} while (false);
$t46 = $l5 + 36; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
$t47 = $l0 + 8; $t48 = unpack('P', $__astroPHP_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
__st64($__astroPHP_M, $t47, $t48);
$t49 = $l5 + 28; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
$t50 = $l0; $t51 = unpack('P', $__astroPHP_M, $t49)[1]; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
__st64($__astroPHP_M, $t50, $t51);
$t52 = $l5 + 53; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
$t53 = $l0 + 25; $t54 = unpack('P', $__astroPHP_M, $t52)[1]; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
__st64($__astroPHP_M, $t53, $t54);
$t55 = $l5 + 60; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$t56 = $l0 + 32; $t57 = unpack('V', $__astroPHP_M, $t55)[1]; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l0 + 24; $t59 = $l12; if ($t58 < 0 || $t58 + 1 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255);
$t60 = $l0 + 20; $t61 = $l13; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l0 + 16; $t63 = $l14; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$__astroPHP_G0 = ($l5 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f344($l0, $l1) {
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
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) !== 100);
if ($t1) { break 1; }
$l1 = 255;
$l3 = 0;
break 2;
} while (false);
f1103(($l2 + 8) & 0xFFFFFFFF, $l1);
$t2 = $l2 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l2 + 8; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l1 = ord($__astroPHP_M[$t3]);
} while (false);
$t4 = $l0 + 4; $t5 = $l3; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0; $t7 = $l1; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f345($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
f346($l1, $l0);
$t0 = f347($l0);
$l2 = $t0;
f348($l0, $l1);
$__astroPHP_G0 = ($l1 + 80) & 0xFFFFFFFF;
return $l2 & 255;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f346($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$t1 = $l0 + 56; $t2 = unpack('P', $__astroPHP_M, $t0)[1]; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
__st64($__astroPHP_M, $t1, $t2);
$t3 = $l1 + 288; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$t4 = $l0 + 48; $t5 = unpack('P', $__astroPHP_M, $t3)[1]; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
__st64($__astroPHP_M, $t4, $t5);
$t6 = $l1 + 72; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$t7 = $l0 + 8; $t8 = unpack('P', $__astroPHP_M, $t6)[1]; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
__st64($__astroPHP_M, $t7, $t8);
$t9 = $l1 + 64; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l0; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l1 + 312; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$l2 = unpack('P', $__astroPHP_M, $t12)[1];
$t13 = $l1 + 312; $t14 = 0; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l1 + 328; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = $l0 + 76; $t17 = unpack('V', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l1 + 548; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l0 + 72; $t20 = unpack('V', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l1 + 206; if ($t21 < 0 || $t21 + 2 > $__astroPHP_N) __oob($t21);
$t22 = $l0 + 36; $t23 = (ord($__astroPHP_M[$t21]) | (ord($__astroPHP_M[$t21 + 1]) << 8)); if ($t22 < 0 || $t22 + 2 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255);
$t24 = $l1 + 36; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = $l0 + 32; $t26 = unpack('V', $__astroPHP_M, $t24)[1]; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l1 + 56; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = $l0 + 28; $t29 = unpack('V', $__astroPHP_M, $t27)[1]; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l1 + 160; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l1 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = $l0 + 20; $t32 = $l1; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l0 + 16; $t34 = ($l1) ? 2147483649 : 2147483648; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l0 + 64; $t36 = $l2; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
__st64($__astroPHP_M, $t35, $t36);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f347($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$t0 = f334($l0, 39);
$l1 = $t0;
$t1 = $l0 + 296; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
$l5 = unpack('P', $__astroPHP_M, $t1)[1];
do {
do {
do {
$t2 = $l1;
if ($t2) { break 1; }
$l2 = ($l5 & 0xFFFFFFFF);
break 2;
} while (false);
$l3 = 1;
$t3 = (($l5 & 256) !== 0);
if ($t3) { break 2; }
$l2 = ($l5 & 0xFFFFFFFF);
$t4 = (($l2 & 255) + 4294967189) & 0xFFFFFFFF;
if ($t4 === 0) { break 1; } elseif ($t4 === 1) { break 2; } elseif ($t4 === 2) { break 2; } elseif ($t4 === 3) { break 1; } else { break 2; }
} while (false);
f337($l0);
$t5 = $l0 + 296; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$l1 = ord($__astroPHP_M[$t5]);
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
$t6 = (($l2 & 255) + 4294967189) & 0xFFFFFFFF;
if ($t6 === 0) { break 2; } elseif ($t6 === 1) { break 1; } elseif ($t6 === 2) { break 1; } elseif ($t6 === 3) { break 3; } else { break 1; }
} while (false);
f2953(1063889, 40, 1065824);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = 1;
$t7 = f353($l1);
$l2 = $t7;
do {
$t8 = (($l1 & 255) === 10);
if ($t8) { break 1; }
$t9 = ($l2 === 0);
if ($t9) { break 17; }
} while (false);
$t10 = $l0 + 542; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$t11 = ord($__astroPHP_M[$t10]);
if ($t11) { break 2; }
$s0 = 2;
return $s0;
} while (false);
$l3 = 2;
$l2 = $l1 & 255;
$t12 = ((($l2 + 4294967188) & 0xFFFFFFFF) < 2);
if ($t12) { break 15; }
$t13 = ($l2 === 102);
if ($t13) { break 2; }
$t14 = ($l2 === 133);
if ($t14) { break 3; }
f337($l0);
$t15 = $l0 + 296; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$l3 = ord($__astroPHP_M[$t15]);
$t16 = f985($l1);
$l2 = $t16;
$l4 = $l1 & 255;
$t17 = ($l4 === 39);
if ($t17) { break 8; }
$t18 = $l2;
if ($t18) { break 6; }
break 8;
} while (false);
f352($l0, 10);
f337($l0);
do {
$t19 = $l0 + 296; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$l1 = ord($__astroPHP_M[$t19]);
$t20 = ($l1 + 4294967196) & 0xFFFFFFFF;
if ($t20 === 0) { break 7; } elseif ($t20 === 1) { break 15; } elseif ($t20 === 2) { break 15; } elseif ($t20 === 3) { break 7; } else { break 1; }
} while (false);
$t21 = ($l1 !== 19);
if ($t21) { break 14; }
f337($l0);
$t22 = $l0 + 296; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$l0 = ord($__astroPHP_M[$t22]);
$t23 = ($l0 === 103);
if ($t23) { break 14; }
$t24 = ($l0 === 130);
if ($t24) { break 14; }
$t25 = ($l0 === 141);
if ($t25) { break 14; }
$t26 = f353($l0);
$s0 = ($t26) ? 2 : 0;
return $s0;
} while (false);
f337($l0);
$t27 = $l0 + 296; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$l0 = ord($__astroPHP_M[$t27]);
$t28 = ($l0 !== 4);
if ($t28) { break 2; }
break 5;
} while (false);
f337($l0);
$t29 = $l0 + 296; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$l1 = ord($__astroPHP_M[$t29]);
$t30 = ($l1 === 99);
if ($t30) { break 2; }
$t31 = ($l1 === 109);
if ($t31) { break 4; }
$t32 = ($l1 === 148);
if ($t32) { break 4; }
break 6;
} while (false);
$t33 = f905($l0);
$s0 = ($t33) ? 1 : 2;
return $s0;
} while (false);
$t34 = $l0 + 552; if ($t34 < 0 || $t34 + 1 > $__astroPHP_N) __oob($t34);
$s0 = ((ord($__astroPHP_M[$t34])) + 1) & 0xFFFFFFFF;
return $s0;
} while (false);
$t35 = f353($l3);
$t36 = ($t35 === 0);
if ($t36) { break 2; }
$s0 = (int)((($l3 & 255) === 50));
return $s0;
} while (false);
$s0 = 0;
return $s0;
} while (false);
$t37 = f353($l1);
$l1 = $t37;
do {
$t38 = ($l4 === 31);
if ($t38) { break 1; }
$t39 = ($l1 === 0);
if ($t39) { break 2; }
} while (false);
$l1 = 1;
$l3 = $l3 & 255;
$t40 = ($l3 + 4294967197) & 0xFFFFFFFF;
if ($t40 === 0) { break 5; } elseif ($t40 === 1) { break 3; } elseif ($t40 === 2) { break 6; } elseif ($t40 === 3) { break 6; } elseif ($t40 === 4) { break 3; } else { break 2; }
} while (false);
$s0 = 1;
return $s0;
} while (false);
$t41 = ($l3 === 126);
if ($t41) { break 2; }
$t42 = ($l3 !== 133);
if ($t42) { break 4; }
} while (false);
$l1 = 2;
break 3;
} while (false);
f337($l0);
$l3 = 0;
$t43 = $l0 + 296; if ($t43 < 0 || $t43 + 1 > $__astroPHP_N) __oob($t43);
$l0 = ord($__astroPHP_M[$t43]);
$t44 = ((($l0 + 4294967197) & 0xFFFFFFFF) < 2);
if ($t44) { break 3; }
$t45 = ($l0 === 103);
if ($t45) { break 3; }
$t46 = ($l0 === 133);
if ($t46) { break 3; }
break 2;
} while (false);
$l1 = 0;
} while (false);
$l3 = $l1;
} while (false);
return $l3;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f348($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$t0 = $l1 + 64; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l2 = unpack('P', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 76; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l5 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l1 + 72; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l6 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l1 + 48; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$l3 = unpack('P', $__astroPHP_M, $t3)[1];
$t4 = $l1 + 56; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l4 = unpack('P', $__astroPHP_M, $t4)[1];
f765($l0, $l1);
$t5 = $l0 + 296; $t6 = $l4; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
__st64($__astroPHP_M, $t5, $t6);
$t7 = $l0 + 288; $t8 = $l3; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
__st64($__astroPHP_M, $t7, $t8);
$t9 = $l0 + 548; $t10 = $l6; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
f774(($l0 + 320) & 0xFFFFFFFF, $l5);
f542(($l0 + 312) & 0xFFFFFFFF);
$t11 = $l0 + 312; $t12 = $l2; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
__st64($__astroPHP_M, $t11, $t12);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f349($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
f346($l1, $l0);
$t0 = f350($l0, 0);
$l2 = $t0;
f348($l0, $l1);
$__astroPHP_G0 = ($l1 + 80) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f350($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
f337($l0);
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l2 = unpack('P', $__astroPHP_M, $t0)[1];
$l3 = ($l2 & 0xFFFFFFFF);
do {
do {
do {
do {
do {
do {
$t1 = $l0 + 552; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ord($__astroPHP_M[$t1]);
if ($t2) { break 1; }
$t3 = $l1;
if ($t3) { break 2; }
$t4 = (($l2 & 256) === 0);
if ($t4) { break 5; }
break 6;
} while (false);
$l4 = ((__shru64(($l2 & 256), 8)) & 0xFFFFFFFF);
$t5 = $l1;
if ($t5) { break 2; }
break 3;
} while (false);
$t6 = (($l3 & 255) === 43);
if ($t6) { break 4; }
$l4 = ((__shru64(($l2 & 256), 8)) & 0xFFFFFFFF);
} while (false);
$t7 = (($l3 & 255) !== 141);
if ($t7) { break 1; }
do {
$t8 = $l0 + 540; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = f2791(unpack('V', $__astroPHP_M, $t8)[1]);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
$l3 = 141;
break 2;
} while (false);
$s0 = $l4 ^ 1;
return $s0;
} while (false);
$t11 = $l4;
if ($t11) { break 2; }
} while (false);
$t12 = f843($l3);
$s0 = $t12;
return $s0;
} while (false);
return 0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f351($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
f346($l1, $l0);
f352($l0, 39);
$l2 = 0;
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l3 = unpack('P', $__astroPHP_M, $t0)[1];
$t1 = (($l3 & 256) !== 0);
if ($t1) { break 1; }
$t2 = f353(($l3 & 0xFFFFFFFF));
$t3 = ($t2 === 0);
if ($t3) { break 1; }
f337($l0);
$t4 = $l0 + 296; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$l2 = (int)(((ord($__astroPHP_M[$t4])) === 148));
} while (false);
f348($l0, $l1);
$__astroPHP_G0 = ($l1 + 80) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f352($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = (($l1 & 255) !== (ord($__astroPHP_M[$t0])));
if ($t1) { break 1; }
f297($l0, $l1);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f353($l0) {
\AstroPHP\Internal\Budget::enter();
try {
$l1 = 0;
$l1 = $l0 & 255;
$t0 = f877($l0);
return (((int)(($l1 === 5))) | ((int)(($l1 === 88)))) | $t0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f354($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
f346($l1, $l0);
f337($l0);
f337($l0);
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l2 = ord($__astroPHP_M[$t0]);
f348($l0, $l1);
$__astroPHP_G0 = ($l1 + 80) & 0xFFFFFFFF;
return (int)(($l2 === 40));
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f355($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
f346($l1, $l0);
f337($l0);
$l2 = 0;
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l3 = unpack('P', $__astroPHP_M, $t0)[1];
$t1 = (($l3 & 256) !== 0);
if ($t1) { break 1; }
$t2 = (((($l3 & 0xFFFFFFFF)) & 255) !== 75);
if ($t2) { break 1; }
f337($l0);
$t3 = $l0 + 297; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l2 = (int)((((ord($__astroPHP_M[$t3])) & 1) === 0));
} while (false);
f348($l0, $l1);
$__astroPHP_G0 = ($l1 + 80) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f356($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l1 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
f346($l1, $l0);
f337($l0);
$l2 = 0;
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l4 = unpack('P', $__astroPHP_M, $t0)[1];
$t1 = (($l4 & 256) !== 0);
if ($t1) { break 1; }
do {
$l3 = ($l4 & 0xFFFFFFFF);
$t2 = (($l3 & 255) === 43);
if ($t2) { break 1; }
$t3 = f353($l3);
$l2 = $t3;
break 2;
} while (false);
f337($l0);
do {
do {
$t4 = $l0 + 296; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$l3 = ord($__astroPHP_M[$t4]);
$t5 = ($l3 + 4294967197) & 0xFFFFFFFF;
if ($t5 === 0) { break 2; } elseif ($t5 === 1) { break 3; } elseif ($t5 === 2) { break 3; } elseif ($t5 === 3) { break 3; } elseif ($t5 === 4) { break 2; } else { break 1; }
} while (false);
$t6 = ($l3 !== 134);
if ($t6) { break 2; }
} while (false);
$l2 = 1;
} while (false);
f348($l0, $l1);
$__astroPHP_G0 = ($l1 + 80) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f357($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
f346($l1, $l0);
f352($l0, 51);
$t0 = f358($l0);
$l2 = $t0;
f348($l0, $l1);
$__astroPHP_G0 = ($l1 + 80) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f358($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l1 = unpack('P', $__astroPHP_M, $t0)[1];
return ((int)((((((($l1 & 0xFFFFFFFF)) + 4294967292) & 0xFFFFFFFF) & 255) < 88))) & ((int)((($l1 & 256) === 0)));
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f359($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
f346($l1, $l0);
$t0 = f360($l0);
$l2 = $t0;
f348($l0, $l1);
$__astroPHP_G0 = ($l1 + 80) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f360($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
f337($l0);
$l1 = 0;
do {
$t0 = $l0 + 297; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = (ord($__astroPHP_M[$t0])) & 1;
if ($t1) { break 1; }
$t2 = f334($l0, 75);
$t3 = ($t2 === 0);
if ($t3) { break 1; }
$t4 = $l0 + 296; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l2 = unpack('P', $__astroPHP_M, $t4)[1];
$t5 = f353(($l2 & 0xFFFFFFFF));
$t6 = ($t5 === 0);
if ($t6) { break 1; }
$l1 = (int)((($l2 & 256) === 0));
} while (false);
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f361($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
f346($l1, $l0);
$t0 = f362($l0);
$l2 = $t0;
f348($l0, $l1);
$__astroPHP_G0 = ($l1 + 80) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f362($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
f337($l0);
$l1 = 65;
do {
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l2 = ord($__astroPHP_M[$t0]);
$t1 = ($l2 === 112);
if ($t1) { break 1; }
$t2 = ($l2 === 123);
if ($t2) { break 1; }
f352($l0, 65);
$l1 = 25;
$t3 = f334($l0, 108);
$t4 = $t3;
if ($t4) { break 1; }
$l2 = 0;
$t5 = $l0 + 296; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$t6 = (((((ord($__astroPHP_M[$t5])) + 4294967292) & 0xFFFFFFFF) & 255) < 88);
if ($t6) { break 2; }
} while (false);
f337($l0);
$t7 = $l0 + 296; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l2 = (int)(($l1 === (ord($__astroPHP_M[$t7]))));
} while (false);
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f363($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
f346($l1, $l0);
$t0 = f364($l0);
$l2 = $t0;
f348($l0, $l1);
$__astroPHP_G0 = ($l1 + 80) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f364($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
f337($l0);
f352($l0, 126);
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
return (int)(((ord($__astroPHP_M[$t0])) === 99));
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f365($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
f346($l1, $l0);
$t0 = f366($l0);
$l2 = $t0;
f348($l0, $l1);
$__astroPHP_G0 = ($l1 + 80) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f366($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
f337($l0);
$l1 = 1;
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ((ord($__astroPHP_M[$t0])) === 133);
if ($t1) { break 1; }
$t2 = f1194($l0, 0);
$t3 = $t2;
if ($t3) { break 1; }
$t4 = f1159($l0, 0);
$l1 = $t4;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f367($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
f346($l1, $l0);
$t0 = f368($l0);
$l2 = $t0;
f348($l0, $l1);
$__astroPHP_G0 = ($l1 + 80) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f368($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
f337($l0);
do {
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l1 = ord($__astroPHP_M[$t0]);
$t1 = ($l1 === 102);
if ($t1) { break 1; }
$t2 = ($l1 === 108);
if ($t2) { break 1; }
do {
do {
do {
$t3 = f985($l1);
$t4 = $t3;
if ($t4) { break 1; }
$l2 = 0;
$t5 = f877($l1);
$t6 = $t5;
if ($t6) { break 2; }
break 5;
} while (false);
f337($l0);
$t7 = $l0 + 296; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l1 = ord($__astroPHP_M[$t7]);
$t8 = f877($l1);
$t9 = ($t8 === 0);
if ($t9) { break 2; }
break 3;
} while (false);
f337($l0);
$t10 = $l0 + 296; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$l1 = ord($__astroPHP_M[$t10]);
} while (false);
$t11 = (((($l1 + 4294967197) & 0xFFFFFFFF) & 255) < 2);
if ($t11) { break 1; }
$l2 = 0;
$t12 = (($l1 & 255) !== 126);
if ($t12) { break 2; }
f337($l0);
$t13 = $l0 + 296; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$l0 = ord($__astroPHP_M[$t13]);
$t14 = ((($l0 + 4294967197) & 0xFFFFFFFF) < 2);
if ($t14) { break 1; }
$t15 = ($l0 !== 131);
if ($t15) { break 2; }
} while (false);
$s0 = 1;
return $s0;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f369($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
f346($l1, $l0);
$t0 = f370($l0);
$l2 = $t0;
f348($l0, $l1);
$__astroPHP_G0 = ($l1 + 80) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f370($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = 0;
do {
do {
do {
do {
do {
do {
do {
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l2 = ord($__astroPHP_M[$t0]);
$t1 = ($l2 + 4294967235) & 0xFFFFFFFF;
if ($t1 === 0) { break 5; } elseif ($t1 === 1) { break 5; } elseif ($t1 === 2) { break 9; } elseif ($t1 === 3) { break 9; } elseif ($t1 === 4) { break 2; } elseif ($t1 === 5) { break 9; } elseif ($t1 === 6) { break 9; } elseif ($t1 === 7) { break 9; } elseif ($t1 === 8) { break 9; } elseif ($t1 === 9) { break 9; } elseif ($t1 === 10) { break 9; } elseif ($t1 === 11) { break 6; } elseif ($t1 === 12) { break 9; } elseif ($t1 === 13) { break 9; } elseif ($t1 === 14) { break 9; } elseif ($t1 === 15) { break 9; } elseif ($t1 === 16) { break 3; } elseif ($t1 === 17) { break 9; } elseif ($t1 === 18) { break 9; } elseif ($t1 === 19) { break 9; } elseif ($t1 === 20) { break 6; } elseif ($t1 === 21) { break 4; } elseif ($t1 === 22) { break 9; } elseif ($t1 === 23) { break 2; } elseif ($t1 === 24) { break 2; } elseif ($t1 === 25) { break 2; } elseif ($t1 === 26) { break 7; } else { break 1; }
} while (false);
do {
$t2 = ($l2 + 4294967250) & 0xFFFFFFFF;
if ($t2 === 0) { break 2; } elseif ($t2 === 1) { break 9; } elseif ($t2 === 2) { break 9; } elseif ($t2 === 3) { break 2; } else { break 1; }
} while (false);
do {
do {
do {
$t3 = ($l2 + 4294967279) & 0xFFFFFFFF;
if ($t3 === 0) { break 6; } elseif ($t3 === 1) { break 2; } elseif ($t3 === 2) { break 11; } elseif ($t3 === 3) { break 11; } elseif ($t3 === 4) { break 11; } elseif ($t3 === 5) { break 6; } elseif ($t3 === 6) { break 11; } elseif ($t3 === 7) { break 3; } else { break 1; }
} while (false);
do {
$t4 = ($l2 + 4294967261) & 0xFFFFFFFF;
if ($t4 === 0) { break 6; } elseif ($t4 === 1) { break 11; } elseif ($t4 === 2) { break 11; } elseif ($t4 === 3) { break 11; } elseif ($t4 === 4) { break 4; } else { break 1; }
} while (false);
$t5 = ($l2 === 56);
if ($t5) { break 3; }
$t6 = ((($l2 + 4294967287) & 0xFFFFFFFF) < 2);
if ($t6) { break 5; }
break 10;
} while (false);
f337($l0);
f352($l0, 72);
$l1 = 1;
$t7 = $l0 + 296; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l2 = ord($__astroPHP_M[$t7]);
$t8 = ($l2 === 13);
if ($t8) { break 9; }
$t9 = ($l2 === 50);
if ($t9) { break 9; }
$t10 = ($l2 === 103);
if ($t10) { break 9; }
$t11 = ($l2 === 109);
if ($t11) { break 9; }
$t12 = ($l2 === 143);
if ($t12) { break 9; }
$t13 = ($l2 !== 168);
if ($t13) { continue 8; }
break 9;
} while (false);
f337($l0);
$l1 = 1;
$t14 = $l0 + 296; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$l0 = ord($__astroPHP_M[$t14]);
$t15 = ($l0 === 109);
if ($t15) { break 8; }
$t16 = ($l0 === 143);
if ($t16) { break 8; }
$t17 = ($l0 === 160);
if ($t17) { break 8; }
$t18 = f877($l0);
$s0 = $t18;
return $s0;
} while (false);
f337($l0);
$t19 = $l0 + 297; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$t20 = (((ord($__astroPHP_M[$t19])) & 1) === 0);
if ($t20) { continue 6; }
break 7;
} while (false);
f337($l0);
$t21 = $l0 + 296; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$l0 = ord($__astroPHP_M[$t21]);
$t22 = ($l0 === 4);
if ($t22) { break 1; }
$t23 = ($l0 === 18);
if ($t23) { break 1; }
$t24 = ($l0 !== 109);
if ($t24) { break 6; }
} while (false);
$l1 = 1;
break 5;
} while (false);
f337($l0);
$t25 = $l0 + 296; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
$l3 = unpack('P', $__astroPHP_M, $t25)[1];
$t26 = (((int)((($l3 & 256) === 0))) === 0);
if ($t26) { break 4; }
$l0 = ($l3 & 0xFFFFFFFF);
$t27 = f353($l0);
$s0 = $t27 | ((int)((($l0 & 255) === 160)));
return $s0;
} while (false);
f337($l0);
$t28 = $l0 + 296; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
$l3 = unpack('P', $__astroPHP_M, $t28)[1];
$t29 = f353(($l3 & 0xFFFFFFFF));
$t30 = ($t29 === 0);
if ($t30) { break 3; }
$s0 = (int)((($l3 & 256) === 0));
return $s0;
} while (false);
f337($l0);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f371($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l1 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
f346($l1, $l0);
$t0 = f372($l0);
$l2 = $t0;
f348($l0, $l1);
$__astroPHP_G0 = ($l1 + 80) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f372($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$t0 = $l0 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l1 = ord($__astroPHP_M[$t0]);
f337($l0);
do {
do {
do {
$l2 = ($l1 + 4294967255) & 0xFFFFFFFF;
$t1 = ($l2 > 5);
if ($t1) { break 1; }
$t2 = ((1 << ($l2 & 31)) & 0xFFFFFFFF) & 41;
if ($t2) { break 2; }
} while (false);
do {
$t3 = ($l1 === 10);
if ($t3) { break 1; }
$t4 = ($l1 === 87);
if ($t4) { break 2; }
$l1 = 0;
$t5 = f1336($l0);
$t6 = ($t5 === 0);
if ($t6) { break 3; }
$t7 = $l0 + 297; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$s0 = (int)((((ord($__astroPHP_M[$t7])) & 1) === 0));
return $s0;
} while (false);
$t8 = $l0 + 296; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$s0 = (int)(((ord($__astroPHP_M[$t8])) === 17));
return $s0;
} while (false);
$t9 = f1336($l0);
$l1 = $t9;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f373($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l1 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
f374($l1, $l0);
$t0 = $l0 + 553; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l2 = ord($__astroPHP_M[$t0]);
$t1 = f375($l0);
$l3 = $t1;
do {
do {
$t2 = $l0 + 312; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = ((unpack('V', $__astroPHP_M, $t2)[1]) === 0);
if ($t3) { break 1; }
$t4 = $l0 + 553; $t5 = $l2; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255);
f348($l0, $l1);
$l3 = 0;
break 2;
} while (false);
f376($l1);
} while (false);
$__astroPHP_G0 = ($l1 + 80) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f374($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
f771($l0, $l1);
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$t1 = $l0 + 56; $t2 = unpack('P', $__astroPHP_M, $t0)[1]; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
__st64($__astroPHP_M, $t1, $t2);
$t3 = $l1 + 288; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$t4 = $l0 + 48; $t5 = unpack('P', $__astroPHP_M, $t3)[1]; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
__st64($__astroPHP_M, $t4, $t5);
$t6 = $l1 + 312; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$l2 = unpack('P', $__astroPHP_M, $t6)[1];
$t7 = $l1 + 312; $t8 = 0; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l1 + 328; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = $l0 + 76; $t11 = unpack('V', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l1 + 548; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = $l0 + 72; $t14 = unpack('V', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0 + 64; $t16 = $l2; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
__st64($__astroPHP_M, $t15, $t16);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

