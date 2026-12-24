<?php
namespace AstroPHP\Internal\Generated;
final class C993 {
public static function f993($l0, $l1, $l2) {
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
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
$t0 = $l2; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l4 === 4294967295);
if ($t1) { break 1; }
$t2 = $l2 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
break 2;
} while (false);
$t3 = $l2 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l5 = unpack('V', $__astroPHP_M, $t3)[1];
} while (false);
$l6 = $l5;
do {
do {
$t4 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l5 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = ($l5 === 4294967295);
if ($t5) { break 1; }
$t6 = $l1 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l7 = unpack('V', $__astroPHP_M, $t6)[1];
break 2;
} while (false);
$t7 = $l1 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l7 = unpack('V', $__astroPHP_M, $t7)[1];
} while (false);
do {
do {
$t8 = ($l6 < $l7);
if ($t8) { break 1; }
do {
do {
$t9 = ($l5 === 4294967295);
if ($t9) { break 1; }
$t10 = $l1 + 8; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l5 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = $l1 + 4; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l1 = unpack('V', $__astroPHP_M, $t11)[1];
break 2;
} while (false);
do {
$t12 = $l1 + 4; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = ((unpack('V', $__astroPHP_M, $t12)[1]) === 1);
if ($t13) { break 1; }
$l5 = 0;
$l1 = 4;
break 2;
} while (false);
$l5 = 1;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
} while (false);
$l1 = $l1;
$l5 = $l5;
do {
do {
$t14 = ($l4 === 4294967295);
if ($t14) { break 1; }
$t15 = $l2 + 8; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l7 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = $l2 + 4; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l4 = unpack('V', $__astroPHP_M, $t16)[1];
break 2;
} while (false);
do {
$t17 = $l2 + 4; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = ((unpack('V', $__astroPHP_M, $t17)[1]) === 1);
if ($t18) { break 1; }
$l7 = 0;
$l4 = 4;
break 2;
} while (false);
$l7 = 1;
$l4 = ($l2 + 8) & 0xFFFFFFFF;
} while (false);
C996::f996($l1, $l5, $l4, $l7);
break 2;
} while (false);
do {
do {
$t19 = ($l5 === 4294967295);
if ($t19) { break 1; }
$t20 = $l1 + 8; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l5 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l1 + 4; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l1 = unpack('V', $__astroPHP_M, $t21)[1];
break 2;
} while (false);
do {
$t22 = $l1 + 4; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = ((unpack('V', $__astroPHP_M, $t22)[1]) === 1);
if ($t23) { break 1; }
$l5 = 0;
$l1 = 4;
break 2;
} while (false);
$l5 = 1;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
} while (false);
$l8 = $l1;
do {
do {
$l1 = $l5;
$t24 = ($l1 < $l6);
if ($t24) { break 1; }
$l5 = ($l6 << (2 & 31)) & 0xFFFFFFFF;
do {
do {
$t25 = ($l4 === 4294967295);
if ($t25) { break 1; }
$t26 = $l2 + 8; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l7 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = $l2 + 4; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l4 = unpack('V', $__astroPHP_M, $t27)[1];
break 2;
} while (false);
do {
$t28 = $l2 + 4; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = ((unpack('V', $__astroPHP_M, $t28)[1]) === 1);
if ($t29) { break 1; }
$l7 = 0;
$l4 = 4;
break 2;
} while (false);
$l7 = 1;
$l4 = ($l2 + 8) & 0xFFFFFFFF;
} while (false);
$l9 = ($l1 - $l6) & 0xFFFFFFFF;
$l10 = ($l8 + $l5) & 0xFFFFFFFF;
$l11 = $l4;
$t30 = $l3 + 8; $t31 = $l11; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l3 + 12; $t33 = ($l11 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
do {
do {
do {
$t34 = C1849::f1849(($l3 + 8) & 0xFFFFFFFF);
$l1 = $t34;
$l1 = (($l6 < $l1)) ? $l6 : $l1;
$t35 = ($l1 === 0);
if ($t35) { break 1; }
$l5 = 0;
$l7 = 0;
do {
do {
$t36 = ($l1 === 1);
if ($t36) { break 1; }
$l12 = $l1 & 1;
$l13 = $l1 & 536870910;
$l1 = $l11;
$l5 = $l8;
$l7 = 0;
$l4 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
$l5 = $l5;
$t37 = $l5; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l14 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = $l1; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l15 = unpack('V', $__astroPHP_M, $t38)[1];
$l16 = ($l14 - $l15) & 0xFFFFFFFF;
$l7 = $l7;
$t39 = $l1; $t40 = ($l16 - $l7) & 0xFFFFFFFF; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$l17 = ($l1 + 4) & 0xFFFFFFFF;
$t41 = (($l5 + 4) & 0xFFFFFFFF); if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l18 = unpack('V', $__astroPHP_M, $t41)[1];
$t42 = $l17; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = $l17;
$l17 = unpack('V', $__astroPHP_M, $t42)[1];
$l19 = ($l18 - $l17) & 0xFFFFFFFF;
$l7 = ((int)(($l14 < $l15))) | ((int)(($l16 < $l7)));
$t44 = $t43; $t45 = ($l19 - $l7) & 0xFFFFFFFF; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l15 = ((int)(($l18 < $l17))) | ((int)(($l19 < $l7)));
$l7 = $l15;
$l14 = ($l4 + 2) & 0xFFFFFFFF;
$l4 = $l14;
$t46 = ($l13 !== $l14);
if ($t46) { continue 1; }
break;
}
$l5 = $l15;
$l7 = $l14;
$l1 = $l15;
$t47 = ($l12 === 0);
if ($t47) { break 2; }
} while (false);
$l1 = ($l7 << (2 & 31)) & 0xFFFFFFFF;
$l7 = ($l11 + $l1) & 0xFFFFFFFF;
$t48 = (($l8 + $l1) & 0xFFFFFFFF); if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l1 = unpack('V', $__astroPHP_M, $t48)[1];
$t49 = $l7; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$t50 = $l7;
$l7 = unpack('V', $__astroPHP_M, $t49)[1];
$l4 = ($l1 - $l7) & 0xFFFFFFFF;
$l5 = $l5;
$t51 = $t50; $t52 = ($l4 - $l5) & 0xFFFFFFFF; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroPHP_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroPHP_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$l1 = ((int)(($l1 < $l7))) | ((int)(($l4 < $l5)));
} while (false);
C986::f986($l2, $l10, $l9);
$t53 = ($l1 === 0);
if ($t53) { break 6; }
$t54 = $l2; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = ((unpack('V', $__astroPHP_M, $t54)[1]) === 4294967295);
if ($t55) { break 2; }
$t56 = $l2 + 8; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l1 = unpack('V', $__astroPHP_M, $t56)[1];
$t57 = $l2 + 4; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l5 = unpack('V', $__astroPHP_M, $t57)[1];
break 3;
} while (false);
C986::f986($l2, $l10, $l9);
break 5;
} while (false);
do {
$t58 = $l2 + 4; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$t59 = ((unpack('V', $__astroPHP_M, $t58)[1]) === 1);
if ($t59) { break 1; }
$l1 = 0;
$l5 = 4;
break 2;
} while (false);
$l1 = 1;
$l5 = ($l2 + 8) & 0xFFFFFFFF;
} while (false);
$l7 = $l5;
$l5 = $l1;
$t60 = ($l6 > $l5);
if ($t60) { break 2; }
$l15 = ($l6 << (2 & 31)) & 0xFFFFFFFF;
$l1 = ($l7 + $l15) & 0xFFFFFFFF;
$t61 = $l3 + 8; $t62 = $l1; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$l4 = (int)(($l5 !== $l6));
$l14 = ($l4) ? 4 : 0;
$l16 = ($l1 + $l14) & 0xFFFFFFFF;
$t63 = $l3 + 12; $t64 = $l16; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
do {
do {
$t65 = C1849::f1849(($l3 + 8) & 0xFFFFFFFF);
$l7 = $t65;
$t66 = (((($l7 < $l4)) ? $l7 : $l4) === 0);
if ($t66) { break 1; }
$t67 = $l1; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$l7 = unpack('V', $__astroPHP_M, $t67)[1];
$t68 = $l1; $t69 = ($l7 + 4294967295) & 0xFFFFFFFF; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l7;
if ($t70) { break 1; }
$l1 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
$t71 = ((($l15 + $l14) & 0xFFFFFFFF) === $l1);
if ($t71) { break 2; }
$l5 = ((($l1 - $l14) & 0xFFFFFFFF) - $l15) & 0xFFFFFFFF;
$l1 = $l16;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l5;
$l1 = $l1;
$t72 = $l1; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l5 = unpack('V', $__astroPHP_M, $t72)[1];
$t73 = $l1; $t74 = ($l5 + 4294967295) & 0xFFFFFFFF; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$__astroPHP_M[$t73] = chr($t74 & 255); $__astroPHP_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroPHP_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroPHP_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$t75 = $l5;
if ($t75) { break 2; }
$l7 = ($l7 + 4294967292) & 0xFFFFFFFF;
$l5 = $l7;
$l1 = ($l1 + 4) & 0xFFFFFFFF;
$t76 = ($l7 === 0);
if ($t76) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t77 = $l4;
if ($t77) { break 4; }
$l1 = $l14;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = $l1;
$t78 = (($l1 + 1110728) & 0xFFFFFFFF); if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$t79 = unpack('V', $__astroPHP_M, $t78)[1];
if ($t79) { break 2; }
$l5 = ($l1 + 4) & 0xFFFFFFFF;
$l1 = $l5;
$t80 = ($l5 === 4);
if ($t80) { break 5; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1871::f1871(1105512, 105, 1105564);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1871::f1871(1105408, 19, 1110696);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1872::f1872($l6, $l5, $l5, 1110712);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C984::f984($l2);
$t81 = $l2 + 8; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$t82 = $l0 + 8; $t83 = unpack('V', $__astroPHP_M, $t81)[1]; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255); $__astroPHP_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroPHP_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroPHP_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$t84 = $l2; if ($t84 < 0 || $t84 + 8 > $__astroPHP_N) __oob($t84);
$t85 = $l0; $t86 = unpack('P', $__astroPHP_M, $t84)[1]; if ($t85 < 0 || $t85 + 8 > $__astroPHP_N) __oob($t85);
__st64($__astroPHP_M, $t85, $t86);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
