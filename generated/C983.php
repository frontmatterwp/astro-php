<?php
namespace AstroPHP\Internal\Generated;
final class C983 {
public static function f983($l0, $l1) {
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
$l16 = 0;
$l2 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = ((unpack('V', $__astroPHP_M, $t0)[1]) === 4294967295);
if ($t1) { break 1; }
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
break 2;
} while (false);
$t3 = $l0 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l3 = unpack('V', $__astroPHP_M, $t3)[1];
} while (false);
$l3 = $l3;
do {
do {
$t4 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ((unpack('V', $__astroPHP_M, $t4)[1]) === 4294967295);
if ($t5) { break 1; }
$t6 = $l1 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l4 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l1 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l1 = unpack('V', $__astroPHP_M, $t7)[1];
break 2;
} while (false);
do {
$t8 = $l1 + 4; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = ((unpack('V', $__astroPHP_M, $t8)[1]) === 1);
if ($t9) { break 1; }
$l4 = 0;
$l1 = 4;
break 2;
} while (false);
$l4 = 1;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
} while (false);
$l5 = $l1;
do {
do {
$l1 = $l4;
$t10 = ($l1 > $l3);
if ($t10) { break 1; }
$l1 = $l1;
break 2;
} while (false);
C986::f986($l0, ($l5 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF, ($l1 - $l3) & 0xFFFFFFFF);
$l1 = $l3;
} while (false);
$l6 = $l1;
do {
do {
$t11 = $l0; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = ((unpack('V', $__astroPHP_M, $t11)[1]) === 4294967295);
if ($t12) { break 1; }
$t13 = $l0 + 8; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l1 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = $l0 + 4; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l3 = unpack('V', $__astroPHP_M, $t14)[1];
break 2;
} while (false);
do {
$t15 = $l0 + 4; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = ((unpack('V', $__astroPHP_M, $t15)[1]) === 1);
if ($t16) { break 1; }
$l1 = 0;
$l3 = 4;
break 2;
} while (false);
$l1 = 1;
$l3 = ($l0 + 8) & 0xFFFFFFFF;
} while (false);
$l7 = $l3;
do {
do {
do {
do {
do {
$l8 = $l1;
$t17 = ($l6 > $l8);
if ($t17) { break 1; }
$t18 = $l2 + 8; $t19 = $l7; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255); $__astroPHP_M[$t18 + 1] = chr(($t19 >> 8) & 255); $__astroPHP_M[$t18 + 2] = chr(($t19 >> 16) & 255); $__astroPHP_M[$t18 + 3] = chr(($t19 >> 24) & 255);
$l9 = ($l7 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t20 = $l2 + 12; $t21 = $l9; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
$t22 = C1849::f1849(($l2 + 8) & 0xFFFFFFFF);
$l1 = $t22;
$l1 = (($l1 < $l6)) ? $l1 : $l6;
$t23 = ($l1 === 0);
if ($t23) { break 5; }
$l3 = 0;
$l4 = 0;
do {
do {
$t24 = ($l1 === 1);
if ($t24) { break 1; }
$l10 = $l1 & 1;
$l11 = $l1 & 4294967294;
$l3 = $l5;
$l1 = $l7;
$l12 = 0;
$l13 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
$l3 = $l3;
$t25 = $l3; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l14 = unpack('V', $__astroPHP_M, $t25)[1];
$t26 = $l1; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l4 = ($l14 + (unpack('V', $__astroPHP_M, $t26)[1])) & 0xFFFFFFFF;
$l15 = ($l4 + $l12) & 0xFFFFFFFF;
$t27 = $l1; $t28 = $l15; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
$l12 = ($l1 + 4) & 0xFFFFFFFF;
$t29 = (($l3 + 4) & 0xFFFFFFFF); if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l16 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = $l12; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = $l12;
$l12 = ($l16 + (unpack('V', $__astroPHP_M, $t30)[1])) & 0xFFFFFFFF;
$l4 = ($l12 + ((((int)(($l4 < $l14))) | ((int)(($l15 < $l4)))) & 1)) & 0xFFFFFFFF;
$t32 = $t31; $t33 = $l4; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l14 = ((int)(($l12 < $l16))) | ((int)(($l4 < $l12)));
$l15 = $l14 & 1;
$l12 = $l15;
$l4 = ($l13 + 2) & 0xFFFFFFFF;
$l13 = $l4;
$t34 = ($l11 !== $l4);
if ($t34) { continue 1; }
break;
}
$l3 = $l15;
$l4 = $l4;
$l1 = $l14;
$t35 = ($l10 === 0);
if ($t35) { break 2; }
} while (false);
$l1 = ($l4 << (2 & 31)) & 0xFFFFFFFF;
$l4 = ($l7 + $l1) & 0xFFFFFFFF;
$t36 = (($l5 + $l1) & 0xFFFFFFFF); if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l12 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = $l4; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l1 = ($l12 + (unpack('V', $__astroPHP_M, $t37)[1])) & 0xFFFFFFFF;
$l3 = ($l1 + $l3) & 0xFFFFFFFF;
$t38 = $l4; $t39 = $l3; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$l1 = ((int)(($l1 < $l12))) | ((int)(($l3 < $l1)));
} while (false);
$t40 = ($l1 === 0);
if ($t40) { break 5; }
do {
$t41 = ($l6 === $l8);
if ($t41) { break 1; }
$l3 = ((($l8 << (2 & 31)) & 0xFFFFFFFF) - (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l1 = $l9;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l3;
$l1 = $l1;
$t42 = $l1; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l3 = ((unpack('V', $__astroPHP_M, $t42)[1]) + 1) & 0xFFFFFFFF;
$t43 = $l1; $t44 = $l3; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l3;
if ($t45) { break 7; }
$l4 = ($l4 + 4294967292) & 0xFFFFFFFF;
$l3 = $l4;
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$t46 = $l4;
if ($t46) { continue 1; }
break;
}
} while (false);
do {
$t47 = $l0; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l3 = unpack('V', $__astroPHP_M, $t47)[1];
$t48 = ($l3 === 4294967295);
if ($t48) { break 1; }
do {
$t49 = $l0 + 8; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l1 = unpack('V', $__astroPHP_M, $t49)[1];
$t50 = ($l1 !== $l3);
if ($t50) { break 1; }
C976::f976($l0);
} while (false);
$t51 = $l0 + 4; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$t52 = (((unpack('V', $__astroPHP_M, $t51)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t53 = 1; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
break 5;
} while (false);
$t54 = $l0 + 4; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = ((unpack('V', $__astroPHP_M, $t54)[1]) !== 1);
if ($t55) { break 3; }
$t56 = $l0 + 8; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l12 = unpack('V', $__astroPHP_M, $t56)[1];
C87::f87();
$t57 = C83::f83(8, 4);
$l1 = $t57;
$l4 = ($l1) ? 2 : 4;
$l3 = ($l1) ? $l1 : 8;
$t58 = ($l1 === 0);
if ($t58) { break 2; }
$t59 = $l3 + 4; $t60 = 1; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255); $__astroPHP_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroPHP_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroPHP_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l3; $t62 = $l12; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l0 + 4; $t64 = $l3; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l0; $t66 = $l4; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$l1 = 2;
break 4;
} while (false);
C1871::f1871(1105408, 19, 1106348);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1851::f1851($l4, $l3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t67 = $l0 + 4; $t68 = 1; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroPHP_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroPHP_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$l1 = 1;
} while (false);
$t69 = $l0 + 8; $t70 = $l1; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l2 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
