<?php
namespace AstroPHP\Internal\Generated;
final class C1000 {
public static function f1000($l0, $l1, $l2, $l3, $l4) {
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
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l5 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
do {
do {
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$l6 = ($l2 << (2 & 31)) & 0xFFFFFFFF;
$l7 = ((($l1 + $l6) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$t1 = ($l7 === 0);
if ($t1) { break 1; }
$t2 = $l7; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = ((unpack('V', $__astroPHP_M, $t2)[1]) === 0);
if ($t3) { break 2; }
} while (false);
$l2 = $l2;
break 2;
} while (false);
do {
do {
$t4 = $l2;
if ($t4) { break 1; }
$l7 = 0;
break 2;
} while (false);
$l8 = ($l1 + 4294967292) & 0xFFFFFFFF;
$l7 = $l6;
$l6 = $l2;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = $l6;
$l7 = $l7;
$t5 = (($l8 + $l7) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = unpack('V', $__astroPHP_M, $t5)[1];
if ($t6) { break 2; }
$l9 = ($l7 + 4294967292) & 0xFFFFFFFF;
$l7 = $l9;
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
$t7 = $l9;
if ($t7) { continue 1; }
break;
}
$l7 = 0;
break 2;
} while (false);
$l7 = $l6;
} while (false);
do {
$l7 = $l7;
$t8 = ($l7 > $l2);
if ($t8) { break 1; }
$l2 = $l7;
break 2;
} while (false);
C1872::f1872(0, $l7, $l2, 1105840);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = $l2;
do {
do {
do {
$t9 = ($l4 === 0);
if ($t9) { break 1; }
$l7 = ($l4 << (2 & 31)) & 0xFFFFFFFF;
$l2 = ((($l3 + $l7) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$t10 = ($l2 === 0);
if ($t10) { break 1; }
$t11 = $l2; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = ((unpack('V', $__astroPHP_M, $t11)[1]) === 0);
if ($t12) { break 2; }
} while (false);
$l2 = $l4;
break 2;
} while (false);
do {
do {
$t13 = $l4;
if ($t13) { break 1; }
$l2 = 0;
break 2;
} while (false);
$l9 = ($l3 + 4294967292) & 0xFFFFFFFF;
$l2 = $l7;
$l7 = $l4;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l7;
$l2 = $l2;
$t14 = (($l9 + $l2) & 0xFFFFFFFF); if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = unpack('V', $__astroPHP_M, $t14)[1];
if ($t15) { break 2; }
$l6 = ($l2 + 4294967292) & 0xFFFFFFFF;
$l2 = $l6;
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
$t16 = $l6;
if ($t16) { continue 1; }
break;
}
$l2 = 0;
break 2;
} while (false);
$l2 = $l7;
} while (false);
do {
$l2 = $l2;
$t17 = ($l2 > $l4);
if ($t17) { break 1; }
$l2 = $l2;
break 2;
} while (false);
C1872::f1872(0, $l2, $l4, 1105856);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$l11 = $l2;
$t18 = ($l10 === $l11);
if ($t18) { break 1; }
$l6 = (((int)(($l10 > $l11))) - ((int)(($l10 < $l11)))) & 0xFFFFFFFF;
break 2;
} while (false);
$l2 = ($l3 + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l8 = $l2;
$l2 = $l2;
$l4 = ($l1 + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l2;
$l8 = $l8;
do {
$l7 = $l4;
$l12 = (int)(($l1 === $l7));
$t19 = ($l12 === 0);
if ($t19) { break 1; }
$l6 = $l8;
break 3;
} while (false);
$l9 = ($l7 + 4294967292) & 0xFFFFFFFF;
$l4 = ($l2 + 4294967292) & 0xFFFFFFFF;
do {
do {
$l6 = (int)(($l3 === $l2));
$t20 = ($l6 === 0);
if ($t20) { break 1; }
$l13 = 1;
$l14 = 0;
break 2;
} while (false);
$t21 = $l9; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l15 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = $l4; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l13 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = (((int)(($l15 > $l13))) - ((int)(($l15 < $l13)))) & 0xFFFFFFFF;
$l15 = (int)(($l15 === $l13));
$l13 = ($l15) ? 4294967294 : $t23;
$l14 = $l15;
} while (false);
$l15 = ($l6) ? $l8 : $l4;
$l8 = $l15;
$l2 = ($l6) ? $l2 : $l4;
$l4 = ($l12) ? $l7 : $l9;
$l6 = $l15;
$l9 = $l13;
$t24 = $l14;
if ($t24) { continue 1; }
break;
}
} while (false);
$l2 = $l6;
$l6 = $l9;
$t25 = ($l1 !== $l7);
if ($t25) { break 1; }
$l6 = (($l3 !== $l2)) ? 4294967295 : 0;
} while (false);
$l2 = 1;
$l4 = 1105352;
do {
do {
do {
do {
do {
do {
$t26 = $l6 & 255;
if ($t26 === 0) { break 4; } elseif ($t26 === 1) { break 2; } else { break 1; }
} while (false);
do {
do {
do {
$t27 = $l11;
if ($t27) { break 1; }
$l2 = 4;
$l4 = 0;
break 2;
} while (false);
C87::f87();
do {
$l4 = ($l11 << (2 & 31)) & 0xFFFFFFFF;
$t28 = C83::f83($l4, 4);
$l2 = $t28;
$t29 = $l2;
if ($t29) { break 1; }
$l2 = $l4;
$l4 = 4;
$l7 = 1;
break 3;
} while (false);
$l2 = $l2;
$l4 = $l11;
} while (false);
$l7 = 0;
} while (false);
$l16 = $l4;
$l17 = $l2;
$t30 = $l7;
if ($t30) { break 4; }
do {
do {
$t31 = $l11;
if ($t31) { break 1; }
$l2 = 0;
break 2;
} while (false);
do {
$l2 = ($l11 << (2 & 31)) & 0xFFFFFFFF;
$t32 = ($l2 === 0);
if ($t32) { break 1; }
__copy($__astroPHP_M, $l17, $l3, $l2);
} while (false);
$l2 = $l11;
} while (false);
$t33 = $l5 + 12; $t34 = $l17; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$l18 = $l2;
$l19 = (($l18 < $l10)) ? $l18 : $l10;
$l20 = ($l19 << (2 & 31)) & 0xFFFFFFFF;
$l21 = ($l17 + $l20) & 0xFFFFFFFF;
$t35 = $l5 + 16; $t36 = $l21; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
do {
do {
do {
$t37 = C1849::f1849(($l5 + 12) & 0xFFFFFFFF);
$l2 = $t37;
$l2 = (($l2 < $l19)) ? $l2 : $l19;
$t38 = ($l2 === 0);
if ($t38) { break 1; }
$l4 = 0;
$l7 = 0;
do {
do {
$t39 = ($l2 === 1);
if ($t39) { break 1; }
$l22 = $l2 & 1;
$l3 = $l2 & 4294967294;
$l4 = $l1;
$l2 = $l17;
$l7 = 0;
$l6 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l2;
$t40 = $l2; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l9 = unpack('V', $__astroPHP_M, $t40)[1];
$l4 = $l4;
$t41 = $l4; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l8 = unpack('V', $__astroPHP_M, $t41)[1];
$l12 = ($l9 - $l8) & 0xFFFFFFFF;
$l7 = $l7;
$t42 = $l2; $t43 = ($l12 - $l7) & 0xFFFFFFFF; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$l15 = ($l2 + 4) & 0xFFFFFFFF;
$t44 = $l15; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$t45 = $l15;
$l15 = unpack('V', $__astroPHP_M, $t44)[1];
$t46 = (($l4 + 4) & 0xFFFFFFFF); if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l13 = unpack('V', $__astroPHP_M, $t46)[1];
$l14 = ($l15 - $l13) & 0xFFFFFFFF;
$l7 = ((int)(($l9 < $l8))) | ((int)(($l12 < $l7)));
$t47 = $t45; $t48 = ($l14 - $l7) & 0xFFFFFFFF; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$l8 = ((int)(($l15 < $l13))) | ((int)(($l14 < $l7)));
$l7 = $l8;
$l9 = ($l6 + 2) & 0xFFFFFFFF;
$l6 = $l9;
$t49 = ($l3 !== $l9);
if ($t49) { continue 1; }
break;
}
$l4 = $l8;
$l7 = $l9;
$l2 = $l8;
$t50 = ($l22 === 0);
if ($t50) { break 2; }
} while (false);
$l2 = ($l7 << (2 & 31)) & 0xFFFFFFFF;
$l7 = ($l17 + $l2) & 0xFFFFFFFF;
$t51 = $l7; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$t52 = $l7;
$l7 = unpack('V', $__astroPHP_M, $t51)[1];
$t53 = (($l1 + $l2) & 0xFFFFFFFF); if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$l2 = unpack('V', $__astroPHP_M, $t53)[1];
$l6 = ($l7 - $l2) & 0xFFFFFFFF;
$l4 = $l4;
$t54 = $t52; $t55 = ($l6 - $l4) & 0xFFFFFFFF; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$l2 = ((int)(($l7 < $l2))) | ((int)(($l6 < $l4)));
} while (false);
$t56 = ($l2 === 0);
if ($t56) { break 1; }
$t57 = ($l18 <= $l10);
if ($t57) { break 2; }
$l4 = ((($l11 << (2 & 31)) & 0xFFFFFFFF) - (($l19 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l2 = $l21;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l4;
$l2 = $l2;
$t58 = $l2; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l4 = unpack('V', $__astroPHP_M, $t58)[1];
$t59 = $l2; $t60 = ($l4 + 4294967295) & 0xFFFFFFFF; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255); $__astroPHP_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroPHP_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroPHP_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l4;
if ($t61) { break 2; }
$l7 = ($l7 + 4294967292) & 0xFFFFFFFF;
$l4 = $l7;
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$t62 = ($l7 === 0);
if ($t62) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t63 = ($l10 <= $l18);
if ($t63) { break 2; }
$l2 = ((($l10 << (2 & 31)) & 0xFFFFFFFF) - (($l19 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l4 = ($l1 + $l20) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l2;
$l4 = $l4;
$t64 = $l4; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$t65 = unpack('V', $__astroPHP_M, $t64)[1];
if ($t65) { break 2; }
$l7 = ($l2 + 4294967292) & 0xFFFFFFFF;
$l2 = $l7;
$l4 = ($l4 + 4) & 0xFFFFFFFF;
$t66 = ($l7 === 0);
if ($t66) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1871::f1871(1105512, 105, 1105564);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t67 = $l5; $t68 = $l16; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroPHP_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroPHP_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$l2 = $l5;
$l7 = $l17;
$l6 = $l18;
$l9 = 0;
break 2;
} while (false);
do {
do {
do {
$t69 = $l10;
if ($t69) { break 1; }
$l2 = 4;
$l4 = 0;
break 2;
} while (false);
C87::f87();
do {
$l4 = ($l10 << (2 & 31)) & 0xFFFFFFFF;
$t70 = C83::f83($l4, 4);
$l2 = $t70;
$t71 = $l2;
if ($t71) { break 1; }
$l2 = $l4;
$l4 = 4;
$l7 = 1;
break 3;
} while (false);
$l2 = $l2;
$l4 = $l10;
} while (false);
$l7 = 0;
} while (false);
$l16 = $l4;
$l17 = $l2;
$t72 = $l7;
if ($t72) { break 4; }
do {
do {
$t73 = $l10;
if ($t73) { break 1; }
$l2 = 0;
break 2;
} while (false);
do {
$l2 = ($l10 << (2 & 31)) & 0xFFFFFFFF;
$t74 = ($l2 === 0);
if ($t74) { break 1; }
__copy($__astroPHP_M, $l17, $l1, $l2);
} while (false);
$l2 = $l10;
} while (false);
$t75 = $l5 + 12; $t76 = $l17; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255); $__astroPHP_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroPHP_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroPHP_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$l18 = $l2;
$l19 = (($l18 < $l11)) ? $l18 : $l11;
$l20 = ($l19 << (2 & 31)) & 0xFFFFFFFF;
$l21 = ($l17 + $l20) & 0xFFFFFFFF;
$t77 = $l5 + 16; $t78 = $l21; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$__astroPHP_M[$t77] = chr($t78 & 255); $__astroPHP_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroPHP_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroPHP_M[$t77 + 3] = chr(($t78 >> 24) & 255);
do {
do {
do {
$t79 = C1849::f1849(($l5 + 12) & 0xFFFFFFFF);
$l2 = $t79;
$l2 = (($l2 < $l19)) ? $l2 : $l19;
$t80 = ($l2 === 0);
if ($t80) { break 1; }
$l4 = 0;
$l7 = 0;
do {
do {
$t81 = ($l2 === 1);
if ($t81) { break 1; }
$l22 = $l2 & 1;
$l1 = $l2 & 4294967294;
$l4 = $l3;
$l2 = $l17;
$l7 = 0;
$l6 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l2;
$t82 = $l2; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$l9 = unpack('V', $__astroPHP_M, $t82)[1];
$l4 = $l4;
$t83 = $l4; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$l8 = unpack('V', $__astroPHP_M, $t83)[1];
$l12 = ($l9 - $l8) & 0xFFFFFFFF;
$l7 = $l7;
$t84 = $l2; $t85 = ($l12 - $l7) & 0xFFFFFFFF; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$__astroPHP_M[$t84] = chr($t85 & 255); $__astroPHP_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroPHP_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroPHP_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$l15 = ($l2 + 4) & 0xFFFFFFFF;
$t86 = $l15; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$t87 = $l15;
$l15 = unpack('V', $__astroPHP_M, $t86)[1];
$t88 = (($l4 + 4) & 0xFFFFFFFF); if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$l13 = unpack('V', $__astroPHP_M, $t88)[1];
$l14 = ($l15 - $l13) & 0xFFFFFFFF;
$l7 = ((int)(($l9 < $l8))) | ((int)(($l12 < $l7)));
$t89 = $t87; $t90 = ($l14 - $l7) & 0xFFFFFFFF; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255); $__astroPHP_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroPHP_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroPHP_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$l8 = ((int)(($l15 < $l13))) | ((int)(($l14 < $l7)));
$l7 = $l8;
$l9 = ($l6 + 2) & 0xFFFFFFFF;
$l6 = $l9;
$t91 = ($l1 !== $l9);
if ($t91) { continue 1; }
break;
}
$l4 = $l8;
$l7 = $l9;
$l2 = $l8;
$t92 = ($l22 === 0);
if ($t92) { break 2; }
} while (false);
$l2 = ($l7 << (2 & 31)) & 0xFFFFFFFF;
$l7 = ($l17 + $l2) & 0xFFFFFFFF;
$t93 = $l7; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$t94 = $l7;
$l7 = unpack('V', $__astroPHP_M, $t93)[1];
$t95 = (($l3 + $l2) & 0xFFFFFFFF); if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$l2 = unpack('V', $__astroPHP_M, $t95)[1];
$l6 = ($l7 - $l2) & 0xFFFFFFFF;
$l4 = $l4;
$t96 = $t94; $t97 = ($l6 - $l4) & 0xFFFFFFFF; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$__astroPHP_M[$t96] = chr($t97 & 255); $__astroPHP_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroPHP_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroPHP_M[$t96 + 3] = chr(($t97 >> 24) & 255);
$l2 = ((int)(($l7 < $l2))) | ((int)(($l6 < $l4)));
} while (false);
$t98 = ($l2 === 0);
if ($t98) { break 1; }
$t99 = ($l18 <= $l11);
if ($t99) { break 2; }
$l4 = ((($l10 << (2 & 31)) & 0xFFFFFFFF) - (($l19 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l2 = $l21;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l4;
$l2 = $l2;
$t100 = $l2; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$l4 = unpack('V', $__astroPHP_M, $t100)[1];
$t101 = $l2; $t102 = ($l4 + 4294967295) & 0xFFFFFFFF; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$__astroPHP_M[$t101] = chr($t102 & 255); $__astroPHP_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroPHP_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroPHP_M[$t101 + 3] = chr(($t102 >> 24) & 255);
$t103 = $l4;
if ($t103) { break 2; }
$l7 = ($l7 + 4294967292) & 0xFFFFFFFF;
$l4 = $l7;
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$t104 = ($l7 === 0);
if ($t104) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t105 = ($l11 <= $l18);
if ($t105) { break 2; }
$l2 = ((($l11 << (2 & 31)) & 0xFFFFFFFF) - (($l19 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l4 = ($l3 + $l20) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l2;
$l4 = $l4;
$t106 = $l4; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$t107 = unpack('V', $__astroPHP_M, $t106)[1];
if ($t107) { break 2; }
$l7 = ($l2 + 4294967292) & 0xFFFFFFFF;
$l2 = $l7;
$l4 = ($l4 + 4) & 0xFFFFFFFF;
$t108 = ($l7 === 0);
if ($t108) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1871::f1871(1105512, 105, 1105564);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t109 = $l5 + 20; $t110 = $l16; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$__astroPHP_M[$t109] = chr($t110 & 255); $__astroPHP_M[$t109 + 1] = chr(($t110 >> 8) & 255); $__astroPHP_M[$t109 + 2] = chr(($t110 >> 16) & 255); $__astroPHP_M[$t109 + 3] = chr(($t110 >> 24) & 255);
$l2 = ($l5 + 20) & 0xFFFFFFFF;
$l7 = $l17;
$l6 = $l18;
$l9 = 2;
} while (false);
$l4 = $l2;
$t111 = $l4 + 8; $t112 = $l6; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$__astroPHP_M[$t111] = chr($t112 & 255); $__astroPHP_M[$t111 + 1] = chr(($t112 >> 8) & 255); $__astroPHP_M[$t111 + 2] = chr(($t112 >> 16) & 255); $__astroPHP_M[$t111 + 3] = chr(($t112 >> 24) & 255);
$t113 = $l4 + 4; $t114 = $l7; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$__astroPHP_M[$t113] = chr($t114 & 255); $__astroPHP_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroPHP_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroPHP_M[$t113 + 3] = chr(($t114 >> 24) & 255);
C984::f984($l4);
$l2 = $l9;
$l4 = $l4;
} while (false);
$t115 = $l0; $t116 = $l2; if ($t115 < 0 || $t115 + 1 > $__astroPHP_N) __oob($t115);
$__astroPHP_M[$t115] = chr($t116 & 255);
$l2 = $l4;
$t117 = $l2; if ($t117 < 0 || $t117 + 8 > $__astroPHP_N) __oob($t117);
$t118 = $l0 + 4; $t119 = unpack('P', $__astroPHP_M, $t117)[1]; if ($t118 < 0 || $t118 + 8 > $__astroPHP_N) __oob($t118);
__st64($__astroPHP_M, $t118, $t119);
$t120 = $l2 + 8; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$t121 = $l0 + 12; $t122 = unpack('V', $__astroPHP_M, $t120)[1]; if ($t121 < 0 || $t121 + 4 > $__astroPHP_N) __oob($t121);
$__astroPHP_M[$t121] = chr($t122 & 255); $__astroPHP_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroPHP_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroPHP_M[$t121 + 3] = chr(($t122 >> 24) & 255);
$__astroPHP_G0 = ($l5 + 32) & 0xFFFFFFFF;
return;
} while (false);
C1851::f1851($l16, $l17);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1851::f1851($l16, $l17);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
