<?php
namespace AstroPHP\Internal\Generated;
final class C376 {
public static function f376($l0) {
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
$l10 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l0 + 64; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l9 = unpack('P', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l2 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l0 + 60; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l0 + 72; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$l10 = unpack('P', $__astroPHP_M, $t3)[1];
$t4 = $l0 + 56; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l4 = unpack('V', $__astroPHP_M, $t4)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l10 = $l10;
$l4 = $l4;
do {
do {
do {
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$l5 = $l4;
$t5 = ($l3 >= $l5);
if ($t5) { break 1; }
do {
$t6 = ($l5 === $l2);
if ($t6) { break 1; }
$l4 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
$t7 = (($l5 + $l4) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$l6 = ord($__astroPHP_M[$t7]);
$t8 = $l6 + 1097344; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$t9 = ord($__astroPHP_M[$t8]);
if ($t9) { break 2; }
$l7 = ($l4 + 1) & 0xFFFFFFFF;
$l4 = $l7;
$t10 = ((($l5 + $l7) & 0xFFFFFFFF) === $l2);
if ($t10) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = $l4;
$l6 = $l6;
break 7;
} while (false);
$t11 = $l0 + 56; $t12 = $l2; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l0 + 64; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = $l0 + 48; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = C832::f832(unpack('V', $__astroPHP_M, $t13)[1], ($l2 - (unpack('V', $__astroPHP_M, $t14)[1])) & 0xFFFFFFFF);
$l7 = $t15;
do {
$t16 = $l0 + 160; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l4 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = $l0 + 152; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = ($l4 !== (unpack('V', $__astroPHP_M, $t17)[1]));
if ($t18) { break 1; }
C201::f201(($l0 + 152) & 0xFFFFFFFF);
} while (false);
$t19 = $l0 + 156; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = (((unpack('V', $__astroPHP_M, $t19)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t21 = $l7; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = $l0 + 160; $t23 = ($l4 + 1) & 0xFFFFFFFF; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$l4 = 0;
break 7;
} while (false);
$l8 = ($l5 + 32) & 0xFFFFFFFF;
$l4 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l4;
$l4 = ($l5 + $l7) & 0xFFFFFFFF;
$t24 = $l4; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$l6 = ord($__astroPHP_M[$t24]);
$t25 = $l6 + 1097344; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$t26 = ord($__astroPHP_M[$t25]);
if ($t26) { break 2; }
$t27 = (($l4 + 1) & 0xFFFFFFFF); if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$l6 = ord($__astroPHP_M[$t27]);
$t28 = $l6 + 1097344; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$t29 = ord($__astroPHP_M[$t28]);
if ($t29) { break 6; }
$t30 = (($l4 + 2) & 0xFFFFFFFF); if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$l6 = ord($__astroPHP_M[$t30]);
$t31 = $l6 + 1097344; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$t32 = ord($__astroPHP_M[$t31]);
if ($t32) { break 5; }
$t33 = (($l4 + 3) & 0xFFFFFFFF); if ($t33 < 0 || $t33 + 1 > $__astroPHP_N) __oob($t33);
$l4 = ord($__astroPHP_M[$t33]);
$t34 = $l4 + 1097344; if ($t34 < 0 || $t34 + 1 > $__astroPHP_N) __oob($t34);
$t35 = ord($__astroPHP_M[$t34]);
if ($t35) { break 4; }
$l7 = ($l7 + 4) & 0xFFFFFFFF;
$l4 = $l7;
$t36 = ($l7 !== 32);
if ($t36) { continue 1; }
break;
}
$l4 = $l8;
continue 2;
} while (false);
break;
}
$l7 = $l7;
$l6 = $l6;
break 4;
} while (false);
$l7 = ($l7 + 3) & 0xFFFFFFFF;
$l6 = $l4;
break 3;
} while (false);
$l7 = ($l7 + 2) & 0xFFFFFFFF;
$l6 = $l6;
break 2;
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l6 = $l6;
} while (false);
$l4 = ($l5 + $l7) & 0xFFFFFFFF;
do {
do {
do {
do {
$l7 = $l6;
$t37 = ($l7 === 42);
if ($t37) { break 1; }
$t38 = ($l7 !== 226);
if ($t38) { break 4; }
$t39 = $l4 + 1; if ($t39 < 0 || $t39 + 2 > $__astroPHP_N) __oob($t39);
$t40 = ((((ord($__astroPHP_M[$t39]) | (ord($__astroPHP_M[$t39 + 1]) << 8))) & 65279) === 43136);
if ($t40) { break 2; }
$l10 = $l10;
break 3;
} while (false);
$l7 = ($l4 + 1) & 0xFFFFFFFF;
$t41 = ($l7 === $l2);
if ($t41) { break 5; }
$t42 = $l7; if ($t42 < 0 || $t42 + 1 > $__astroPHP_N) __oob($t42);
$t43 = ((ord($__astroPHP_M[$t42])) !== 47);
if ($t43) { break 5; }
$l7 = ($l4 + 2) & 0xFFFFFFFF;
$t44 = $l0 + 56; $t45 = $l7; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$t46 = $l0 + 64; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l5 = unpack('V', $__astroPHP_M, $t46)[1];
$t47 = $l0 + 48; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l4 = unpack('V', $__astroPHP_M, $t47)[1];
$t48 = $l1 + 8; $t49 = 1103806595072; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
__st64($__astroPHP_M, $t48, $t49);
$t50 = $l1 + 4; $t51 = ($l7 - $l4) & 0xFFFFFFFF; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l1; $t53 = $l5; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
C304::f304(($l0 + 176) & 0xFFFFFFFF, $l1, $l4, ($l2 - $l4) & 0xFFFFFFFF);
$l4 = 2;
break 4;
} while (false);
$t54 = $l0 + 64; $t55 = $l9; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
__st64($__astroPHP_M, $t54, $t55);
$l10 = ($l10 & -65281) | 256;
$t56 = $l0 + 72; $t57 = $l10; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
__st64($__astroPHP_M, $t56, $t57);
$l10 = $l10;
} while (false);
$l10 = $l10;
$l4 = ($l4 + 2) & 0xFFFFFFFF;
break 4;
} while (false);
$t58 = (($l0 + 73) & 0xFFFFFFFF); $t59 = 1; if ($t58 < 0 || $t58 + 1 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255);
$t60 = C833::f833($l0, ($l4 + 1) & 0xFFFFFFFF);
$l4 = $t60 & 255;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
$s0 = $l4;
return $s0;
} while (false);
$l10 = $l10;
$l4 = $l4;
} while (false);
$l10 = $l10;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
