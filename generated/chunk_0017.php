<?php
namespace AstroPHP\Internal\Generated;
function f525($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l1 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l0 + 216; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
f531(($l1 + 16) & 0xFFFFFFFF, 16, unpack('V', $__astroPHP_M, $t0)[1]);
f1243(($l1 + 8) & 0xFFFFFFFF, $l0, ($l1 + 16) & 0xFFFFFFFF, 1);
$t1 = $l1 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = $l1 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = f1078(unpack('V', $__astroPHP_M, $t1)[1], unpack('V', $__astroPHP_M, $t2)[1]);
$l0 = $t3;
$__astroPHP_G0 = ($l1 + 32) & 0xFFFFFFFF;
return $l0 & 255;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f526($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l0 + 48; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
f2786(($l2 + 8) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t0)[1]) - (unpack('V', $__astroPHP_M, $t1)[1])) & 0xFFFFFFFF);
$t2 = $l2 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = $l2 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l1; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = ($l0 + 152) & 0xFFFFFFFF;
$l0 = ord($__astroPHP_M[$t4]);
$t6 = $l0;
$l0 = (int)(($l0 === 125));
$t7 = f527(unpack('V', $__astroPHP_M, $t2)[1], unpack('V', $__astroPHP_M, $t3)[1], $t6, ($l0) ? 1064916 : 1064922, ($l0) ? 6 : 2);
f306($t5, $t7);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
return 0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f527($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l5 = 0;
$l5 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
$t0 = $l5 + 16; $t1 = $l4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l5 + 12; $t3 = $l3; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l5 + 8; $t5 = $l2; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
$t6 = $l5 + 44; $t7 = 14; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l5 + 36; $t9 = 20; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l5 + 40; $t11 = ($l5 + 12) & 0xFFFFFFFF; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l5 + 32; $t13 = ($l5 + 8) & 0xFFFFFFFF; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
f743(($l5 + 20) & 0xFFFFFFFF, 1059420, ($l5 + 32) & 0xFFFFFFFF);
$t14 = f2632(($l5 + 20) & 0xFFFFFFFF);
$t15 = f2628($t14, $l0, $l1);
$l4 = $t15;
$__astroPHP_G0 = ($l5 + 48) & 0xFFFFFFFF;
return $l4;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f528($l0) {
\AstroPHP\Internal\Budget::enter();
try {
$l1 = 0;
$l2 = 0;
$l1 = ($l0 + 48) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$t0 = f529($l1);
$l2 = $t0;
$t1 = ($l2 === 45);
if ($t1) { break 1; }
do {
$t2 = ($l2 === 4294967295);
if ($t2) { break 1; }
$t3 = f403($l2);
$t4 = $t3;
if ($t4) { break 2; }
} while (false);
return;
} while (false);
$t5 = f514($l0);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f529($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
do {
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l1 !== (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 1; }
$s0 = 4294967295;
return $s0;
} while (false);
do {
$t3 = $l1; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l1 = __s8_32(ord($__astroPHP_M[$t3]));
$t4 = (__s32($l1) > __s32(4294967295));
if ($t4) { break 1; }
$t5 = f1266($l0);
$l1 = $t5;
} while (false);
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f530($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$l3 = ($l0 + 48) & 0xFFFFFFFF;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
f512(($l2 + 16) & 0xFFFFFFFF, $l3, unpack('V', $__astroPHP_M, $t0)[1]);
$t1 = $l2 + 16; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l2 + 20; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l1 = unpack('V', $__astroPHP_M, $t2)[1];
$l5 = ($l1 << (1 & 31)) & 0xFFFFFFFF;
$t3 = $l0 + 216; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
f531(($l2 + 24) & 0xFFFFFFFF, (($l5 > 16)) ? $l5 : 16, unpack('V', $__astroPHP_M, $t3)[1]);
do {
$t4 = $l2 + 32; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l2 + 28; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l5 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = ((((unpack('V', $__astroPHP_M, $t4)[1]) - $l5) & 0xFFFFFFFF) >= $l1);
if ($t6) { break 1; }
f2851(($l2 + 24) & 0xFFFFFFFF, $l1);
$t7 = $l2 + 28; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l5 = unpack('V', $__astroPHP_M, $t7)[1];
} while (false);
do {
$t8 = ($l1 === 0);
if ($t8) { break 1; }
__copy($__astroPHP_M, $l5, $l4, $l1);
} while (false);
$t9 = $l2 + 28; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = $l2 + 28; $t11 = ((unpack('V', $__astroPHP_M, $t9)[1]) + $l1) & 0xFFFFFFFF; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$l6 = ($l0 + 64) & 0xFFFFFFFF;
$l7 = ($l0 + 152) & 0xFFFFFFFF;
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t12 = $l0 + 48; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l1 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l0 + 56; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l5 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = f514($l0);
$t15 = $l2 + 43; $t16 = 1; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255);
f532($l0, ($l2 + 24) & 0xFFFFFFFF, 0, ($l2 + 43) & 0xFFFFFFFF);
do {
$t17 = $l2 + 43; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$t18 = ord($__astroPHP_M[$t17]);
if ($t18) { break 1; }
$t19 = $l0 + 56; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = $l0 + 48; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = f533(($l5 - $l1) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t19)[1]) - (unpack('V', $__astroPHP_M, $t20)[1])) & 0xFFFFFFFF);
f306($l7, $t21);
} while (false);
$t22 = $l0 + 56; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l1 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = $l2 + 44; $t24 = $l1; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t25 = $l0 + 52; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = ($l1 === (unpack('V', $__astroPHP_M, $t25)[1]));
if ($t26) { break 2; }
do {
$t27 = $l1; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$l5 = ord($__astroPHP_M[$t27]);
$t28 = $l5 + 1082368; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$t29 = ord($__astroPHP_M[$t28]);
if ($t29) { break 1; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t30 = $l0 + 56; $t31 = $l1; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
continue 2;
} while (false);
do {
do {
do {
$t32 = ($l5 === 34);
if ($t32) { break 1; }
$t33 = ($l5 === 92);
if ($t33) { break 2; }
$t34 = ($l5 === 239);
if ($t34) { break 3; }
$t35 = f513($l2, $l0);
break 7;
} while (false);
$t36 = $l2 + 44; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
f512($l2, $l3, unpack('V', $__astroPHP_M, $t36)[1]);
$t37 = $l2; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l3 = unpack('V', $__astroPHP_M, $t37)[1];
do {
$t38 = $l2 + 32; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = $l2 + 28; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l5 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = $l2 + 4; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l1 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = ((((unpack('V', $__astroPHP_M, $t38)[1]) - $l5) & 0xFFFFFFFF) >= $l1);
if ($t41) { break 1; }
f2851(($l2 + 24) & 0xFFFFFFFF, $l1);
$t42 = $l2 + 28; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l5 = unpack('V', $__astroPHP_M, $t42)[1];
} while (false);
do {
$t43 = ($l1 === 0);
if ($t43) { break 1; }
__copy($__astroPHP_M, $l5, $l3, $l1);
} while (false);
$t44 = $l0 + 56; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$t45 = $l0 + 56; $t46 = ((unpack('V', $__astroPHP_M, $t44)[1]) + 1) & 0xFFFFFFFF; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l2 + 28; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l1 = ((unpack('V', $__astroPHP_M, $t47)[1]) + $l1) & 0xFFFFFFFF;
$t48 = $l2 + 28; $t49 = $l1; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l2 + 24; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l5 = unpack('V', $__astroPHP_M, $t50)[1];
f534($l0, $l5, ($l1 - $l5) & 0xFFFFFFFF);
$l0 = 160;
break 7;
} while (false);
$t51 = $l2 + 44; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
f512(($l2 + 8) & 0xFFFFFFFF, $l3, unpack('V', $__astroPHP_M, $t51)[1]);
$t52 = $l2 + 8; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l4 = unpack('V', $__astroPHP_M, $t52)[1];
do {
$t53 = $l2 + 32; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = $l2 + 28; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$l5 = unpack('V', $__astroPHP_M, $t54)[1];
$t55 = $l2 + 12; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l1 = unpack('V', $__astroPHP_M, $t55)[1];
$t56 = ((((unpack('V', $__astroPHP_M, $t53)[1]) - $l5) & 0xFFFFFFFF) >= $l1);
if ($t56) { break 1; }
f2851(($l2 + 24) & 0xFFFFFFFF, $l1);
$t57 = $l2 + 28; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l5 = unpack('V', $__astroPHP_M, $t57)[1];
} while (false);
do {
$t58 = ($l1 === 0);
if ($t58) { break 1; }
__copy($__astroPHP_M, $l5, $l4, $l1);
} while (false);
$t59 = $l2 + 28; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$t60 = $l2 + 28; $t61 = ((unpack('V', $__astroPHP_M, $t59)[1]) + $l1) & 0xFFFFFFFF; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
continue 4;
} while (false);
$t62 = $l2 + 52; $t63 = $l6; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l2 + 48; $t65 = $l3; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l2 + 60; $t67 = ($l2 + 24) & 0xFFFFFFFF; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l2 + 56; $t69 = ($l2 + 44) & 0xFFFFFFFF; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
f511(($l2 + 48) & 0xFFFFFFFF);
$t70 = $l0 + 56; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$l1 = unpack('V', $__astroPHP_M, $t70)[1];
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
break;
}
$t71 = $l6; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$t72 = $l3; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$t73 = f515(unpack('V', $__astroPHP_M, $t71)[1], ($l1 - (unpack('V', $__astroPHP_M, $t72)[1])) & 0xFFFFFFFF);
f306($l7, $t73);
} while (false);
$l0 = 1;
} while (false);
$__astroPHP_G0 = ($l2 + 64) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f531($l0, $l1, $l2) {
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
do {
do {
$t0 = $l1;
if ($t0) { break 1; }
$l4 = 1;
$l1 = 1;
break 2;
} while (false);
$t1 = (__s32($l1) <= __s32(4294967295));
if ($t1) { break 2; }
do {
do {
$t2 = $l2 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l5 + 16; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l1 > $l4);
if ($t4) { break 1; }
$l4 = ($l4 - $l1) & 0xFFFFFFFF;
$t5 = $l5; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = ($l4 < (unpack('V', $__astroPHP_M, $t5)[1]));
if ($t6) { break 1; }
$t7 = $l5 + 16; $t8 = $l4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
break 2;
} while (false);
$t9 = f2853($l2, 1, $l1);
$l4 = $t9;
$t10 = ($l4 === 0);
if ($t10) { break 4; }
} while (false);
$l1 = ($l4 + $l1) & 0xFFFFFFFF;
} while (false);
$t11 = $l0 + 12; $t12 = $l2; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0 + 8; $t14 = $l1; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l0 + 4; $t16 = $l4; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l0; $t18 = $l4; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
return;
} while (false);
f2990(1065116, 30, ($l3 + 15) & 0xFFFFFFFF, 1065468, 1065148);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2855();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f532($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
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
$t0 = f758(($l0 + 48) & 0xFFFFFFFF);
$l5 = $t0;
$t1 = ($l5 + 4294967186) & 0xFFFFFFFF;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 9; } elseif ($t1 === 2) { break 9; } elseif ($t1 === 3) { break 9; } elseif ($t1 === 4) { break 3; } elseif ($t1 === 5) { break 9; } elseif ($t1 === 6) { break 4; } elseif ($t1 === 7) { break 7; } elseif ($t1 === 8) { break 5; } elseif ($t1 === 9) { break 9; } elseif ($t1 === 10) { break 6; } else { break 1; }
} while (false);
do {
do {
do {
do {
do {
$t2 = ($l5 + 4294967286) & 0xFFFFFFFF;
if ($t2 === 0) { break 23; } elseif ($t2 === 1) { break 13; } elseif ($t2 === 2) { break 13; } elseif ($t2 === 3) { break 2; } else { break 1; }
} while (false);
do {
$t3 = ($l5 + 4294967198) & 0xFFFFFFFF;
if ($t3 === 0) { break 4; } elseif ($t3 === 1) { break 13; } elseif ($t3 === 2) { break 13; } elseif ($t3 === 3) { break 13; } elseif ($t3 === 4) { break 5; } else { break 1; }
} while (false);
$t4 = ((($l5 + 4294959064) & 0xFFFFFFFF) < 2);
if ($t4) { break 22; }
$t5 = ($l5 === 34);
if ($t5) { break 2; }
$t6 = ($l5 === 39);
if ($t6) { break 2; }
$t7 = ($l5 === 48);
if ($t7) { break 11; }
$t8 = ($l5 === 92);
if ($t8) { break 2; }
$t9 = ($l5 !== 4294967295);
if ($t9) { break 12; }
$t10 = $l0 + 64; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = $l0 + 56; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = $l0 + 48; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = f515(unpack('V', $__astroPHP_M, $t10)[1], ((unpack('V', $__astroPHP_M, $t11)[1]) - (unpack('V', $__astroPHP_M, $t12)[1])) & 0xFFFFFFFF);
f306(($l0 + 152) & 0xFFFFFFFF, $t13);
break 22;
} while (false);
$t14 = $l0 + 56; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l1 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l0 + 52; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = ($l1 === (unpack('V', $__astroPHP_M, $t15)[1]));
if ($t16) { break 21; }
$t17 = $l1; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$t18 = ((ord($__astroPHP_M[$t17])) !== 10);
if ($t18) { break 21; }
$t19 = $l0 + 56; $t20 = ($l1 + 1) & 0xFFFFFFFF; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
break 21;
} while (false);
do {
$t21 = $l1 + 4; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l0 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = $l1 + 8; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = ($l0 !== (unpack('V', $__astroPHP_M, $t22)[1]));
if ($t23) { break 1; }
f2856($l1);
$t24 = $l1 + 4; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l0 = unpack('V', $__astroPHP_M, $t24)[1];
} while (false);
$t25 = $l0; $t26 = $l5; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255);
$t27 = $l1 + 4; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = $l1 + 4; $t29 = ((unpack('V', $__astroPHP_M, $t27)[1]) + 1) & 0xFFFFFFFF; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
break 20;
} while (false);
do {
$t30 = $l1 + 4; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l0 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = $l1 + 8; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = ($l0 !== (unpack('V', $__astroPHP_M, $t31)[1]));
if ($t32) { break 1; }
f2856($l1);
$t33 = $l1 + 4; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l0 = unpack('V', $__astroPHP_M, $t33)[1];
} while (false);
$t34 = $l0; $t35 = 8; if ($t34 < 0 || $t34 + 1 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255);
$t36 = $l1 + 4; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = $l1 + 4; $t38 = ((unpack('V', $__astroPHP_M, $t36)[1]) + 1) & 0xFFFFFFFF; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
break 19;
} while (false);
do {
$t39 = $l1 + 4; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l0 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = $l1 + 8; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = ($l0 !== (unpack('V', $__astroPHP_M, $t40)[1]));
if ($t41) { break 1; }
f2856($l1);
$t42 = $l1 + 4; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l0 = unpack('V', $__astroPHP_M, $t42)[1];
} while (false);
$t43 = $l0; $t44 = 12; if ($t43 < 0 || $t43 + 1 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255);
$t45 = $l1 + 4; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = $l1 + 4; $t47 = ((unpack('V', $__astroPHP_M, $t45)[1]) + 1) & 0xFFFFFFFF; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
break 18;
} while (false);
do {
$t48 = $l1 + 4; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l0 = unpack('V', $__astroPHP_M, $t48)[1];
$t49 = $l1 + 8; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$t50 = ($l0 !== (unpack('V', $__astroPHP_M, $t49)[1]));
if ($t50) { break 1; }
f2856($l1);
$t51 = $l1 + 4; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l0 = unpack('V', $__astroPHP_M, $t51)[1];
} while (false);
$t52 = $l0; $t53 = 10; if ($t52 < 0 || $t52 + 1 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255);
$t54 = $l1 + 4; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = $l1 + 4; $t56 = ((unpack('V', $__astroPHP_M, $t54)[1]) + 1) & 0xFFFFFFFF; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
break 17;
} while (false);
do {
$t57 = $l1 + 4; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l0 = unpack('V', $__astroPHP_M, $t57)[1];
$t58 = $l1 + 8; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$t59 = ($l0 !== (unpack('V', $__astroPHP_M, $t58)[1]));
if ($t59) { break 1; }
f2856($l1);
$t60 = $l1 + 4; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$l0 = unpack('V', $__astroPHP_M, $t60)[1];
} while (false);
$t61 = $l0; $t62 = 13; if ($t61 < 0 || $t61 + 1 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255);
$t63 = $l1 + 4; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$t64 = $l1 + 4; $t65 = ((unpack('V', $__astroPHP_M, $t63)[1]) + 1) & 0xFFFFFFFF; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
break 16;
} while (false);
do {
$t66 = $l1 + 4; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$l0 = unpack('V', $__astroPHP_M, $t66)[1];
$t67 = $l1 + 8; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$t68 = ($l0 !== (unpack('V', $__astroPHP_M, $t67)[1]));
if ($t68) { break 1; }
f2856($l1);
$t69 = $l1 + 4; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$l0 = unpack('V', $__astroPHP_M, $t69)[1];
} while (false);
$t70 = $l0; $t71 = 9; if ($t70 < 0 || $t70 + 1 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255);
$t72 = $l1 + 4; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$t73 = $l1 + 4; $t74 = ((unpack('V', $__astroPHP_M, $t72)[1]) + 1) & 0xFFFFFFFF; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$__astroPHP_M[$t73] = chr($t74 & 255); $__astroPHP_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroPHP_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroPHP_M[$t73 + 3] = chr(($t74 >> 24) & 255);
break 15;
} while (false);
do {
$t75 = $l1 + 4; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$l0 = unpack('V', $__astroPHP_M, $t75)[1];
$t76 = $l1 + 8; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$t77 = ($l0 !== (unpack('V', $__astroPHP_M, $t76)[1]));
if ($t77) { break 1; }
f2856($l1);
$t78 = $l1 + 4; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$l0 = unpack('V', $__astroPHP_M, $t78)[1];
} while (false);
$t79 = $l0; $t80 = 11; if ($t79 < 0 || $t79 + 1 > $__astroPHP_N) __oob($t79);
$__astroPHP_M[$t79] = chr($t80 & 255);
$t81 = $l1 + 4; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$t82 = $l1 + 4; $t83 = ((unpack('V', $__astroPHP_M, $t81)[1]) + 1) & 0xFFFFFFFF; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255); $__astroPHP_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroPHP_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroPHP_M[$t82 + 3] = chr(($t83 >> 24) & 255);
break 14;
} while (false);
f1285(($l4 + 32) & 0xFFFFFFFF, $l0);
$l2 = 1;
do {
$t84 = $l4 + 32; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$t85 = ((unpack('V', $__astroPHP_M, $t84)[1]) !== 1);
if ($t85) { break 1; }
$t86 = $l4 + 36; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$l6 = unpack('V', $__astroPHP_M, $t86)[1];
f1285(($l4 + 24) & 0xFFFFFFFF, $l0);
$l2 = 1;
$t87 = $l4 + 24; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$t88 = (((unpack('V', $__astroPHP_M, $t87)[1]) & 1) === 0);
if ($t88) { break 1; }
$t89 = $l4 + 28; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$l5 = (unpack('V', $__astroPHP_M, $t89)[1]) | (($l6 << (4 & 31)) & 0xFFFFFFFF);
$l2 = 0;
} while (false);
do {
$t90 = $l2;
if ($t90) { break 1; }
$t91 = (((($l5 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232);
if ($t91) { break 1; }
$t92 = ($l5 === 4294967295);
if ($t92) { break 1; }
do {
$t93 = ($l5 < 128);
if ($t93) { break 1; }
$t94 = $l4 + 44; $t95 = 0; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255); $__astroPHP_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroPHP_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroPHP_M[$t94 + 3] = chr(($t95 >> 24) & 255);
f395(($l4 + 16) & 0xFFFFFFFF, $l5, ($l4 + 44) & 0xFFFFFFFF);
$t96 = $l4 + 16; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$l3 = unpack('V', $__astroPHP_M, $t96)[1];
do {
$t97 = $l1 + 8; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$t98 = $l1 + 4; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$l5 = unpack('V', $__astroPHP_M, $t98)[1];
$t99 = $l4 + 20; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$l0 = unpack('V', $__astroPHP_M, $t99)[1];
$t100 = ((((unpack('V', $__astroPHP_M, $t97)[1]) - $l5) & 0xFFFFFFFF) >= $l0);
if ($t100) { break 1; }
f2851($l1, $l0);
$t101 = $l1 + 4; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$l5 = unpack('V', $__astroPHP_M, $t101)[1];
} while (false);
do {
$t102 = ($l0 === 0);
if ($t102) { break 1; }
__copy($__astroPHP_M, $l5, $l3, $l0);
} while (false);
$t103 = $l1 + 4; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$t104 = $l1 + 4; $t105 = ((unpack('V', $__astroPHP_M, $t103)[1]) + $l0) & 0xFFFFFFFF; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$__astroPHP_M[$t104] = chr($t105 & 255); $__astroPHP_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroPHP_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroPHP_M[$t104 + 3] = chr(($t105 >> 24) & 255);
break 15;
} while (false);
do {
$t106 = $l1 + 4; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$l0 = unpack('V', $__astroPHP_M, $t106)[1];
$t107 = $l1 + 8; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$t108 = ($l0 !== (unpack('V', $__astroPHP_M, $t107)[1]));
if ($t108) { break 1; }
f2856($l1);
$t109 = $l1 + 4; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$l0 = unpack('V', $__astroPHP_M, $t109)[1];
} while (false);
$t110 = $l0; $t111 = $l5; if ($t110 < 0 || $t110 + 1 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255);
$t112 = $l1 + 4; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$t113 = $l1 + 4; $t114 = ((unpack('V', $__astroPHP_M, $t112)[1]) + 1) & 0xFFFFFFFF; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$__astroPHP_M[$t113] = chr($t114 & 255); $__astroPHP_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroPHP_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroPHP_M[$t113 + 3] = chr(($t114 >> 24) & 255);
break 14;
} while (false);
$t115 = $l3; $t116 = 0; if ($t115 < 0 || $t115 + 1 > $__astroPHP_N) __oob($t115);
$__astroPHP_M[$t115] = chr($t116 & 255);
break 13;
} while (false);
f1297($l0, $l1, $l3);
break 12;
} while (false);
do {
$t117 = $l0 + 56; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$l6 = unpack('V', $__astroPHP_M, $t117)[1];
$t118 = $l0 + 52; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$t119 = ($l6 === (unpack('V', $__astroPHP_M, $t118)[1]));
if ($t119) { break 1; }
$t120 = $l6; if ($t120 < 0 || $t120 + 1 > $__astroPHP_N) __oob($t120);
$t121 = (((((ord($__astroPHP_M[$t120])) + 4294967248) & 0xFFFFFFFF) & 255) < 10);
if ($t121) { break 3; }
} while (false);
do {
$t122 = $l1 + 4; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$l0 = unpack('V', $__astroPHP_M, $t122)[1];
$t123 = $l1 + 8; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$t124 = ($l0 !== (unpack('V', $__astroPHP_M, $t123)[1]));
if ($t124) { break 1; }
f2856($l1);
$t125 = $l1 + 4; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$l0 = unpack('V', $__astroPHP_M, $t125)[1];
} while (false);
$t126 = $l0; $t127 = 0; if ($t126 < 0 || $t126 + 1 > $__astroPHP_N) __oob($t126);
$__astroPHP_M[$t126] = chr($t127 & 255);
$t128 = $l1 + 4; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$t129 = $l1 + 4; $t130 = ((unpack('V', $__astroPHP_M, $t128)[1]) + 1) & 0xFFFFFFFF; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$__astroPHP_M[$t129] = chr($t130 & 255); $__astroPHP_M[$t129 + 1] = chr(($t130 >> 8) & 255); $__astroPHP_M[$t129 + 2] = chr(($t130 >> 16) & 255); $__astroPHP_M[$t129 + 3] = chr(($t130 >> 24) & 255);
break 11;
} while (false);
$t131 = (($l5 & 4294967288) === 48);
if ($t131) { break 3; }
$t132 = ($l5 !== 48);
if ($t132) { break 2; }
$t133 = $l2;
if ($t133) { break 8; }
break 9;
} while (false);
$t134 = $l2;
if ($t134) { break 7; }
$l2 = 48;
$l3 = 0;
break 3;
} while (false);
do {
$t135 = ($l2 === 0);
if ($t135) { break 1; }
$t136 = ((($l5 + 4294967247) & 0xFFFFFFFF) < 9);
if ($t136) { break 5; }
} while (false);
$t137 = ($l5 < 128);
if ($t137) { break 7; }
$t138 = $l4 + 44; $t139 = 0; if ($t138 < 0 || $t138 + 4 > $__astroPHP_N) __oob($t138);
$__astroPHP_M[$t138] = chr($t139 & 255); $__astroPHP_M[$t138 + 1] = chr(($t139 >> 8) & 255); $__astroPHP_M[$t138 + 2] = chr(($t139 >> 16) & 255); $__astroPHP_M[$t138 + 3] = chr(($t139 >> 24) & 255);
f395(($l4 + 8) & 0xFFFFFFFF, $l5, ($l4 + 44) & 0xFFFFFFFF);
$t140 = $l4 + 8; if ($t140 < 0 || $t140 + 4 > $__astroPHP_N) __oob($t140);
$l3 = unpack('V', $__astroPHP_M, $t140)[1];
do {
$t141 = $l1 + 8; if ($t141 < 0 || $t141 + 4 > $__astroPHP_N) __oob($t141);
$t142 = $l1 + 4; if ($t142 < 0 || $t142 + 4 > $__astroPHP_N) __oob($t142);
$l5 = unpack('V', $__astroPHP_M, $t142)[1];
$t143 = $l4 + 12; if ($t143 < 0 || $t143 + 4 > $__astroPHP_N) __oob($t143);
$l0 = unpack('V', $__astroPHP_M, $t143)[1];
$t144 = ((((unpack('V', $__astroPHP_M, $t141)[1]) - $l5) & 0xFFFFFFFF) >= $l0);
if ($t144) { break 1; }
f2851($l1, $l0);
$t145 = $l1 + 4; if ($t145 < 0 || $t145 + 4 > $__astroPHP_N) __oob($t145);
$l5 = unpack('V', $__astroPHP_M, $t145)[1];
} while (false);
do {
$t146 = ($l0 === 0);
if ($t146) { break 1; }
__copy($__astroPHP_M, $l5, $l3, $l0);
} while (false);
$t147 = $l1 + 4; if ($t147 < 0 || $t147 + 4 > $__astroPHP_N) __oob($t147);
$t148 = $l1 + 4; $t149 = ((unpack('V', $__astroPHP_M, $t147)[1]) + $l0) & 0xFFFFFFFF; if ($t148 < 0 || $t148 + 4 > $__astroPHP_N) __oob($t148);
$__astroPHP_M[$t148] = chr($t149 & 255); $__astroPHP_M[$t148 + 1] = chr(($t149 >> 8) & 255); $__astroPHP_M[$t148 + 2] = chr(($t149 >> 16) & 255); $__astroPHP_M[$t148 + 3] = chr(($t149 >> 24) & 255);
break 8;
} while (false);
$t150 = $l2;
if ($t150) { break 2; }
$l3 = ($l5 + 4294967248) & 0xFFFFFFFF;
$l2 = $l5;
$t151 = $l0 + 56; if ($t151 < 0 || $t151 + 4 > $__astroPHP_N) __oob($t151);
$l6 = unpack('V', $__astroPHP_M, $t151)[1];
$t152 = $l0 + 52; if ($t152 < 0 || $t152 + 4 > $__astroPHP_N) __oob($t152);
$t153 = ($l6 === (unpack('V', $__astroPHP_M, $t152)[1]));
if ($t153) { break 4; }
} while (false);
$t154 = $l6; if ($t154 < 0 || $t154 + 1 > $__astroPHP_N) __oob($t154);
$t155 = (((ord($__astroPHP_M[$t154])) & 248) !== 48);
if ($t155) { break 3; }
$t156 = f514($l0);
$l3 = ((((($l3 << (3 & 31)) & 0xFFFFFFFF) + $t156) & 0xFFFFFFFF) + 4294967248) & 0xFFFFFFFF;
$t157 = ($l5 > 51);
if ($t157) { break 3; }
$t158 = $l0 + 56; if ($t158 < 0 || $t158 + 4 > $__astroPHP_N) __oob($t158);
$l5 = unpack('V', $__astroPHP_M, $t158)[1];
$t159 = $l0 + 52; if ($t159 < 0 || $t159 + 4 > $__astroPHP_N) __oob($t159);
$t160 = ($l5 === (unpack('V', $__astroPHP_M, $t159)[1]));
if ($t160) { break 3; }
$t161 = $l5; if ($t161 < 0 || $t161 + 1 > $__astroPHP_N) __oob($t161);
$t162 = (((ord($__astroPHP_M[$t161])) & 248) !== 48);
if ($t162) { break 3; }
$t163 = f514($l0);
$l3 = __s8_32((((((($l3 << (3 & 31)) & 0xFFFFFFFF) + $t163) & 0xFFFFFFFF) + 4294967248) & 0xFFFFFFFF) & 255);
$t164 = (__s32($l3) > __s32(4294967295));
if ($t164) { break 3; }
$l5 = $l3 & 191;
$l3 = ($l2 + 4294967184) & 0xFFFFFFFF;
do {
$t165 = $l1 + 8; if ($t165 < 0 || $t165 + 4 > $__astroPHP_N) __oob($t165);
$t166 = $l1 + 4; if ($t166 < 0 || $t166 + 4 > $__astroPHP_N) __oob($t166);
$l0 = unpack('V', $__astroPHP_M, $t166)[1];
$t167 = ((((unpack('V', $__astroPHP_M, $t165)[1]) - $l0) & 0xFFFFFFFF) > 1);
if ($t167) { break 1; }
f2851($l1, 2);
$t168 = $l1 + 4; if ($t168 < 0 || $t168 + 4 > $__astroPHP_N) __oob($t168);
$l0 = unpack('V', $__astroPHP_M, $t168)[1];
} while (false);
$t169 = $l0 + 1; $t170 = $l5; if ($t169 < 0 || $t169 + 1 > $__astroPHP_N) __oob($t169);
$__astroPHP_M[$t169] = chr($t170 & 255);
$t171 = $l0; $t172 = $l3; if ($t171 < 0 || $t171 + 1 > $__astroPHP_N) __oob($t171);
$__astroPHP_M[$t171] = chr($t172 & 255);
$t173 = $l1 + 4; if ($t173 < 0 || $t173 + 4 > $__astroPHP_N) __oob($t173);
$t174 = $l1 + 4; $t175 = ((unpack('V', $__astroPHP_M, $t173)[1]) + 2) & 0xFFFFFFFF; if ($t174 < 0 || $t174 + 4 > $__astroPHP_N) __oob($t174);
$__astroPHP_M[$t174] = chr($t175 & 255); $__astroPHP_M[$t174 + 1] = chr(($t175 >> 8) & 255); $__astroPHP_M[$t174 + 2] = chr(($t175 >> 16) & 255); $__astroPHP_M[$t174 + 3] = chr(($t175 >> 24) & 255);
break 6;
} while (false);
$t176 = ($l5 === 48);
if ($t176) { break 3; }
} while (false);
$t177 = $l3; $t178 = 0; if ($t177 < 0 || $t177 + 1 > $__astroPHP_N) __oob($t177);
$__astroPHP_M[$t177] = chr($t178 & 255);
break 4;
} while (false);
do {
$t179 = $l1 + 4; if ($t179 < 0 || $t179 + 4 > $__astroPHP_N) __oob($t179);
$l0 = unpack('V', $__astroPHP_M, $t179)[1];
$t180 = $l1 + 8; if ($t180 < 0 || $t180 + 4 > $__astroPHP_N) __oob($t180);
$t181 = ($l0 !== (unpack('V', $__astroPHP_M, $t180)[1]));
if ($t181) { break 1; }
f2856($l1);
$t182 = $l1 + 4; if ($t182 < 0 || $t182 + 4 > $__astroPHP_N) __oob($t182);
$l0 = unpack('V', $__astroPHP_M, $t182)[1];
} while (false);
$t183 = $l0; $t184 = $l3; if ($t183 < 0 || $t183 + 1 > $__astroPHP_N) __oob($t183);
$__astroPHP_M[$t183] = chr($t184 & 255);
$t185 = $l1 + 4; if ($t185 < 0 || $t185 + 4 > $__astroPHP_N) __oob($t185);
$t186 = $l1 + 4; $t187 = ((unpack('V', $__astroPHP_M, $t185)[1]) + 1) & 0xFFFFFFFF; if ($t186 < 0 || $t186 + 4 > $__astroPHP_N) __oob($t186);
$__astroPHP_M[$t186] = chr($t187 & 255); $__astroPHP_M[$t186 + 1] = chr(($t187 >> 8) & 255); $__astroPHP_M[$t186 + 2] = chr(($t187 >> 16) & 255); $__astroPHP_M[$t186 + 3] = chr(($t187 >> 24) & 255);
break 3;
} while (false);
$t188 = $l0 + 56; if ($t188 < 0 || $t188 + 4 > $__astroPHP_N) __oob($t188);
$l2 = unpack('V', $__astroPHP_M, $t188)[1];
$t189 = $l0 + 52; if ($t189 < 0 || $t189 + 4 > $__astroPHP_N) __oob($t189);
$t190 = ($l2 === (unpack('V', $__astroPHP_M, $t189)[1]));
if ($t190) { break 1; }
$t191 = $l2; if ($t191 < 0 || $t191 + 1 > $__astroPHP_N) __oob($t191);
$t192 = (((((ord($__astroPHP_M[$t191])) + 4294967248) & 0xFFFFFFFF) & 255) >= 10);
if ($t192) { break 1; }
$t193 = f514($l0);
$t194 = $l3; $t195 = 0; if ($t194 < 0 || $t194 + 1 > $__astroPHP_N) __oob($t194);
$__astroPHP_M[$t194] = chr($t195 & 255);
break 2;
} while (false);
do {
$t196 = $l1 + 4; if ($t196 < 0 || $t196 + 4 > $__astroPHP_N) __oob($t196);
$l0 = unpack('V', $__astroPHP_M, $t196)[1];
$t197 = $l1 + 8; if ($t197 < 0 || $t197 + 4 > $__astroPHP_N) __oob($t197);
$t198 = ($l0 !== (unpack('V', $__astroPHP_M, $t197)[1]));
if ($t198) { break 1; }
f2856($l1);
$t199 = $l1 + 4; if ($t199 < 0 || $t199 + 4 > $__astroPHP_N) __oob($t199);
$l0 = unpack('V', $__astroPHP_M, $t199)[1];
} while (false);
$t200 = $l0; $t201 = $l5; if ($t200 < 0 || $t200 + 1 > $__astroPHP_N) __oob($t200);
$__astroPHP_M[$t200] = chr($t201 & 255);
$t202 = $l1 + 4; if ($t202 < 0 || $t202 + 4 > $__astroPHP_N) __oob($t202);
$t203 = $l1 + 4; $t204 = ((unpack('V', $__astroPHP_M, $t202)[1]) + 1) & 0xFFFFFFFF; if ($t203 < 0 || $t203 + 4 > $__astroPHP_N) __oob($t203);
$__astroPHP_M[$t203] = chr($t204 & 255); $__astroPHP_M[$t203 + 1] = chr(($t204 >> 8) & 255); $__astroPHP_M[$t203 + 2] = chr(($t204 >> 16) & 255); $__astroPHP_M[$t203 + 3] = chr(($t204 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l4 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f533($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f447(1073469, 23);
$t1 = f2628($t0, $l0, $l1);
return $t1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f534($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l0 + 64; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
f1267(($l3 + 8) & 0xFFFFFFFF, $l0, unpack('V', $__astroPHP_M, $t0)[1], $l1, $l2);
$t1 = (($l0 + 74) & 0xFFFFFFFF); $t2 = 1; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f535($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$l3 = ($l0 + 48) & 0xFFFFFFFF;
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
f512(($l2 + 16) & 0xFFFFFFFF, $l3, unpack('V', $__astroPHP_M, $t0)[1]);
$t1 = $l2 + 16; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l4 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l2 + 20; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l1 = unpack('V', $__astroPHP_M, $t2)[1];
$l5 = ($l1 << (1 & 31)) & 0xFFFFFFFF;
$t3 = $l0 + 216; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
f531(($l2 + 24) & 0xFFFFFFFF, (($l5 > 16)) ? $l5 : 16, unpack('V', $__astroPHP_M, $t3)[1]);
do {
$t4 = $l2 + 32; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l2 + 28; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l5 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = ((((unpack('V', $__astroPHP_M, $t4)[1]) - $l5) & 0xFFFFFFFF) >= $l1);
if ($t6) { break 1; }
f2851(($l2 + 24) & 0xFFFFFFFF, $l1);
$t7 = $l2 + 28; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l5 = unpack('V', $__astroPHP_M, $t7)[1];
} while (false);
do {
$t8 = ($l1 === 0);
if ($t8) { break 1; }
__copy($__astroPHP_M, $l5, $l4, $l1);
} while (false);
$t9 = $l2 + 28; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = $l2 + 28; $t11 = ((unpack('V', $__astroPHP_M, $t9)[1]) + $l1) & 0xFFFFFFFF; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$l6 = ($l0 + 64) & 0xFFFFFFFF;
$l7 = ($l0 + 152) & 0xFFFFFFFF;
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t12 = $l0 + 48; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l1 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l0 + 56; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l5 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = f514($l0);
$t15 = $l2 + 43; $t16 = 1; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255);
f532($l0, ($l2 + 24) & 0xFFFFFFFF, 0, ($l2 + 43) & 0xFFFFFFFF);
do {
$t17 = $l2 + 43; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$t18 = ord($__astroPHP_M[$t17]);
if ($t18) { break 1; }
$t19 = $l0 + 56; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = $l0 + 48; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = f533(($l5 - $l1) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t19)[1]) - (unpack('V', $__astroPHP_M, $t20)[1])) & 0xFFFFFFFF);
f306($l7, $t21);
} while (false);
$t22 = $l0 + 56; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l1 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = $l2 + 44; $t24 = $l1; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t25 = $l0 + 52; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = ($l1 === (unpack('V', $__astroPHP_M, $t25)[1]));
if ($t26) { break 2; }
do {
$t27 = $l1; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$l5 = ord($__astroPHP_M[$t27]);
$t28 = $l5 + 1082624; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$t29 = ord($__astroPHP_M[$t28]);
if ($t29) { break 1; }
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t30 = $l0 + 56; $t31 = $l1; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
continue 2;
} while (false);
do {
do {
do {
$t32 = ($l5 === 39);
if ($t32) { break 1; }
$t33 = ($l5 === 92);
if ($t33) { break 2; }
$t34 = ($l5 === 239);
if ($t34) { break 3; }
$t35 = f513($l2, $l0);
break 7;
} while (false);
$t36 = $l2 + 44; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
f512($l2, $l3, unpack('V', $__astroPHP_M, $t36)[1]);
$t37 = $l2; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l3 = unpack('V', $__astroPHP_M, $t37)[1];
do {
$t38 = $l2 + 32; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = $l2 + 28; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l5 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = $l2 + 4; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l1 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = ((((unpack('V', $__astroPHP_M, $t38)[1]) - $l5) & 0xFFFFFFFF) >= $l1);
if ($t41) { break 1; }
f2851(($l2 + 24) & 0xFFFFFFFF, $l1);
$t42 = $l2 + 28; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l5 = unpack('V', $__astroPHP_M, $t42)[1];
} while (false);
do {
$t43 = ($l1 === 0);
if ($t43) { break 1; }
__copy($__astroPHP_M, $l5, $l3, $l1);
} while (false);
$t44 = $l0 + 56; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$t45 = $l0 + 56; $t46 = ((unpack('V', $__astroPHP_M, $t44)[1]) + 1) & 0xFFFFFFFF; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l2 + 28; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l1 = ((unpack('V', $__astroPHP_M, $t47)[1]) + $l1) & 0xFFFFFFFF;
$t48 = $l2 + 28; $t49 = $l1; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l2 + 24; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l5 = unpack('V', $__astroPHP_M, $t50)[1];
f534($l0, $l5, ($l1 - $l5) & 0xFFFFFFFF);
$l0 = 160;
break 7;
} while (false);
$t51 = $l2 + 44; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
f512(($l2 + 8) & 0xFFFFFFFF, $l3, unpack('V', $__astroPHP_M, $t51)[1]);
$t52 = $l2 + 8; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$l4 = unpack('V', $__astroPHP_M, $t52)[1];
do {
$t53 = $l2 + 32; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = $l2 + 28; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$l5 = unpack('V', $__astroPHP_M, $t54)[1];
$t55 = $l2 + 12; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l1 = unpack('V', $__astroPHP_M, $t55)[1];
$t56 = ((((unpack('V', $__astroPHP_M, $t53)[1]) - $l5) & 0xFFFFFFFF) >= $l1);
if ($t56) { break 1; }
f2851(($l2 + 24) & 0xFFFFFFFF, $l1);
$t57 = $l2 + 28; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l5 = unpack('V', $__astroPHP_M, $t57)[1];
} while (false);
do {
$t58 = ($l1 === 0);
if ($t58) { break 1; }
__copy($__astroPHP_M, $l5, $l4, $l1);
} while (false);
$t59 = $l2 + 28; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$t60 = $l2 + 28; $t61 = ((unpack('V', $__astroPHP_M, $t59)[1]) + $l1) & 0xFFFFFFFF; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
continue 4;
} while (false);
$t62 = $l2 + 52; $t63 = $l6; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l2 + 48; $t65 = $l3; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l2 + 60; $t67 = ($l2 + 24) & 0xFFFFFFFF; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l2 + 56; $t69 = ($l2 + 44) & 0xFFFFFFFF; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
f511(($l2 + 48) & 0xFFFFFFFF);
$t70 = $l0 + 56; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$l1 = unpack('V', $__astroPHP_M, $t70)[1];
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
break;
}
$t71 = $l6; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$t72 = $l3; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$t73 = f515(unpack('V', $__astroPHP_M, $t71)[1], ($l1 - (unpack('V', $__astroPHP_M, $t72)[1])) & 0xFFFFFFFF);
f306($l7, $t73);
} while (false);
$l0 = 1;
} while (false);
$__astroPHP_G0 = ($l2 + 64) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f536($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l2 + 1; if ($t2 < 0 || $t2 + 2 > $__astroPHP_N) __oob($t2);
$l3 = ((ord($__astroPHP_M[$t2]) | (ord($__astroPHP_M[$t2 + 1]) << 8))) & 65279;
$t3 = ($l3 === 43136);
if ($t3) { break 1; }
$l0 = ($l2 + 2) & 0xFFFFFFFF;
break 2;
} while (false);
$t4 = $l0 + 12; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l0 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = (unpack('V', $__astroPHP_M, $t5)[1]); if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = $l0 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l4 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l0 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l4 + 4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
f537(unpack('V', $__astroPHP_M, $t4)[1], unpack('V', $__astroPHP_M, $t6)[1], ($l2 - $l0) & 0xFFFFFFFF, $l0, ((unpack('V', $__astroPHP_M, $t9)[1]) - $l0) & 0xFFFFFFFF);
$t10 = $l1; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l0 = ((unpack('V', $__astroPHP_M, $t10)[1]) + 3) & 0xFFFFFFFF;
} while (false);
$t11 = $l1; $t12 = $l0; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
return (int)(($l3 !== 43136));
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f537($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l5 = 0;
$l5 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
$t0 = $l5 + 8; $t1 = 1099511627776; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
__st64($__astroPHP_M, $t0, $t1);
$t2 = $l5 + 4; $t3 = $l2; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$__astroPHP_M[$t2] = chr($t3 & 255); $__astroPHP_M[$t2 + 1] = chr(($t3 >> 8) & 255); $__astroPHP_M[$t2 + 2] = chr(($t3 >> 16) & 255); $__astroPHP_M[$t2 + 3] = chr(($t3 >> 24) & 255);
$t4 = $l5; $t5 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
f1402($l0, $l5, $l3, $l4);
$__astroPHP_G0 = ($l5 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f538($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$t0 = $l0 + 52; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 56; $t2 = $l1; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0 + 64; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l0 + 48; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = f515(unpack('V', $__astroPHP_M, $t3)[1], ($l1 - (unpack('V', $__astroPHP_M, $t4)[1])) & 0xFFFFFFFF);
f306(($l0 + 152) & 0xFFFFFFFF, $t5);
return 1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f539($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$l4 = (($l2 > $l3)) ? $l2 : $l3;
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = ((unpack('V', $__astroPHP_M, $t2)[1]) + (__mul32($l2, 12))) & 0xFFFFFFFF;
$t3 = $l1 + 12; if ($t3 < 0 || $t3 + 2 > $__astroPHP_N) __oob($t3);
$l5 = (ord($__astroPHP_M[$t3]) | (ord($__astroPHP_M[$t3 + 1]) << 8));
$t4 = $l1 + 14; if ($t4 < 0 || $t4 + 2 > $__astroPHP_N) __oob($t4);
$l6 = (ord($__astroPHP_M[$t4]) | (ord($__astroPHP_M[$t4 + 1]) << 8));
$l7 = $l6 & 65535;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
$t5 = ($l4 === $l2);
if ($t5) { break 1; }
do {
do {
$t6 = ($l7 === 0);
if ($t6) { break 1; }
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t7 = $l1 + 8; $t8 = $l2; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = (($l3 + 4) & 0xFFFFFFFF); if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l8 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l8;
if ($t10) { break 2; }
break 4;
} while (false);
$t11 = $l0; $t12 = 0; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
return;
} while (false);
$t13 = (($l3 + 8) & 0xFFFFFFFF); if ($t13 < 0 || $t13 + 2 > $__astroPHP_N) __oob($t13);
$l9 = (ord($__astroPHP_M[$t13]) | (ord($__astroPHP_M[$t13 + 1]) << 8));
$t14 = ((($l9 & $l6) & 65535) === 0);
if ($t14) { break 2; }
$t15 = ((($l5 & $l9) & 65535) !== ($l9 & 65535));
if ($t15) { break 2; }
$t16 = $l0 + 8; $t17 = $l9; if ($t16 < 0 || $t16 + 2 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255);
$t18 = $l0 + 4; $t19 = $l8; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$t20 = $l3; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = $l0; $t22 = unpack('V', $__astroPHP_M, $t20)[1]; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l1 + 14; $t24 = $l6 & ($l9 ^ 4294967295); if ($t23 < 0 || $t23 + 2 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255);
return;
} while (false);
$t25 = $l0; $t26 = 0; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
return;
} while (false);
$l3 = ($l3 + 12) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f540($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ((unpack('V', $__astroPHP_M, $t0)[1]) === 4294967294);
if ($t1) { break 1; }
f541($l0);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f541($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ((unpack('V', $__astroPHP_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
f26($l0);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f542($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ((unpack('V', $__astroPHP_M, $t0)[1]) === 0);
if ($t1) { break 1; }
f543($l0);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f543($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l0 = unpack('V', $__astroPHP_M, $t0)[1];
f541($l0);
f439(($l0 + 12) & 0xFFFFFFFF);
f540(($l0 + 24) & 0xFFFFFFFF);
f540(($l0 + 36) & 0xFFFFFFFF);
f540(($l0 + 48) & 0xFFFFFFFF);
f540(($l0 + 60) & 0xFFFFFFFF);
f540(($l0 + 72) & 0xFFFFFFFF);
f139($l0, 88, 4);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f544($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
do {
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ((unpack('V', $__astroPHP_M, $t0)[1]) !== 1);
if ($t1) { break 1; }
$t2 = $l0 + 64; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l1 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l1 === 0);
if ($t3) { break 1; }
$t4 = $l0 + 60; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
f174(unpack('V', $__astroPHP_M, $t4)[1], 1, $l1);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f545($l0) {
\AstroPHP\Internal\Budget::enter();
try {
f546($l0);
f547($l0);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f546($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$t0 = $l0 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l0 = unpack('V', $__astroPHP_M, $t1)[1];
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t2 = ($l1 === 0);
if ($t2) { break 2; }
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
f543($l0);
$l0 = ($l0 + 4) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f547($l0) {
\AstroPHP\Internal\Budget::enter();
try {
f1536($l0, 4, 4);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f548($l0) {
\AstroPHP\Internal\Budget::enter();
try {
f1451($l0);
f2666($l0);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f549($l0) {
\AstroPHP\Internal\Budget::enter();
try {
f1451($l0);
f547($l0);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f550($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
do {
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l1 === 0);
if ($t1) { break 1; }
$t2 = $l0; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
f174(unpack('V', $__astroPHP_M, $t2)[1], 4, ($l1 << (3 & 31)) & 0xFFFFFFFF);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f551($l0) {
\AstroPHP\Internal\Budget::enter();
try {
f2692(($l0 + 12) & 0xFFFFFFFF);
f552(($l0 + 28) & 0xFFFFFFFF);
f553(($l0 + 44) & 0xFFFFFFFF);
f554($l0);
f555($l0);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f552($l0) {
\AstroPHP\Internal\Budget::enter();
try {
f487($l0, $l0, 36, 8);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f553($l0) {
\AstroPHP\Internal\Budget::enter();
try {
f487($l0, $l0, 12, 8);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f554($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$t0 = $l0 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l1 = ((unpack('V', $__astroPHP_M, $t0)[1]) + 16) & 0xFFFFFFFF;
$t1 = $l0 + 8; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l0 = unpack('V', $__astroPHP_M, $t1)[1];
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t2 = ($l0 === 0);
if ($t2) { break 2; }
$l0 = ($l0 + 4294967295) & 0xFFFFFFFF;
f376($l1);
$l1 = ($l1 + 96) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f555($l0) {
\AstroPHP\Internal\Budget::enter();
try {
f1536($l0, 16, 96);
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f556($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$t0 = f514($l0);
$l1 = 92;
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
$t5 = ((ord($__astroPHP_M[$t4])) === 38);
if ($t5) { break 1; }
$t6 = $l2; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$t7 = ((ord($__astroPHP_M[$t6])) !== 61);
if ($t7) { break 3; }
$l1 = 95;
$l3 = 1;
break 2;
} while (false);
$l4 = ($l2 + 1) & 0xFFFFFFFF;
$t8 = $l0 + 56; $t9 = $l4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$l1 = 93;
$t10 = ($l4 === $l3);
if ($t10) { break 2; }
$t11 = $l4; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$t12 = ((ord($__astroPHP_M[$t11])) !== 61);
if ($t12) { break 2; }
$l1 = 94;
$l3 = 2;
} while (false);
$t13 = $l0 + 56; $t14 = ($l2 + $l3) & 0xFFFFFFFF; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
} while (false);
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f557($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$t0 = f514($l0);
$l1 = 143;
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
$t5 = ((ord($__astroPHP_M[$t4])) === 42);
if ($t5) { break 1; }
$t6 = $l2; if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$t7 = ((ord($__astroPHP_M[$t6])) !== 61);
if ($t7) { break 3; }
$l1 = 146;
$l3 = 1;
break 2;
} while (false);
$l4 = ($l2 + 1) & 0xFFFFFFFF;
$t8 = $l0 + 56; $t9 = $l4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$l1 = 144;
$t10 = ($l4 === $l3);
if ($t10) { break 2; }
$t11 = $l4; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$t12 = ((ord($__astroPHP_M[$t11])) !== 61);
if ($t12) { break 2; }
$l1 = 145;
$l3 = 2;
} while (false);
$t13 = $l0 + 56; $t14 = ($l2 + $l3) & 0xFFFFFFFF; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
} while (false);
return $l1;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f558($l0) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f514($l0);
return 168;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f559($l0) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f514($l0);
return 132;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f560($l0) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f514($l0);
return 109;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f561($l0) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f514($l0);
return 131;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f562($l0) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f514($l0);
return 108;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

function f563($l0) {
\AstroPHP\Internal\Budget::enter();
try {
$t0 = f514($l0);
return 99;
} finally { \AstroPHP\Internal\Budget::leave(); }
}

