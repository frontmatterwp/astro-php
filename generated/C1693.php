<?php
namespace AstroPHP\Internal\Generated;
final class C1693 {
public static function f1693($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l4 + 40; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 32; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l1 + 52; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l4 + 44; $t6 = unpack('V', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
$t7 = C153::f153(($l4 + 32) & 0xFFFFFFFF, 0, 1);
$l5 = $t7 & 255;
$t8 = ($l5 !== 2);
if ($t8) { break 1; }
$t9 = $l4 + 32; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = $l4 + 36; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l5 = unpack('V', $__astroPHP_M, $t10)[1];
$l6 = ((unpack('V', $__astroPHP_M, $t9)[1]) + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t11 = $l6 + 4; $t12 = $l3; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l6; $t14 = $l2; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255);
$t15 = $l4 + 36; $t16 = ($l5 + 1) & 0xFFFFFFFF; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
while (true) {
\AstroPHP\Internal\Budget::tick();
C1692::f1692(($l4 + 12) & 0xFFFFFFFF, $l1);
$t17 = $l4 + 16; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l2 = unpack('V', $__astroPHP_M, $t17)[1];
$l3 = $l2;
do {
do {
do {
do {
do {
do {
$t18 = $l4 + 12; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$l5 = ord($__astroPHP_M[$t18]);
$t19 = ($l5 + 4294967042) & 0xFFFFFFFF;
if ($t19 === 0) { break 3; } elseif ($t19 === 1) { break 2; } else { break 1; }
} while (false);
do {
$t20 = $l4 + 36; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = $l4 + 40; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l6 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = ((unpack('V', $__astroPHP_M, $t20)[1]) === $l6);
if ($t22) { break 1; }
$l3 = $l5;
$l2 = $l2;
break 6;
} while (false);
$l3 = $l5;
$l2 = $l2;
$t23 = C153::f153(($l4 + 32) & 0xFFFFFFFF, $l6, 1);
$l5 = $t23 & 255;
$t24 = ($l5 !== 2);
if ($t24) { break 3; }
break 5;
} while (false);
C1694::f1694(($l4 + 12) & 0xFFFFFFFF, $l1);
$t25 = $l4 + 16; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l2 = unpack('V', $__astroPHP_M, $t25)[1];
$l3 = $l2;
do {
do {
$t26 = $l4 + 12; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$l5 = ord($__astroPHP_M[$t26]);
$t27 = ($l5 + 4294967042) & 0xFFFFFFFF;
if ($t27 === 0) { break 3; } elseif ($t27 === 1) { break 2; } else { break 1; }
} while (false);
do {
$t28 = $l4 + 36; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = $l4 + 40; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l6 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = ((unpack('V', $__astroPHP_M, $t28)[1]) === $l6);
if ($t30) { break 1; }
$l3 = $l5;
$l2 = $l2;
break 6;
} while (false);
$l3 = $l5;
$l2 = $l2;
$t31 = C153::f153(($l4 + 32) & 0xFFFFFFFF, $l6, 1);
$l5 = $t31 & 255;
$t32 = ($l5 === 2);
if ($t32) { break 5; }
C1790::f1790($l5 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t33 = $l0; $t34 = 0; if ($t33 < 0 || $t33 + 1 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255);
$t35 = $l4 + 32; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
$t36 = $l4 + 15; $t37 = unpack('P', $__astroPHP_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
__st64($__astroPHP_M, $t36, $t37);
$t38 = $l4 + 12; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
$t39 = $l0 + 1; $t40 = unpack('P', $__astroPHP_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
__st64($__astroPHP_M, $t39, $t40);
$t41 = $l4 + 40; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
$t42 = $l4 + 23; $t43 = unpack('P', $__astroPHP_M, $t41)[1]; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
__st64($__astroPHP_M, $t42, $t43);
$t44 = $l4 + 20; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
$t45 = $l0 + 9; $t46 = unpack('P', $__astroPHP_M, $t44)[1]; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
__st64($__astroPHP_M, $t45, $t46);
$t47 = $l4 + 27; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$t48 = $l0 + 16; $t49 = unpack('V', $__astroPHP_M, $t47)[1]; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
break 3;
} while (false);
$t50 = $l0; $t51 = 255; if ($t50 < 0 || $t50 + 1 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255);
$t52 = $l0 + 4; $t53 = $l3; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
break 2;
} while (false);
C1790::f1790($l5 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l4 + 48) & 0xFFFFFFFF;
return;
} while (false);
$t54 = $l4 + 32; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = $l4 + 36; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l5 = unpack('V', $__astroPHP_M, $t55)[1];
$l6 = ((unpack('V', $__astroPHP_M, $t54)[1]) + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t56 = $l6 + 4; $t57 = $l2; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l6; $t59 = $l3; if ($t58 < 0 || $t58 + 1 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255);
$t60 = $l4 + 36; $t61 = ($l5 + 1) & 0xFFFFFFFF; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1790::f1790($l5 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
