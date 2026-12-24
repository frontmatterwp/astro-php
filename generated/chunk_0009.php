<?php
namespace AstroPHP\Internal\Generated;
function f298($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l7 = ($__astroPHP_G0 - 144) & 0xFFFFFFFF;
$__astroPHP_G0 = $l7;
$t0 = $l7 + 36; $t1 = $l6; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$l6 = 0;
$t2 = $l7 + 48; $t3 = 0; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l7 + 40; $t5 = 4; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
__st64($__astroPHP_M, $t4, $t5);
$t6 = $l1 + 544; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = $l7 + 52; $t8 = unpack('V', $__astroPHP_M, $t6)[1]; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
do {
do {
do {
$t9 = $l1 + 296; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$l8 = ord($__astroPHP_M[$t9]);
$t10 = (($l2 & 255) === $l8);
if ($t10) { break 1; }
$t11 = ($l8 < 2);
if ($t11) { break 1; }
$t12 = $l1 + 312; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = ((unpack('V', $__astroPHP_M, $t12)[1]) === 0);
if ($t13) { break 2; }
} while (false);
$t14 = $l7 + 48; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
$t15 = $l0 + 8; $t16 = unpack('P', $__astroPHP_M, $t14)[1]; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
__st64($__astroPHP_M, $t15, $t16);
$t17 = $l7 + 40; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$t18 = $l0; $t19 = unpack('P', $__astroPHP_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
$l1 = 16;
break 2;
} while (false);
f299(($l7 + 56) & 0xFFFFFFFF, ($l7 + 36) & 0xFFFFFFFF, $l1);
f300(($l7 + 40) & 0xFFFFFFFF, ($l7 + 56) & 0xFFFFFFFF);
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
$l8 = $l2 & 255;
$t20 = $l1 + 296; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$l9 = ((unpack('P', $__astroPHP_M, $t20)[1]) & 0xFFFFFFFF);
$l6 = $l9 & 255;
$t21 = ($l8 === $l6);
if ($t21) { break 1; }
$t22 = ($l6 < 2);
if ($t22) { break 1; }
$t23 = $l1 + 312; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = ((unpack('V', $__astroPHP_M, $t23)[1]) === 0);
if ($t24) { break 2; }
} while (false);
$t25 = $l7 + 48; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
$t26 = $l0 + 8; $t27 = unpack('P', $__astroPHP_M, $t25)[1]; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
__st64($__astroPHP_M, $t26, $t27);
$t28 = $l7 + 40; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
$t29 = $l0; $t30 = unpack('P', $__astroPHP_M, $t28)[1]; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
__st64($__astroPHP_M, $t29, $t30);
break 3;
} while (false);
do {
$t31 = (($l3 & 255) === $l6);
if ($t31) { break 1; }
f295(($l7 + 24) & 0xFFFFFFFF, $l2);
f295(($l7 + 16) & 0xFFFFFFFF, $l3);
f295(($l7 + 8) & 0xFFFFFFFF, $l9);
$t32 = $l7 + 24; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = $l7 + 28; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = $l7 + 16; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = $l7 + 20; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = $l7 + 8; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = $l7 + 12; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = $l1 + 288; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
$l10 = unpack('P', $__astroPHP_M, $t38)[1];
$t39 = f296(unpack('V', $__astroPHP_M, $t32)[1], unpack('V', $__astroPHP_M, $t33)[1], unpack('V', $__astroPHP_M, $t34)[1], unpack('V', $__astroPHP_M, $t35)[1], unpack('V', $__astroPHP_M, $t36)[1], unpack('V', $__astroPHP_M, $t37)[1], ($l10 & 0xFFFFFFFF), ((__shru64($l10, 32)) & 0xFFFFFFFF), $l4, $l5);
f267($l1, $t39);
$t40 = $l7 + 48; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
$t41 = $l0 + 8; $t42 = unpack('P', $__astroPHP_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
__st64($__astroPHP_M, $t41, $t42);
$t43 = $l7 + 40; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
$t44 = $l0; $t45 = unpack('P', $__astroPHP_M, $t43)[1]; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
__st64($__astroPHP_M, $t44, $t45);
break 3;
} while (false);
f297($l1, $l3);
do {
$t46 = $l1 + 296; if ($t46 < 0 || $t46 + 1 > $__astroPHP_N) __oob($t46);
$t47 = ($l8 === (ord($__astroPHP_M[$t46])));
if ($t47) { break 1; }
f299(($l7 + 56) & 0xFFFFFFFF, ($l7 + 36) & 0xFFFFFFFF, $l1);
f300(($l7 + 40) & 0xFFFFFFFF, ($l7 + 56) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
$t48 = $l7 + 40; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
$t49 = $l0; $t50 = unpack('P', $__astroPHP_M, $t48)[1]; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
__st64($__astroPHP_M, $t49, $t50);
$t51 = $l7 + 48; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
$t52 = $l0 + 8; $t53 = unpack('P', $__astroPHP_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
__st64($__astroPHP_M, $t52, $t53);
$t54 = $l0 + 16; $t55 = 1; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l1 + 548; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l6 = ((unpack('V', $__astroPHP_M, $t56)[1]) + 4294967295) & 0xFFFFFFFF;
$l1 = 20;
break 2;
} while (false);
$l6 = 0;
$l1 = 16;
} while (false);
$t57 = (($l0 + $l1) & 0xFFFFFFFF); $t58 = $l6; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$__astroPHP_G0 = ($l7 + 144) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f299($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = (unpack('V', $__astroPHP_M, $t0)[1]); if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
f699($l0, $l2, ord($__astroPHP_M[$t1]));
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f300($l0, $l1) {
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
$t3 = f714($l0, $l2, 1);
$t4 = (($t3 & 255) !== 2);
if ($t4) { break 2; }
$t5 = $l0 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l2 = unpack('V', $__astroPHP_M, $t5)[1];
} while (false);
$t6 = $l0; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
__copy($__astroPHP_M, ((unpack('V', $__astroPHP_M, $t6)[1]) + (__mul32($l2, 88))) & 0xFFFFFFFF, $l1, 88);
$t7 = $l0 + 4; $t8 = ($l2 + 1) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
return;
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f301($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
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
$l8 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l8;
$l9 = 0;
$t0 = $l8 + 80; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l8 + 72; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l8 + 84; $t6 = unpack('V', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
do {
do {
$t7 = $l1 + 296; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l10 = ord($__astroPHP_M[$t7]);
$t8 = (($l2 & 255) === $l10);
if ($t8) { break 1; }
$t9 = ($l10 < 2);
if ($t9) { break 1; }
$t10 = $l1 + 312; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = unpack('V', $__astroPHP_M, $t10)[1];
if ($t11) { break 1; }
$l11 = ($l1 + 320) & 0xFFFFFFFF;
$l9 = 0;
$l12 = 4;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
f302(($l8 + 64) & 0xFFFFFFFF, $l1);
$t12 = $l8 + 68; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l13 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l8 + 92; $t14 = $l13; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l8 + 64; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$l10 = ord($__astroPHP_M[$t15]);
$t16 = $l8 + 88; $t17 = $l10; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255);
do {
do {
do {
do {
do {
do {
$t18 = ($l10 + 4294967232) & 0xFFFFFFFF;
if ($t18 === 0) { break 3; } elseif ($t18 === 1) { break 1; } else { break 2; }
} while (false);
do {
$t19 = $l13 + 8; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$l14 = ord($__astroPHP_M[$t19]);
$t20 = ($l14 === 14);
if ($t20) { break 1; }
$t21 = ($l14 !== 32);
if ($t21) { break 6; }
$t22 = $l13 + 12; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l14 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = $l14 + 8; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$t24 = ord($__astroPHP_M[$t23]);
if ($t24) { break 6; }
$t25 = $l14 + 12; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = f303(((unpack('V', $__astroPHP_M, $t25)[1]) + 8) & 0xFFFFFFFF, 1064876);
$t27 = ($t26 === 0);
if ($t27) { break 6; }
} while (false);
$l14 = $l6;
$t28 = $l6; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = ((unpack('V', $__astroPHP_M, $t28)[1]) === 0);
if ($t29) { break 4; }
$t30 = $l6 + 8; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l14 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = $l6 + 4; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l15 = unpack('V', $__astroPHP_M, $t31)[1];
f2577(($l8 + 56) & 0xFFFFFFFF, ($l8 + 88) & 0xFFFFFFFF);
$t32 = $l8 + 56; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = $l8 + 60; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = f304($l15, $l14, unpack('V', $__astroPHP_M, $t32)[1], unpack('V', $__astroPHP_M, $t33)[1]);
$l15 = $t34;
$l14 = $l6;
break 3;
} while (false);
do {
$l14 = (int)(($l10 === 24));
$t35 = ($l14 === 0);
if ($t35) { break 1; }
$t36 = $l13 + 44; if ($t36 < 0 || $t36 + 1 > $__astroPHP_N) __oob($t36);
$t37 = ord($__astroPHP_M[$t36]);
if ($t37) { break 2; }
} while (false);
do {
$t38 = $l7; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = ((unpack('V', $__astroPHP_M, $t38)[1]) !== 1);
if ($t39) { break 1; }
$t40 = $l7 + 8; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l15 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = $l7 + 4; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l16 = unpack('V', $__astroPHP_M, $t41)[1];
f2577(($l8 + 48) & 0xFFFFFFFF, ($l8 + 88) & 0xFFFFFFFF);
$t42 = $l8 + 48; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = $l8 + 52; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = f305(unpack('V', $__astroPHP_M, $t42)[1], unpack('V', $__astroPHP_M, $t43)[1], $l16, $l15);
f306($l11, $t44);
} while (false);
$t45 = ($l14 === 0);
if ($t45) { break 4; }
$t46 = $l13 + 44; if ($t46 < 0 || $t46 + 1 > $__astroPHP_N) __oob($t46);
$t47 = ((ord($__astroPHP_M[$t46])) !== 1);
if ($t47) { break 4; }
} while (false);
$l14 = $l7;
$t48 = $l6; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$t49 = ((unpack('V', $__astroPHP_M, $t48)[1]) === 0);
if ($t49) { break 2; }
$t50 = $l6 + 8; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l14 = unpack('V', $__astroPHP_M, $t50)[1];
$t51 = $l6 + 4; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l15 = unpack('V', $__astroPHP_M, $t51)[1];
f2577(($l8 + 40) & 0xFFFFFFFF, ($l8 + 88) & 0xFFFFFFFF);
$t52 = $l8 + 40; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$t53 = $l8 + 44; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = f307(unpack('V', $__astroPHP_M, $t52)[1], unpack('V', $__astroPHP_M, $t53)[1], $l15, $l14);
$l15 = $t54;
$l14 = $l7;
} while (false);
f306($l11, $l15);
} while (false);
f2577(($l8 + 32) & 0xFFFFFFFF, ($l8 + 88) & 0xFFFFFFFF);
$t55 = $l8 + 32; if ($t55 < 0 || $t55 + 8 > $__astroPHP_N) __oob($t55);
$t56 = $l14 + 4; $t57 = unpack('P', $__astroPHP_M, $t55)[1]; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
__st64($__astroPHP_M, $t56, $t57);
$t58 = $l14; $t59 = 1; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
} while (false);
do {
$t60 = $l8 + 80; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$t61 = ($l9 !== (unpack('V', $__astroPHP_M, $t60)[1]));
if ($t61) { break 1; }
$t62 = f292(($l8 + 72) & 0xFFFFFFFF, $l9, 1);
$t63 = (($t62 & 255) !== 2);
if ($t63) { break 3; }
$t64 = $l8 + 72; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l12 = unpack('V', $__astroPHP_M, $t64)[1];
$t65 = $l8 + 76; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$l9 = unpack('V', $__astroPHP_M, $t65)[1];
} while (false);
$l14 = ($l12 + (($l9 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t66 = $l14 + 4; $t67 = $l13; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l14; $t69 = $l10; if ($t68 < 0 || $t68 + 1 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255);
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$t70 = $l8 + 76; $t71 = $l9; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255); $__astroPHP_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroPHP_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroPHP_M[$t70 + 3] = chr(($t71 >> 24) & 255);
do {
do {
$l13 = $l2 & 255;
$t72 = $l1 + 296; if ($t72 < 0 || $t72 + 8 > $__astroPHP_N) __oob($t72);
$l14 = ((unpack('P', $__astroPHP_M, $t72)[1]) & 0xFFFFFFFF);
$l10 = $l14 & 255;
$t73 = ($l13 === $l10);
if ($t73) { break 1; }
$t74 = ($l10 < 2);
if ($t74) { break 1; }
$t75 = $l1 + 312; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$t76 = ((unpack('V', $__astroPHP_M, $t75)[1]) === 0);
if ($t76) { break 2; }
} while (false);
$t77 = $l8 + 80; if ($t77 < 0 || $t77 + 8 > $__astroPHP_N) __oob($t77);
$t78 = $l0 + 8; $t79 = unpack('P', $__astroPHP_M, $t77)[1]; if ($t78 < 0 || $t78 + 8 > $__astroPHP_N) __oob($t78);
__st64($__astroPHP_M, $t78, $t79);
$t80 = $l8 + 72; if ($t80 < 0 || $t80 + 8 > $__astroPHP_N) __oob($t80);
$t81 = $l0; $t82 = unpack('P', $__astroPHP_M, $t80)[1]; if ($t81 < 0 || $t81 + 8 > $__astroPHP_N) __oob($t81);
__st64($__astroPHP_M, $t81, $t82);
break 5;
} while (false);
do {
$t83 = (($l3 & 255) === $l10);
if ($t83) { break 1; }
f295(($l8 + 24) & 0xFFFFFFFF, $l2);
f295(($l8 + 16) & 0xFFFFFFFF, $l3);
f295(($l8 + 8) & 0xFFFFFFFF, $l14);
$t84 = $l8 + 24; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$t85 = $l8 + 28; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$t86 = $l8 + 16; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$t87 = $l8 + 20; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$t88 = $l8 + 8; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$t89 = $l8 + 12; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$t90 = $l1 + 288; if ($t90 < 0 || $t90 + 8 > $__astroPHP_N) __oob($t90);
$l17 = unpack('P', $__astroPHP_M, $t90)[1];
$t91 = f296(unpack('V', $__astroPHP_M, $t84)[1], unpack('V', $__astroPHP_M, $t85)[1], unpack('V', $__astroPHP_M, $t86)[1], unpack('V', $__astroPHP_M, $t87)[1], unpack('V', $__astroPHP_M, $t88)[1], unpack('V', $__astroPHP_M, $t89)[1], ($l17 & 0xFFFFFFFF), ((__shru64($l17, 32)) & 0xFFFFFFFF), $l4, $l5);
f267($l1, $t91);
$t92 = $l8 + 80; if ($t92 < 0 || $t92 + 8 > $__astroPHP_N) __oob($t92);
$t93 = $l0 + 8; $t94 = unpack('P', $__astroPHP_M, $t92)[1]; if ($t93 < 0 || $t93 + 8 > $__astroPHP_N) __oob($t93);
__st64($__astroPHP_M, $t93, $t94);
$t95 = $l8 + 72; if ($t95 < 0 || $t95 + 8 > $__astroPHP_N) __oob($t95);
$t96 = $l0; $t97 = unpack('P', $__astroPHP_M, $t95)[1]; if ($t96 < 0 || $t96 + 8 > $__astroPHP_N) __oob($t96);
__st64($__astroPHP_M, $t96, $t97);
break 5;
} while (false);
f297($l1, $l3);
$t98 = $l1 + 296; if ($t98 < 0 || $t98 + 1 > $__astroPHP_N) __oob($t98);
$t99 = ($l13 !== (ord($__astroPHP_M[$t98])));
if ($t99) { continue 1; }
break;
}
$t100 = $l8 + 72; if ($t100 < 0 || $t100 + 8 > $__astroPHP_N) __oob($t100);
$t101 = $l0; $t102 = unpack('P', $__astroPHP_M, $t100)[1]; if ($t101 < 0 || $t101 + 8 > $__astroPHP_N) __oob($t101);
__st64($__astroPHP_M, $t101, $t102);
$t103 = $l8 + 80; if ($t103 < 0 || $t103 + 8 > $__astroPHP_N) __oob($t103);
$t104 = $l0 + 8; $t105 = unpack('P', $__astroPHP_M, $t103)[1]; if ($t104 < 0 || $t104 + 8 > $__astroPHP_N) __oob($t104);
__st64($__astroPHP_M, $t104, $t105);
$t106 = $l0 + 16; $t107 = 1; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$__astroPHP_M[$t106] = chr($t107 & 255); $__astroPHP_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroPHP_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroPHP_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = $l1 + 548; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$l9 = ((unpack('V', $__astroPHP_M, $t108)[1]) + 4294967295) & 0xFFFFFFFF;
$l1 = 20;
break 4;
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t109 = $l8 + 80; if ($t109 < 0 || $t109 + 8 > $__astroPHP_N) __oob($t109);
$t110 = $l0 + 8; $t111 = unpack('P', $__astroPHP_M, $t109)[1]; if ($t110 < 0 || $t110 + 8 > $__astroPHP_N) __oob($t110);
__st64($__astroPHP_M, $t110, $t111);
$t112 = $l8 + 72; if ($t112 < 0 || $t112 + 8 > $__astroPHP_N) __oob($t112);
$t113 = $l0; $t114 = unpack('P', $__astroPHP_M, $t112)[1]; if ($t113 < 0 || $t113 + 8 > $__astroPHP_N) __oob($t113);
__st64($__astroPHP_M, $t113, $t114);
$l1 = 16;
break 2;
} while (false);
$l9 = 0;
$l1 = 16;
} while (false);
$t115 = (($l0 + $l1) & 0xFFFFFFFF); $t116 = $l9; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$__astroPHP_M[$t115] = chr($t116 & 255); $__astroPHP_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroPHP_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroPHP_M[$t115 + 3] = chr(($t116 >> 24) & 255);
$__astroPHP_G0 = ($l8 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f302($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = f334($l1, 102);
$l4 = $t1;
do {
do {
do {
do {
do {
do {
do {
$t2 = $l1 + 296; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = (((((ord($__astroPHP_M[$t2])) + 4294967292) & 0xFFFFFFFF) & 255) > 87);
if ($t3) { break 1; }
$t4 = f363($l1);
$t5 = $t4;
if ($t5) { break 2; }
} while (false);
f323(($l2 + 48) & 0xFFFFFFFF, $l1);
$t6 = $l2 + 52; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l5 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l2 + 48; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l6 = ord($__astroPHP_M[$t7]);
$t8 = $l4;
if ($t8) { break 2; }
f1174(($l2 + 40) & 0xFFFFFFFF, $l1, $l6, $l5);
$t9 = $l2 + 44; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l5 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l2 + 40; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$l1 = ord($__astroPHP_M[$t10]);
break 6;
} while (false);
$t11 = $l1 + 288; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l7 = unpack('V', $__astroPHP_M, $t11)[1];
f864(($l2 + 56) & 0xFFFFFFFF, $l1);
$t12 = f334($l1, 126);
$l8 = $t12;
f283($l1, 99);
$t13 = $l1 + 288; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l9 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = f334($l1, 102);
$l10 = $t14;
f323(($l2 + 24) & 0xFFFFFFFF, $l1);
$t15 = $l2 + 24; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$l11 = ord($__astroPHP_M[$t15]);
$t16 = $l2 + 28; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
f1174(($l2 + 16) & 0xFFFFFFFF, $l1, $l11, unpack('V', $__astroPHP_M, $t16)[1]);
$t17 = $l1 + 548; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l12 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l2 + 20; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l13 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = $l2 + 16; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$l14 = ord($__astroPHP_M[$t19]);
do {
do {
$t20 = $l1 + 544; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l15 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l15 + 8; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l6 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = $l6 + 16; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l5 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = ($l5 < 48);
if ($t23) { break 1; }
$l5 = (($l5 + 4294967248) & 0xFFFFFFFF) & 4294967292;
$t24 = $l6; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = ($l5 < (unpack('V', $__astroPHP_M, $t24)[1]));
if ($t25) { break 1; }
$t26 = $l6 + 16; $t27 = $l5; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
break 2;
} while (false);
$t28 = f2853($l15, 4, 48);
$l5 = $t28;
$t29 = ($l5 === 0);
if ($t29) { break 4; }
} while (false);
$t30 = $l5 + 4; $t31 = $l12; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l5; $t33 = $l7; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l2 + 56; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
$t35 = $l5 + 8; $t36 = unpack('P', $__astroPHP_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
__st64($__astroPHP_M, $t35, $t36);
$t37 = $l2 + 64; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
$t38 = $l5 + 16; $t39 = unpack('P', $__astroPHP_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
__st64($__astroPHP_M, $t38, $t39);
$t40 = $l2 + 72; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
$t41 = $l5 + 24; $t42 = unpack('P', $__astroPHP_M, $t40)[1]; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
__st64($__astroPHP_M, $t41, $t42);
$t43 = $l5 + 44; $t44 = $l8; if ($t43 < 0 || $t43 + 1 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255);
$t45 = $l5 + 40; $t46 = 4294967295; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l5 + 36; $t48 = $l13; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l5 + 32; $t50 = $l14; if ($t49 < 0 || $t49 + 1 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255);
$t51 = $l10;
if ($t51) { break 2; }
break 4;
} while (false);
$t52 = $l1 + 544; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$t53 = $l1 + 548; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
f824(($l2 + 32) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t52)[1], $l3, unpack('V', $__astroPHP_M, $t53)[1], $l6, $l5);
$l1 = 65;
$t54 = $l2 + 36; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$l5 = unpack('V', $__astroPHP_M, $t54)[1];
break 4;
} while (false);
$t55 = $l1 + 548; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$t56 = f1175($l9, unpack('V', $__astroPHP_M, $t55)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t56);
break 2;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t57 = (($l11 & 255) !== 35);
if ($t57) { break 1; }
$t58 = $l1 + 548; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$t59 = f1176($l9, unpack('V', $__astroPHP_M, $t58)[1]);
f306(($l1 + 320) & 0xFFFFFFFF, $t59);
} while (false);
do {
$t60 = $l4;
if ($t60) { break 1; }
$l1 = 24;
break 2;
} while (false);
$t61 = $l1 + 548; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$l4 = unpack('V', $__astroPHP_M, $t61)[1];
do {
$t62 = ($l8 === 0);
if ($t62) { break 1; }
$t63 = f1177($l3, $l4);
f306(($l1 + 320) & 0xFFFFFFFF, $t63);
} while (false);
$t64 = $l1 + 544; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
f824(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t64)[1], $l3, $l4, 24, $l5);
$l1 = 65;
$t65 = $l2 + 12; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$l5 = unpack('V', $__astroPHP_M, $t65)[1];
} while (false);
$t66 = $l0; $t67 = $l1; if ($t66 < 0 || $t66 + 1 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255);
$t68 = $l0 + 4; $t69 = $l5; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f303($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l0; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$t1 = $l2 + 8; $t2 = unpack('P', $__astroPHP_M, $t0)[1]; if ($t1 < 0 || $t1 + 8 > $__astroPHP_N) __oob($t1);
__st64($__astroPHP_M, $t1, $t2);
$t3 = f693(($l2 + 8) & 0xFFFFFFFF, $l1);
$l0 = $t3;
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f304($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = f509(1079250, 4, 1079254, 50);
$l5 = $t0;
f393($l4, $l2, $l3, 1079304, 24);
f393(($l4 + 24) & 0xFFFFFFFF, $l0, $l1, 1079328, 15);
$t1 = f440($l5, $l4);
$l3 = $t1;
$__astroPHP_G0 = ($l4 + 48) & 0xFFFFFFFF;
return $l3;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f305($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = f509(1079146, 4, 1079150, 53);
$l5 = $t0;
f393($l4, $l0, $l1, 1079203, 21);
f393(($l4 + 24) & 0xFFFFFFFF, $l2, $l3, 1079224, 26);
$t1 = f440($l5, $l4);
$l1 = $t1;
$__astroPHP_G0 = ($l4 + 48) & 0xFFFFFFFF;
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f306($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l2 !== (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 1; }
f1328($l0);
} while (false);
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = (((unpack('V', $__astroPHP_M, $t3)[1]) + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t5 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0 + 8; $t7 = ($l2 + 1) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f307($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l4 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = f509(1078705, 4, 1078709, 49);
$l5 = $t0;
f393($l4, $l0, $l1, 1078758, 21);
f393(($l4 + 24) & 0xFFFFFFFF, $l2, $l3, 1078779, 22);
$t1 = f440($l5, $l4);
$l1 = $t1;
$__astroPHP_G0 = ($l4 + 48) & 0xFFFFFFFF;
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f308($l0, $l1, $l2, $l3, $l4, $l5) {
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
$l7 = 0;
$t0 = $l6 + 40; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 32; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l6 + 44; $t6 = unpack('V', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
do {
do {
$t7 = $l1 + 296; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l8 = ord($__astroPHP_M[$t7]);
$t8 = (($l2 & 255) === $l8);
if ($t8) { break 1; }
$t9 = ($l8 < 2);
if ($t9) { break 1; }
$t10 = $l1 + 312; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = unpack('V', $__astroPHP_M, $t10)[1];
if ($t11) { break 1; }
while (true) {
\AstroPHP\Internal\Budget::tick();
f309(($l6 + 24) & 0xFFFFFFFF, $l1);
$t12 = $l6 + 24; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$t13 = $l6 + 28; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
f286(($l6 + 32) & 0xFFFFFFFF, ord($__astroPHP_M[$t12]), unpack('V', $__astroPHP_M, $t13)[1]);
do {
do {
$l8 = $l2 & 255;
$t14 = $l1 + 296; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
$l9 = ((unpack('P', $__astroPHP_M, $t14)[1]) & 0xFFFFFFFF);
$l7 = $l9 & 255;
$t15 = ($l8 === $l7);
if ($t15) { break 1; }
$t16 = ($l7 < 2);
if ($t16) { break 1; }
$t17 = $l1 + 312; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = ((unpack('V', $__astroPHP_M, $t17)[1]) === 0);
if ($t18) { break 2; }
} while (false);
$t19 = $l6 + 40; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$t20 = $l0 + 8; $t21 = unpack('P', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__st64($__astroPHP_M, $t20, $t21);
$t22 = $l6 + 32; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$t23 = $l0; $t24 = unpack('P', $__astroPHP_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
break 4;
} while (false);
do {
$t25 = (($l3 & 255) === $l7);
if ($t25) { break 1; }
f295(($l6 + 16) & 0xFFFFFFFF, $l2);
f295(($l6 + 8) & 0xFFFFFFFF, $l3);
f295($l6, $l9);
$t26 = $l6 + 16; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = $l6 + 20; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = $l6 + 8; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = $l6 + 12; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = $l6; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = $l6 + 4; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = $l1 + 288; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
$l10 = unpack('P', $__astroPHP_M, $t32)[1];
$t33 = f296(unpack('V', $__astroPHP_M, $t26)[1], unpack('V', $__astroPHP_M, $t27)[1], unpack('V', $__astroPHP_M, $t28)[1], unpack('V', $__astroPHP_M, $t29)[1], unpack('V', $__astroPHP_M, $t30)[1], unpack('V', $__astroPHP_M, $t31)[1], ($l10 & 0xFFFFFFFF), ((__shru64($l10, 32)) & 0xFFFFFFFF), $l4, $l5);
f267($l1, $t33);
$t34 = $l6 + 40; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
$t35 = $l0 + 8; $t36 = unpack('P', $__astroPHP_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
__st64($__astroPHP_M, $t35, $t36);
$t37 = $l6 + 32; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
$t38 = $l0; $t39 = unpack('P', $__astroPHP_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
__st64($__astroPHP_M, $t38, $t39);
break 4;
} while (false);
f297($l1, $l3);
$t40 = $l1 + 296; if ($t40 < 0 || $t40 + 1 > $__astroPHP_N) __oob($t40);
$t41 = ($l8 !== (ord($__astroPHP_M[$t40])));
if ($t41) { continue 1; }
break;
}
$t42 = $l6 + 32; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
$t43 = $l0; $t44 = unpack('P', $__astroPHP_M, $t42)[1]; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
__st64($__astroPHP_M, $t43, $t44);
$t45 = $l6 + 40; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
$t46 = $l0 + 8; $t47 = unpack('P', $__astroPHP_M, $t45)[1]; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
__st64($__astroPHP_M, $t46, $t47);
$t48 = $l0 + 16; $t49 = 1; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l1 + 548; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l7 = ((unpack('V', $__astroPHP_M, $t50)[1]) + 4294967295) & 0xFFFFFFFF;
$l1 = 20;
break 3;
} while (false);
$t51 = $l6 + 40; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
$t52 = $l0 + 8; $t53 = unpack('P', $__astroPHP_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
__st64($__astroPHP_M, $t52, $t53);
$t54 = $l6 + 32; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
$t55 = $l0; $t56 = unpack('P', $__astroPHP_M, $t54)[1]; if ($t55 < 0 || $t55 + 8 > $__astroPHP_N) __oob($t55);
__st64($__astroPHP_M, $t55, $t56);
$l1 = 16;
break 2;
} while (false);
$l7 = 0;
$l1 = 16;
} while (false);
$t57 = (($l0 + $l1) & 0xFFFFFFFF); $t58 = $l7; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$__astroPHP_G0 = ($l6 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f309($l0, $l1) {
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
$t1 = ((ord($__astroPHP_M[$t0])) === 102);
if ($t1) { break 1; }
f316(($l2 + 8) & 0xFFFFFFFF, $l1);
$t2 = $l2 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l1 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l2 + 8; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l3 = ord($__astroPHP_M[$t3]);
break 2;
} while (false);
$l3 = 64;
$t4 = f840($l1);
$l1 = $t4;
} while (false);
$t5 = $l0; $t6 = $l3; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255);
$t7 = $l0 + 4; $t8 = $l1; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f310($l0, $l1, $l2, $l3, $l4, $l5) {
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
$l7 = 0;
$t0 = $l6 + 40; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 32; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l6 + 44; $t6 = unpack('V', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
do {
do {
$t7 = $l1 + 296; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l8 = ord($__astroPHP_M[$t7]);
$t8 = (($l2 & 255) === $l8);
if ($t8) { break 1; }
$t9 = ($l8 < 2);
if ($t9) { break 1; }
$t10 = $l1 + 312; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = unpack('V', $__astroPHP_M, $t10)[1];
if ($t11) { break 1; }
while (true) {
\AstroPHP\Internal\Budget::tick();
f311(($l6 + 24) & 0xFFFFFFFF, $l1);
$t12 = $l6 + 24; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$t13 = $l6 + 28; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
f286(($l6 + 32) & 0xFFFFFFFF, ord($__astroPHP_M[$t12]), unpack('V', $__astroPHP_M, $t13)[1]);
do {
do {
$l8 = $l2 & 255;
$t14 = $l1 + 296; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
$l9 = ((unpack('P', $__astroPHP_M, $t14)[1]) & 0xFFFFFFFF);
$l7 = $l9 & 255;
$t15 = ($l8 === $l7);
if ($t15) { break 1; }
$t16 = ($l7 < 2);
if ($t16) { break 1; }
$t17 = $l1 + 312; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = ((unpack('V', $__astroPHP_M, $t17)[1]) === 0);
if ($t18) { break 2; }
} while (false);
$t19 = $l6 + 40; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$t20 = $l0 + 8; $t21 = unpack('P', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__st64($__astroPHP_M, $t20, $t21);
$t22 = $l6 + 32; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$t23 = $l0; $t24 = unpack('P', $__astroPHP_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
break 4;
} while (false);
do {
$t25 = (($l3 & 255) === $l7);
if ($t25) { break 1; }
f295(($l6 + 16) & 0xFFFFFFFF, $l2);
f295(($l6 + 8) & 0xFFFFFFFF, $l3);
f295($l6, $l9);
$t26 = $l6 + 16; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = $l6 + 20; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = $l6 + 8; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = $l6 + 12; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = $l6; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = $l6 + 4; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = $l1 + 288; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
$l10 = unpack('P', $__astroPHP_M, $t32)[1];
$t33 = f296(unpack('V', $__astroPHP_M, $t26)[1], unpack('V', $__astroPHP_M, $t27)[1], unpack('V', $__astroPHP_M, $t28)[1], unpack('V', $__astroPHP_M, $t29)[1], unpack('V', $__astroPHP_M, $t30)[1], unpack('V', $__astroPHP_M, $t31)[1], ($l10 & 0xFFFFFFFF), ((__shru64($l10, 32)) & 0xFFFFFFFF), $l4, $l5);
f267($l1, $t33);
$t34 = $l6 + 40; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
$t35 = $l0 + 8; $t36 = unpack('P', $__astroPHP_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
__st64($__astroPHP_M, $t35, $t36);
$t37 = $l6 + 32; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
$t38 = $l0; $t39 = unpack('P', $__astroPHP_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
__st64($__astroPHP_M, $t38, $t39);
break 4;
} while (false);
f297($l1, $l3);
$t40 = $l1 + 296; if ($t40 < 0 || $t40 + 1 > $__astroPHP_N) __oob($t40);
$t41 = ($l8 !== (ord($__astroPHP_M[$t40])));
if ($t41) { continue 1; }
break;
}
$t42 = $l6 + 32; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
$t43 = $l0; $t44 = unpack('P', $__astroPHP_M, $t42)[1]; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
__st64($__astroPHP_M, $t43, $t44);
$t45 = $l6 + 40; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
$t46 = $l0 + 8; $t47 = unpack('P', $__astroPHP_M, $t45)[1]; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
__st64($__astroPHP_M, $t46, $t47);
$t48 = $l0 + 16; $t49 = 1; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l1 + 548; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l7 = ((unpack('V', $__astroPHP_M, $t50)[1]) + 4294967295) & 0xFFFFFFFF;
$l1 = 20;
break 3;
} while (false);
$t51 = $l6 + 40; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
$t52 = $l0 + 8; $t53 = unpack('P', $__astroPHP_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
__st64($__astroPHP_M, $t52, $t53);
$t54 = $l6 + 32; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
$t55 = $l0; $t56 = unpack('P', $__astroPHP_M, $t54)[1]; if ($t55 < 0 || $t55 + 8 > $__astroPHP_N) __oob($t55);
__st64($__astroPHP_M, $t55, $t56);
$l1 = 16;
break 2;
} while (false);
$l7 = 0;
$l1 = 16;
} while (false);
$t57 = (($l0 + $l1) & 0xFFFFFFFF); $t58 = $l7; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$__astroPHP_G0 = ($l6 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f311($l0, $l1) {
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
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$t1 = (((((unpack('P', $__astroPHP_M, $t0)[1]) & 0xFFFFFFFF)) & 255) === 102);
if ($t1) { break 1; }
f316(($l2 + 8) & 0xFFFFFFFF, $l1);
$t2 = $l2 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l1 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l2 + 8; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l3 = ord($__astroPHP_M[$t3]);
break 2;
} while (false);
$t4 = $l1 + 288; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
$l4 = unpack('P', $__astroPHP_M, $t4)[1];
$t5 = f921(($l4 & 0xFFFFFFFF), ((__shru64($l4, 32)) & 0xFFFFFFFF));
f306(($l1 + 320) & 0xFFFFFFFF, $t5);
$l3 = 64;
$t6 = f840($l1);
$l1 = $t6;
} while (false);
$t7 = $l0; $t8 = $l3; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255);
$t9 = $l0 + 4; $t10 = $l1; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f312($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l6 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l6;
$l7 = 0;
$t0 = $l6 + 40; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 32; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l6 + 44; $t6 = unpack('V', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
do {
do {
$t7 = $l1 + 296; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l8 = ord($__astroPHP_M[$t7]);
$t8 = (($l2 & 255) === $l8);
if ($t8) { break 1; }
$t9 = ($l8 < 2);
if ($t9) { break 1; }
$t10 = $l1 + 312; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = ((unpack('V', $__astroPHP_M, $t10)[1]) === 0);
if ($t11) { break 2; }
} while (false);
$t12 = $l6 + 40; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$t13 = $l0 + 8; $t14 = unpack('P', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$t15 = $l6 + 32; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$t16 = $l0; $t17 = unpack('P', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$l1 = 16;
break 2;
} while (false);
f313(($l6 + 48) & 0xFFFFFFFF, $l1);
f314(($l6 + 32) & 0xFFFFFFFF, ($l6 + 48) & 0xFFFFFFFF);
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
$l8 = $l2 & 255;
$t18 = $l1 + 296; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$l9 = ((unpack('P', $__astroPHP_M, $t18)[1]) & 0xFFFFFFFF);
$l7 = $l9 & 255;
$t19 = ($l8 === $l7);
if ($t19) { break 1; }
$t20 = ($l7 < 2);
if ($t20) { break 1; }
$t21 = $l1 + 312; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = ((unpack('V', $__astroPHP_M, $t21)[1]) === 0);
if ($t22) { break 2; }
} while (false);
$t23 = $l6 + 40; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$t24 = $l0 + 8; $t25 = unpack('P', $__astroPHP_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
$t26 = $l6 + 32; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
$t27 = $l0; $t28 = unpack('P', $__astroPHP_M, $t26)[1]; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
__st64($__astroPHP_M, $t27, $t28);
break 3;
} while (false);
do {
$t29 = (($l3 & 255) === $l7);
if ($t29) { break 1; }
f295(($l6 + 24) & 0xFFFFFFFF, $l2);
f295(($l6 + 16) & 0xFFFFFFFF, $l3);
f295(($l6 + 8) & 0xFFFFFFFF, $l9);
$t30 = $l6 + 24; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = $l6 + 28; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = $l6 + 16; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = $l6 + 20; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = $l6 + 8; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = $l6 + 12; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = $l1 + 288; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
$l10 = unpack('P', $__astroPHP_M, $t36)[1];
$t37 = f296(unpack('V', $__astroPHP_M, $t30)[1], unpack('V', $__astroPHP_M, $t31)[1], unpack('V', $__astroPHP_M, $t32)[1], unpack('V', $__astroPHP_M, $t33)[1], unpack('V', $__astroPHP_M, $t34)[1], unpack('V', $__astroPHP_M, $t35)[1], ($l10 & 0xFFFFFFFF), ((__shru64($l10, 32)) & 0xFFFFFFFF), $l4, $l5);
f267($l1, $t37);
$t38 = $l6 + 40; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
$t39 = $l0 + 8; $t40 = unpack('P', $__astroPHP_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
__st64($__astroPHP_M, $t39, $t40);
$t41 = $l6 + 32; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
$t42 = $l0; $t43 = unpack('P', $__astroPHP_M, $t41)[1]; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
__st64($__astroPHP_M, $t42, $t43);
break 3;
} while (false);
f297($l1, $l3);
do {
$t44 = $l1 + 296; if ($t44 < 0 || $t44 + 1 > $__astroPHP_N) __oob($t44);
$t45 = ($l8 === (ord($__astroPHP_M[$t44])));
if ($t45) { break 1; }
f313(($l6 + 48) & 0xFFFFFFFF, $l1);
f314(($l6 + 32) & 0xFFFFFFFF, ($l6 + 48) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
$t46 = $l6 + 32; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
$t47 = $l0; $t48 = unpack('P', $__astroPHP_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
__st64($__astroPHP_M, $t47, $t48);
$t49 = $l6 + 40; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
$t50 = $l0 + 8; $t51 = unpack('P', $__astroPHP_M, $t49)[1]; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
__st64($__astroPHP_M, $t50, $t51);
$t52 = $l0 + 16; $t53 = 1; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l1 + 548; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$l7 = ((unpack('V', $__astroPHP_M, $t54)[1]) + 4294967295) & 0xFFFFFFFF;
$l1 = 20;
break 2;
} while (false);
$l7 = 0;
$l1 = 16;
} while (false);
$t55 = (($l0 + $l1) & 0xFFFFFFFF); $t56 = $l7; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$__astroPHP_G0 = ($l6 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f313($l0, $l1) {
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
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$t1 = (((((unpack('P', $__astroPHP_M, $t0)[1]) & 0xFFFFFFFF)) & 255) + 4294967196) & 0xFFFFFFFF;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 1; } elseif ($t1 === 2) { break 3; } else { break 1; }
} while (false);
f316(($l2 + 8) & 0xFFFFFFFF, $l1);
$t2 = $l2 + 8; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l1 = ord($__astroPHP_M[$t2]);
$t3 = $l2 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l0 + 4; $t5 = unpack('V', $__astroPHP_M, $t3)[1]; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
break 3;
} while (false);
$t6 = $l1 + 288; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$l3 = unpack('P', $__astroPHP_M, $t6)[1];
$t7 = $l0 + 12; $t8 = 4294967295; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0 + 4; $t10 = $l3; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
__st64($__astroPHP_M, $t9, $t10);
$l1 = 65;
break 2;
} while (false);
$t11 = f840($l1);
$t12 = $l0 + 4; $t13 = $t11; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$l1 = 64;
} while (false);
$t14 = $l0; $t15 = $l1; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f314($l0, $l1) {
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
$t3 = f642($l0, $l2, 1);
$t4 = (($t3 & 255) !== 2);
if ($t4) { break 2; }
$t5 = $l0 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l2 = unpack('V', $__astroPHP_M, $t5)[1];
} while (false);
$t6 = $l0 + 4; $t7 = ($l2 + 1) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l0 = ((unpack('V', $__astroPHP_M, $t8)[1]) + (($l2 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t9 = $l1; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l0; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l1 + 8; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$t13 = $l0 + 8; $t14 = unpack('P', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
return;
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f315($l0, $l1, $l2, $l3, $l4, $l5) {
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
$l7 = 0;
$t0 = $l6 + 40; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 32; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l6 + 44; $t6 = unpack('V', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
do {
do {
$t7 = $l1 + 296; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l8 = ord($__astroPHP_M[$t7]);
$t8 = (($l2 & 255) === $l8);
if ($t8) { break 1; }
$t9 = ($l8 < 2);
if ($t9) { break 1; }
$t10 = $l1 + 312; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = unpack('V', $__astroPHP_M, $t10)[1];
if ($t11) { break 1; }
while (true) {
\AstroPHP\Internal\Budget::tick();
f316(($l6 + 24) & 0xFFFFFFFF, $l1);
$t12 = $l6 + 24; if ($t12 < 0 || $t12 + 1 > $__astroPHP_N) __oob($t12);
$t13 = $l6 + 28; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
f286(($l6 + 32) & 0xFFFFFFFF, ord($__astroPHP_M[$t12]), unpack('V', $__astroPHP_M, $t13)[1]);
do {
do {
$l8 = $l2 & 255;
$t14 = $l1 + 296; if ($t14 < 0 || $t14 + 8 > $__astroPHP_N) __oob($t14);
$l9 = ((unpack('P', $__astroPHP_M, $t14)[1]) & 0xFFFFFFFF);
$l7 = $l9 & 255;
$t15 = ($l8 === $l7);
if ($t15) { break 1; }
$t16 = ($l7 < 2);
if ($t16) { break 1; }
$t17 = $l1 + 312; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = ((unpack('V', $__astroPHP_M, $t17)[1]) === 0);
if ($t18) { break 2; }
} while (false);
$t19 = $l6 + 40; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$t20 = $l0 + 8; $t21 = unpack('P', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
__st64($__astroPHP_M, $t20, $t21);
$t22 = $l6 + 32; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
$t23 = $l0; $t24 = unpack('P', $__astroPHP_M, $t22)[1]; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
break 4;
} while (false);
do {
$t25 = (($l3 & 255) === $l7);
if ($t25) { break 1; }
f295(($l6 + 16) & 0xFFFFFFFF, $l2);
f295(($l6 + 8) & 0xFFFFFFFF, $l3);
f295($l6, $l9);
$t26 = $l6 + 16; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = $l6 + 20; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = $l6 + 8; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = $l6 + 12; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = $l6; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = $l6 + 4; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = $l1 + 288; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
$l10 = unpack('P', $__astroPHP_M, $t32)[1];
$t33 = f296(unpack('V', $__astroPHP_M, $t26)[1], unpack('V', $__astroPHP_M, $t27)[1], unpack('V', $__astroPHP_M, $t28)[1], unpack('V', $__astroPHP_M, $t29)[1], unpack('V', $__astroPHP_M, $t30)[1], unpack('V', $__astroPHP_M, $t31)[1], ($l10 & 0xFFFFFFFF), ((__shru64($l10, 32)) & 0xFFFFFFFF), $l4, $l5);
f267($l1, $t33);
$t34 = $l6 + 40; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
$t35 = $l0 + 8; $t36 = unpack('P', $__astroPHP_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
__st64($__astroPHP_M, $t35, $t36);
$t37 = $l6 + 32; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
$t38 = $l0; $t39 = unpack('P', $__astroPHP_M, $t37)[1]; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
__st64($__astroPHP_M, $t38, $t39);
break 4;
} while (false);
f297($l1, $l3);
$t40 = $l1 + 296; if ($t40 < 0 || $t40 + 1 > $__astroPHP_N) __oob($t40);
$t41 = ($l8 !== (ord($__astroPHP_M[$t40])));
if ($t41) { continue 1; }
break;
}
$t42 = $l6 + 32; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
$t43 = $l0; $t44 = unpack('P', $__astroPHP_M, $t42)[1]; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
__st64($__astroPHP_M, $t43, $t44);
$t45 = $l6 + 40; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
$t46 = $l0 + 8; $t47 = unpack('P', $__astroPHP_M, $t45)[1]; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
__st64($__astroPHP_M, $t46, $t47);
$t48 = $l0 + 16; $t49 = 1; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l1 + 548; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l7 = ((unpack('V', $__astroPHP_M, $t50)[1]) + 4294967295) & 0xFFFFFFFF;
$l1 = 20;
break 3;
} while (false);
$t51 = $l6 + 40; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
$t52 = $l0 + 8; $t53 = unpack('P', $__astroPHP_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
__st64($__astroPHP_M, $t52, $t53);
$t54 = $l6 + 32; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
$t55 = $l0; $t56 = unpack('P', $__astroPHP_M, $t54)[1]; if ($t55 < 0 || $t55 + 8 > $__astroPHP_N) __oob($t55);
__st64($__astroPHP_M, $t55, $t56);
$l1 = 16;
break 2;
} while (false);
$l7 = 0;
$l1 = 16;
} while (false);
$t57 = (($l0 + $l1) & 0xFFFFFFFF); $t58 = $l7; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$__astroPHP_G0 = ($l6 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f316($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
f942(($l2 + 8) & 0xFFFFFFFF, $l1, 1);
$t0 = $l2 + 8; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l1 = ord($__astroPHP_M[$t0]);
$t1 = $l2 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = $l0 + 4; $t3 = unpack('V', $__astroPHP_M, $t1)[1]; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l0; $t5 = $l1; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

