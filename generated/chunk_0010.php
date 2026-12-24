<?php
namespace AstroPHP\Internal\Generated;
function f317($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l6 = ($__astroPHP_G0 - 128) & 0xFFFFFFFF;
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
f318(($l6 + 48) & 0xFFFFFFFF, $l1);
f319(($l6 + 32) & 0xFFFFFFFF, ($l6 + 48) & 0xFFFFFFFF);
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
f318(($l6 + 48) & 0xFFFFFFFF, $l1);
f319(($l6 + 32) & 0xFFFFFFFF, ($l6 + 48) & 0xFFFFFFFF);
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
$__astroPHP_G0 = ($l6 + 128) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f318($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$l3 = ($l2 + 16) & 0xFFFFFFFF;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
do {
do {
$t1 = $l1 + 296; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ((ord($__astroPHP_M[$t1])) !== 160);
if ($t2) { break 1; }
f380(($l2 + 48) & 0xFFFFFFFF, $l1);
$t3 = $l2 + 72; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$t4 = $l3 + 24; $t5 = unpack('P', $__astroPHP_M, $t3)[1]; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
__st64($__astroPHP_M, $t4, $t5);
$t6 = $l2 + 64; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$t7 = $l3 + 16; $t8 = unpack('P', $__astroPHP_M, $t6)[1]; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
__st64($__astroPHP_M, $t7, $t8);
$t9 = $l2 + 56; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l3 + 8; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l2 + 48; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$t13 = $l3; $t14 = unpack('P', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$l3 = 1;
break 2;
} while (false);
f864(($l2 + 48) & 0xFFFFFFFF, $l1);
$t15 = $l2 + 64; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$t16 = $l3 + 16; $t17 = unpack('P', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$t18 = $l2 + 56; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$t19 = $l3 + 8; $t20 = unpack('P', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
$t21 = $l2 + 48; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$t22 = $l3; $t23 = unpack('P', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
$l3 = 0;
} while (false);
f283($l1, 99);
do {
do {
$t24 = $l1 + 296; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$t25 = (((((unpack('P', $__astroPHP_M, $t24)[1]) & 0xFFFFFFFF)) & 255) === 160);
if ($t25) { break 1; }
$t26 = $l1 + 288; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
$l5 = unpack('P', $__astroPHP_M, $t26)[1];
$t27 = f1050(($l5 & 0xFFFFFFFF), ((__shru64($l5, 32)) & 0xFFFFFFFF));
f276($l0, $l1, $t27);
break 2;
} while (false);
f380(($l0 + 44) & 0xFFFFFFFF, $l1);
$t28 = $l0 + 8; $t29 = $l3; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255);
$t30 = $l0; $t31 = $l4; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l1 + 548; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = $l0 + 4; $t34 = unpack('V', $__astroPHP_M, $t32)[1]; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
__copy($__astroPHP_M, ($l0 + 9) & 0xFFFFFFFF, ($l2 + 13) & 0xFFFFFFFF, 35);
$t35 = $l0 + 76; $t36 = 4294967295; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f319($l0, $l1) {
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
$t3 = f715($l0, $l2, 1);
$t4 = (($t3 & 255) !== 2);
if ($t4) { break 2; }
$t5 = $l0 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l2 = unpack('V', $__astroPHP_M, $t5)[1];
} while (false);
$t6 = $l0; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
__copy($__astroPHP_M, ((unpack('V', $__astroPHP_M, $t6)[1]) + (__mul32($l2, 80))) & 0xFFFFFFFF, $l1, 80);
$t7 = $l0 + 4; $t8 = ($l2 + 1) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
return;
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f320($l0, $l1, $l2, $l3, $l4, $l5) {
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
f321(($l6 + 24) & 0xFFFFFFFF, $l1);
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

function f321($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l2 = ord($__astroPHP_M[$t0]);
$t1 = ($l2 !== 102);
if ($t1) { break 1; }
$t2 = f840($l1);
$l1 = $t2;
break 2;
} while (false);
$t3 = f1096($l1);
$l1 = $t3;
} while (false);
$t4 = $l0 + 4; $t5 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l0; $t7 = (int)(($l2 === 102)); if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f322($l0, $l1, $l2, $l3, $l4, $l5) {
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
f323(($l6 + 24) & 0xFFFFFFFF, $l1);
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

function f323($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
do {
do {
$t0 = f1156($l1);
$t1 = $t0;
if ($t1) { break 1; }
$t2 = $l1 + 288; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
f1157(($l2 + 40) & 0xFFFFFFFF, $l1);
$t3 = $l2 + 44; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = $l2 + 40; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$l5 = ord($__astroPHP_M[$t4]);
$t5 = $l1 + 553; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$t6 = (((ord($__astroPHP_M[$t5])) & 32) === 0);
if ($t6) { break 2; }
break 3;
} while (false);
f1158(($l2 + 8) & 0xFFFFFFFF, $l1);
$t7 = $l2 + 12; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l1 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l2 + 8; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$l5 = ord($__astroPHP_M[$t8]);
break 3;
} while (false);
$t9 = $l1 + 297; if ($t9 < 0 || $t9 + 1 > $__astroPHP_N) __oob($t9);
$t10 = (ord($__astroPHP_M[$t9])) & 1;
if ($t10) { break 1; }
$t11 = f334($l1, 19);
$t12 = ($t11 === 0);
if ($t12) { break 1; }
$t13 = $l1 + 553; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$l6 = ord($__astroPHP_M[$t13]);
$t14 = $l1 + 553; $t15 = $l6 | 32; if ($t14 < 0 || $t14 + 1 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255);
f323(($l2 + 32) & 0xFFFFFFFF, $l1);
$t16 = $l2 + 36; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l7 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = $l2 + 32; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$l8 = ord($__astroPHP_M[$t17]);
$t18 = $l1 + 553; $t19 = $l6; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255);
$t20 = $l1 + 288; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$l15 = unpack('P', $__astroPHP_M, $t20)[1];
f283($l1, 126);
$t21 = $l1 + 553; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$l6 = ord($__astroPHP_M[$t21]);
$t22 = $l1 + 553; $t23 = $l6 & 223; if ($t22 < 0 || $t22 + 1 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255);
f323(($l2 + 24) & 0xFFFFFFFF, $l1);
$t24 = $l2 + 28; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l9 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = $l2 + 24; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$l10 = ord($__astroPHP_M[$t25]);
$t26 = $l1 + 553; $t27 = $l6; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255);
f801($l1, ($l15 & 0xFFFFFFFF), ((__shru64($l15, 32)) & 0xFFFFFFFF));
$t28 = $l1 + 553; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$l6 = ord($__astroPHP_M[$t28]);
$t29 = $l1 + 553; $t30 = $l6 & 223; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255);
f323(($l2 + 16) & 0xFFFFFFFF, $l1);
$t31 = $l2 + 20; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l11 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = $l2 + 16; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$l12 = ord($__astroPHP_M[$t32]);
$t33 = $l1 + 553; $t34 = $l6; if ($t33 < 0 || $t33 + 1 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255);
$t35 = $l1 + 548; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l13 = unpack('V', $__astroPHP_M, $t35)[1];
do {
do {
do {
$t36 = $l1 + 544; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l14 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = $l14 + 8; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l6 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = $l6 + 16; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l1 = unpack('V', $__astroPHP_M, $t38)[1];
$t39 = ($l1 < 48);
if ($t39) { break 1; }
$l1 = (($l1 + 4294967248) & 0xFFFFFFFF) & 4294967292;
$t40 = $l6; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = ($l1 < (unpack('V', $__astroPHP_M, $t40)[1]));
if ($t41) { break 1; }
$t42 = $l6 + 16; $t43 = $l1; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
break 2;
} while (false);
$t44 = f2853($l14, 4, 48);
$l1 = $t44;
$t45 = ($l1 === 0);
if ($t45) { break 2; }
} while (false);
$t46 = $l1 + 40; $t47 = 4294967295; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
__st64($__astroPHP_M, $t46, $t47);
$t48 = $l1 + 36; $t49 = $l11; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l1 + 32; $t51 = $l12; if ($t50 < 0 || $t50 + 1 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255);
$t52 = $l1 + 28; $t53 = $l9; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l1 + 24; $t55 = $l10; if ($t54 < 0 || $t54 + 1 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255);
$t56 = $l1 + 20; $t57 = $l7; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l1 + 16; $t59 = $l8; if ($t58 < 0 || $t58 + 1 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255);
$t60 = $l1 + 12; $t61 = $l4; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l1 + 8; $t63 = $l5; if ($t62 < 0 || $t62 + 1 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255);
$t64 = $l1 + 4; $t65 = $l13; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l1; $t67 = $l3; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$l5 = 15;
break 3;
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = $l4;
} while (false);
$t68 = $l0; $t69 = $l5; if ($t68 < 0 || $t68 + 1 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255);
$t70 = $l0 + 4; $t71 = $l1; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255); $__astroPHP_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroPHP_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroPHP_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f324($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l6 = ($__astroPHP_G0 - 112) & 0xFFFFFFFF;
$__astroPHP_G0 = $l6;
$l7 = 0;
$t0 = $l6 + 44; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 36; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l6 + 48; $t6 = unpack('V', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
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
$t12 = $l6 + 44; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$t13 = $l0 + 8; $t14 = unpack('P', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$t15 = $l6 + 36; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$t16 = $l0; $t17 = unpack('P', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$l1 = 16;
break 2;
} while (false);
f325(($l6 + 52) & 0xFFFFFFFF, $l1);
f326(($l6 + 36) & 0xFFFFFFFF, ($l6 + 52) & 0xFFFFFFFF);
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
$t23 = $l6 + 44; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$t24 = $l0 + 8; $t25 = unpack('P', $__astroPHP_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
$t26 = $l6 + 36; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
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
$t38 = $l6 + 44; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
$t39 = $l0 + 8; $t40 = unpack('P', $__astroPHP_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
__st64($__astroPHP_M, $t39, $t40);
$t41 = $l6 + 36; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
$t42 = $l0; $t43 = unpack('P', $__astroPHP_M, $t41)[1]; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
__st64($__astroPHP_M, $t42, $t43);
break 3;
} while (false);
f297($l1, $l3);
do {
$t44 = $l1 + 296; if ($t44 < 0 || $t44 + 1 > $__astroPHP_N) __oob($t44);
$t45 = ($l8 === (ord($__astroPHP_M[$t44])));
if ($t45) { break 1; }
f325(($l6 + 52) & 0xFFFFFFFF, $l1);
f326(($l6 + 36) & 0xFFFFFFFF, ($l6 + 52) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
$t46 = $l6 + 36; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
$t47 = $l0; $t48 = unpack('P', $__astroPHP_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
__st64($__astroPHP_M, $t47, $t48);
$t49 = $l6 + 44; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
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
$__astroPHP_G0 = ($l6 + 112) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f325($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l9 = unpack('P', $__astroPHP_M, $t0)[1];
f914(($l2 + 28) & 0xFFFFFFFF, $l1, 1, 0);
do {
$t1 = $l2 + 44; if ($t1 < 0 || $t1 + 2 > $__astroPHP_N) __oob($t1);
$t2 = ((((ord($__astroPHP_M[$t1]) | (ord($__astroPHP_M[$t1 + 1]) << 8))) & 57855) === 0);
if ($t2) { break 1; }
f663($l1, ($l2 + 28) & 0xFFFFFFFF, 3584, 0);
} while (false);
f891(($l0 + 8) & 0xFFFFFFFF, $l1);
f1202(($l2 + 16) & 0xFFFFFFFF, $l1);
$t3 = $l2 + 16; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l3 = ord($__astroPHP_M[$t3]);
$t4 = $l2 + 20; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l4 = unpack('V', $__astroPHP_M, $t4)[1];
f1195(($l2 + 8) & 0xFFFFFFFF, $l1);
$t5 = $l1 + 548; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l1 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l2 + 8; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l5 = ord($__astroPHP_M[$t6]);
$t7 = $l2 + 12; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l6 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = f1017(($l2 + 28) & 0xFFFFFFFF, 5);
$l7 = $t8;
$t9 = f1017(($l2 + 28) & 0xFFFFFFFF, 11);
$l8 = $t9;
$t10 = f1017(($l2 + 28) & 0xFFFFFFFF, 3);
$t11 = $l0 + 58; $t12 = $t10; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255);
$t13 = $l0 + 57; $t14 = $l8; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255);
$t15 = $l0 + 56; $t16 = $l7; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255);
$t17 = $l0 + 52; $t18 = 4294967295; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l0 + 48; $t20 = $l6; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0 + 44; $t22 = $l5; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255);
$t23 = $l0 + 40; $t24 = $l4; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l0 + 36; $t26 = $l3; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255);
$t27 = $l0 + 4; $t28 = $l1; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$t29 = $l0; $t30 = $l9; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f326($l0, $l1) {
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
$t3 = f721($l0, $l2, 1);
$t4 = (($t3 & 255) !== 2);
if ($t4) { break 2; }
$t5 = $l0 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l2 = unpack('V', $__astroPHP_M, $t5)[1];
} while (false);
$t6 = $l0; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
__copy($__astroPHP_M, ((unpack('V', $__astroPHP_M, $t6)[1]) + (__mul32($l2, 60))) & 0xFFFFFFFF, $l1, 60);
$t7 = $l0 + 4; $t8 = ($l2 + 1) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
return;
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f327($l0, $l1, $l2, $l3, $l4, $l5) {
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
$t0 = $l6 + 32; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 24; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l6 + 36; $t6 = unpack('V', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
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
$t12 = $l6 + 32; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$t13 = $l0 + 8; $t14 = unpack('P', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$t15 = $l6 + 24; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$t16 = $l0; $t17 = unpack('P', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$l1 = 16;
break 2;
} while (false);
f328(($l6 + 40) & 0xFFFFFFFF, $l1);
f329(($l6 + 24) & 0xFFFFFFFF, ($l6 + 40) & 0xFFFFFFFF);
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
$t23 = $l6 + 32; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$t24 = $l0 + 8; $t25 = unpack('P', $__astroPHP_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
$t26 = $l6 + 24; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
$t27 = $l0; $t28 = unpack('P', $__astroPHP_M, $t26)[1]; if ($t27 < 0 || $t27 + 8 > $__astroPHP_N) __oob($t27);
__st64($__astroPHP_M, $t27, $t28);
break 3;
} while (false);
do {
$t29 = (($l3 & 255) === $l7);
if ($t29) { break 1; }
f295(($l6 + 16) & 0xFFFFFFFF, $l2);
f295(($l6 + 8) & 0xFFFFFFFF, $l3);
f295($l6, $l9);
$t30 = $l6 + 16; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = $l6 + 20; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = $l6 + 8; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = $l6 + 12; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = $l6; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = $l6 + 4; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = $l1 + 288; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
$l10 = unpack('P', $__astroPHP_M, $t36)[1];
$t37 = f296(unpack('V', $__astroPHP_M, $t30)[1], unpack('V', $__astroPHP_M, $t31)[1], unpack('V', $__astroPHP_M, $t32)[1], unpack('V', $__astroPHP_M, $t33)[1], unpack('V', $__astroPHP_M, $t34)[1], unpack('V', $__astroPHP_M, $t35)[1], ($l10 & 0xFFFFFFFF), ((__shru64($l10, 32)) & 0xFFFFFFFF), $l4, $l5);
f267($l1, $t37);
$t38 = $l6 + 32; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
$t39 = $l0 + 8; $t40 = unpack('P', $__astroPHP_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
__st64($__astroPHP_M, $t39, $t40);
$t41 = $l6 + 24; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
$t42 = $l0; $t43 = unpack('P', $__astroPHP_M, $t41)[1]; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
__st64($__astroPHP_M, $t42, $t43);
break 3;
} while (false);
f297($l1, $l3);
do {
$t44 = $l1 + 296; if ($t44 < 0 || $t44 + 1 > $__astroPHP_N) __oob($t44);
$t45 = ($l8 === (ord($__astroPHP_M[$t44])));
if ($t45) { break 1; }
f328(($l6 + 40) & 0xFFFFFFFF, $l1);
f329(($l6 + 24) & 0xFFFFFFFF, ($l6 + 40) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
$t46 = $l6 + 24; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
$t47 = $l0; $t48 = unpack('P', $__astroPHP_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
__st64($__astroPHP_M, $t47, $t48);
$t49 = $l6 + 32; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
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

function f328($l0, $l1) {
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
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l3 = unpack('V', $__astroPHP_M, $t0)[1];
f864(($l2 + 8) & 0xFFFFFFFF, $l1);
$t1 = $l2 + 20; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l2 + 16; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
do {
$t3 = $l1 + 296; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$t4 = (((((unpack('P', $__astroPHP_M, $t3)[1]) & 0xFFFFFFFF)) & 255) !== 126);
if ($t4) { break 1; }
$t5 = $l1 + 288; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$l7 = unpack('P', $__astroPHP_M, $t5)[1];
$t6 = f1207(($l7 & 0xFFFFFFFF), ((__shru64($l7, 32)) & 0xFFFFFFFF));
f306(($l1 + 320) & 0xFFFFFFFF, $t6);
f337($l1);
} while (false);
do {
do {
$t7 = f963($l1);
$l6 = $t7;
$t8 = ($l6 === 0);
if ($t8) { break 1; }
$t9 = $l0 + 20; $t10 = 4294967295; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0 + 16; $t12 = $l6; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0 + 12; $t14 = $l4; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0 + 8; $t16 = $l5; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0; $t18 = $l3; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l1 + 548; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = $l0 + 4; $t21 = unpack('V', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
break 2;
} while (false);
f259($l0, $l1);
} while (false);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f329($l0, $l1) {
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
$t3 = f638($l0, $l2, 1);
$t4 = (($t3 & 255) !== 2);
if ($t4) { break 2; }
$t5 = $l0 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l2 = unpack('V', $__astroPHP_M, $t5)[1];
} while (false);
$t6 = $l0 + 4; $t7 = ($l2 + 1) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l0 = ((unpack('V', $__astroPHP_M, $t8)[1]) + (__mul32($l2, 24))) & 0xFFFFFFFF;
$t9 = $l1; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l0; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l1 + 8; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$t13 = $l0 + 8; $t14 = unpack('P', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$t15 = $l1 + 16; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$t16 = $l0 + 16; $t17 = unpack('P', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
return;
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f330($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l6 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l6;
$l7 = 0;
$t0 = $l6 + 44; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l6 + 36; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l1 + 544; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l6 + 48; $t6 = unpack('V', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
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
$t12 = $l6 + 44; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$t13 = $l0 + 8; $t14 = unpack('P', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$t15 = $l6 + 36; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$t16 = $l0; $t17 = unpack('P', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$l1 = 16;
break 2;
} while (false);
f331(($l6 + 52) & 0xFFFFFFFF, $l1);
f332(($l6 + 36) & 0xFFFFFFFF, ($l6 + 52) & 0xFFFFFFFF);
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
$t23 = $l6 + 44; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$t24 = $l0 + 8; $t25 = unpack('P', $__astroPHP_M, $t23)[1]; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
__st64($__astroPHP_M, $t24, $t25);
$t26 = $l6 + 36; if ($t26 < 0 || $t26 + 8 > $__astroPHP_N) __oob($t26);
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
$t38 = $l6 + 44; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
$t39 = $l0 + 8; $t40 = unpack('P', $__astroPHP_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
__st64($__astroPHP_M, $t39, $t40);
$t41 = $l6 + 36; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
$t42 = $l0; $t43 = unpack('P', $__astroPHP_M, $t41)[1]; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
__st64($__astroPHP_M, $t42, $t43);
break 3;
} while (false);
f297($l1, $l3);
do {
$t44 = $l1 + 296; if ($t44 < 0 || $t44 + 1 > $__astroPHP_N) __oob($t44);
$t45 = ($l8 === (ord($__astroPHP_M[$t44])));
if ($t45) { break 1; }
f331(($l6 + 52) & 0xFFFFFFFF, $l1);
f332(($l6 + 36) & 0xFFFFFFFF, ($l6 + 52) & 0xFFFFFFFF);
continue 2;
} while (false);
break;
}
$t46 = $l6 + 36; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
$t47 = $l0; $t48 = unpack('P', $__astroPHP_M, $t46)[1]; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
__st64($__astroPHP_M, $t47, $t48);
$t49 = $l6 + 44; if ($t49 < 0 || $t49 + 8 > $__astroPHP_N) __oob($t49);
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
$__astroPHP_G0 = ($l6 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f331($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l7 = unpack('P', $__astroPHP_M, $t0)[1];
f1227(($l2 + 8) & 0xFFFFFFFF, $l1);
$t1 = $l2 + 12; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l2 + 8; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$l4 = ord($__astroPHP_M[$t2]);
do {
do {
$t3 = f334($l1, 103);
$t4 = $t3;
if ($t4) { break 1; }
$l5 = 255;
$l6 = 0;
break 2;
} while (false);
f316($l2, $l1);
$t5 = $l2 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l6 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l2; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l5 = ord($__astroPHP_M[$t6]);
} while (false);
$t7 = $l0 + 24; $t8 = 4294967295; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l0 + 20; $t10 = $l6; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l0 + 16; $t12 = $l5; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255);
$t13 = $l0 + 8; $t14 = $l4; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255);
$t15 = $l0; $t16 = $l7; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0 + 12; $t18 = $l3; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$t19 = $l1 + 548; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = $l0 + 4; $t21 = unpack('V', $__astroPHP_M, $t19)[1]; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f332($l0, $l1) {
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
$t3 = f720($l0, $l2, 1);
$t4 = (($t3 & 255) !== 2);
if ($t4) { break 2; }
$t5 = $l0 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l2 = unpack('V', $__astroPHP_M, $t5)[1];
} while (false);
$t6 = $l0 + 4; $t7 = ($l2 + 1) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l0; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l0 = ((unpack('V', $__astroPHP_M, $t8)[1]) + (__mul32($l2, 28))) & 0xFFFFFFFF;
$t9 = $l1; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l0; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l1 + 8; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$t13 = $l0 + 8; $t14 = unpack('P', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$t15 = $l1 + 16; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
$t16 = $l0 + 16; $t17 = unpack('P', $__astroPHP_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroPHP_N) __oob($t16);
__st64($__astroPHP_M, $t16, $t17);
$t18 = $l1 + 24; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = $l0 + 24; $t20 = unpack('V', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
return;
} while (false);
f2865(1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

