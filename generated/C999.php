<?php
namespace AstroPHP\Internal\Generated;
final class C999 {
public static function f999($l0, $l1, $l2) {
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
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
do {
do {
do {
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l4 = ord($__astroPHP_M[$t0]);
$t1 = ($l4 !== 1);
if ($t1) { break 1; }
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l4 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l1 + 12; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l5 = ord($__astroPHP_M[$t3]);
do {
do {
do {
$t4 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ((unpack('V', $__astroPHP_M, $t4)[1]) === 4294967295);
if ($t5) { break 1; }
$t6 = $l1 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l6 = unpack('V', $__astroPHP_M, $t6)[1];
$l1 = $l4;
$l7 = 4294967295;
do {
do {
$t7 = $l4;
if ($t7 === 0) { break 9; } elseif ($t7 === 1) { break 1; } else { break 2; }
} while (false);
$t8 = $l6; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l8 = unpack('V', $__astroPHP_M, $t8)[1];
$l1 = 1;
break 3;
} while (false);
do {
do {
do {
$t9 = $l4;
if ($t9) { break 1; }
$l8 = 4;
$l1 = 0;
break 2;
} while (false);
C87::f87();
do {
$l1 = ($l4 << (2 & 31)) & 0xFFFFFFFF;
$t10 = C83::f83($l1, 4);
$l8 = $t10;
$t11 = $l8;
if ($t11) { break 1; }
$l8 = $l1;
$l1 = 4;
$l7 = 1;
break 3;
} while (false);
$l8 = $l8;
$l1 = $l4;
} while (false);
$l7 = 0;
} while (false);
$l2 = $l1;
$l1 = $l8;
$t12 = $l7;
if ($t12) { break 3; }
do {
$t13 = $l4;
if ($t13) { break 1; }
$l8 = 0;
break 7;
} while (false);
$l8 = ($l4 << (2 & 31)) & 0xFFFFFFFF;
$t14 = ($l8 === 0);
if ($t14) { break 5; }
__copy($__astroPHP_M, $l1, $l6, $l8);
break 5;
} while (false);
$l8 = $l4;
$t15 = $l1 + 4; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l1 = unpack('V', $__astroPHP_M, $t15)[1];
} while (false);
$l7 = 4294967295;
break 5;
} while (false);
C1851::f1851($l2, $l1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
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
$t16 = $l1 + 12; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$l9 = ord($__astroPHP_M[$t16]);
$t17 = $l9;
if ($t17 === 0) { break 1; } elseif ($t17 === 1) { break 16; } elseif ($t17 === 2) { break 2; } else { break 1; }
} while (false);
$t18 = ($l4 === 0);
if ($t18) { break 2; }
break 3;
} while (false);
$t19 = ($l4 === 0);
if ($t19) { break 2; }
} while (false);
do {
do {
$t20 = $l1; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l10 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = ($l10 === 4294967295);
if ($t21) { break 1; }
$t22 = $l1 + 8; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l4 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = $l1 + 4; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l8 = unpack('V', $__astroPHP_M, $t23)[1];
break 2;
} while (false);
do {
$t24 = $l1 + 4; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = ((unpack('V', $__astroPHP_M, $t24)[1]) === 1);
if ($t25) { break 1; }
$l4 = 0;
$l8 = 4;
break 2;
} while (false);
$l4 = 1;
$l8 = ($l1 + 8) & 0xFFFFFFFF;
} while (false);
$l11 = $l8;
$l8 = $l4;
do {
do {
$t26 = $l2; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l12 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = ($l12 === 4294967295);
if ($t27) { break 1; }
$t28 = $l2 + 8; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l4 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = $l2 + 4; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l7 = unpack('V', $__astroPHP_M, $t29)[1];
break 2;
} while (false);
do {
$t30 = $l2 + 4; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = ((unpack('V', $__astroPHP_M, $t30)[1]) === 1);
if ($t31) { break 1; }
$l4 = 0;
$l7 = 4;
break 2;
} while (false);
$l4 = 1;
$l7 = ($l2 + 8) & 0xFFFFFFFF;
} while (false);
$l13 = $l7;
do {
do {
$l4 = $l4;
$t32 = ($l8 === $l4);
if ($t32) { break 1; }
$l4 = (((int)(($l8 > $l4))) - ((int)(($l8 < $l4)))) & 0xFFFFFFFF;
break 2;
} while (false);
$l4 = ($l13 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l14 = $l4;
$l4 = $l4;
$l8 = ($l11 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
$l14 = $l14;
do {
$l7 = $l8;
$l15 = (int)(($l11 === $l7));
$t33 = ($l15 === 0);
if ($t33) { break 1; }
$l5 = $l14;
break 3;
} while (false);
$l6 = ($l7 + 4294967292) & 0xFFFFFFFF;
$l8 = ($l4 + 4294967292) & 0xFFFFFFFF;
do {
do {
$l5 = (int)(($l13 === $l4));
$t34 = ($l5 === 0);
if ($t34) { break 1; }
$l16 = 1;
$l17 = 0;
break 2;
} while (false);
$t35 = $l6; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l16 = unpack('V', $__astroPHP_M, $t35)[1];
$t36 = $l8; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l17 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = (((int)(($l16 > $l17))) - ((int)(($l16 < $l17)))) & 0xFFFFFFFF;
$l17 = (int)(($l16 === $l17));
$l16 = ($l17) ? 4294967294 : $t37;
$l17 = $l17;
} while (false);
$l18 = ($l5) ? $l14 : $l8;
$l14 = $l18;
$l4 = ($l5) ? $l4 : $l8;
$l8 = ($l15) ? $l7 : $l6;
$l5 = $l18;
$l6 = $l16;
$t38 = $l17;
if ($t38) { continue 1; }
break;
}
} while (false);
$l8 = $l5;
$l4 = $l6;
$t39 = ($l11 !== $l7);
if ($t39) { break 1; }
$l4 = (($l13 !== $l8)) ? 4294967295 : 0;
} while (false);
$t40 = $l4 & 255;
if ($t40 === 0) { break 3; } elseif ($t40 === 1) { break 4; } else { break 2; }
} while (false);
C1020::f1020(($l3 + 20) & 0xFFFFFFFF, $l1, $l2);
$t41 = $l3 + 20; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l4 = unpack('V', $__astroPHP_M, $t41)[1];
do {
do {
$t42 = ($l9 === 1);
if ($t42) { break 1; }
do {
do {
$t43 = ($l4 === 4294967295);
if ($t43) { break 1; }
$t44 = $l3 + 28; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l4 = (int)(((unpack('V', $__astroPHP_M, $t44)[1]) === 0));
break 2;
} while (false);
$t45 = $l3 + 24; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l4 = (unpack('V', $__astroPHP_M, $t45)[1]) ^ 1;
} while (false);
$l4 = ($l4) ? 1 : $l9;
break 2;
} while (false);
$t46 = (((($l3 + 20) & 0xFFFFFFFF) + ((($l4 === 4294967295)) ? 4 : 8)) & 0xFFFFFFFF); $t47 = 0; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
do {
$t48 = ($l4 !== 4294967295);
if ($t48) { break 1; }
$t49 = $l3 + 24; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$t50 = unpack('V', $__astroPHP_M, $t49)[1];
if ($t50) { break 1; }
$t51 = $l3 + 20; $t52 = 4294967295; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
__st64($__astroPHP_M, $t51, $t52);
} while (false);
C984::f984(($l3 + 20) & 0xFFFFFFFF);
$l4 = 1;
} while (false);
$t53 = $l3 + 28; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = $l0 + 8; $t55 = unpack('V', $__astroPHP_M, $t53)[1]; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l3 + 20; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
$t57 = $l0; $t58 = unpack('P', $__astroPHP_M, $t56)[1]; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
__st64($__astroPHP_M, $t57, $t58);
$t59 = $l0 + 12; $t60 = $l4; if ($t59 < 0 || $t59 + 1 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255);
break 16;
} while (false);
$t61 = $l2 + 8; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$l4 = unpack('V', $__astroPHP_M, $t61)[1];
do {
do {
$t62 = ($l12 === 4294967295);
if ($t62) { break 1; }
$t63 = $l2 + 4; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l6 = unpack('V', $__astroPHP_M, $t63)[1];
$l7 = $l4;
$l5 = 4294967295;
do {
do {
$t64 = $l4;
if ($t64 === 0) { break 14; } elseif ($t64 === 1) { break 1; } else { break 2; }
} while (false);
$t65 = $l6; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$l8 = unpack('V', $__astroPHP_M, $t65)[1];
$l7 = 1;
break 3;
} while (false);
do {
do {
do {
$t66 = $l4;
if ($t66) { break 1; }
$l8 = 4;
$l7 = 0;
break 2;
} while (false);
C87::f87();
do {
$l7 = ($l4 << (2 & 31)) & 0xFFFFFFFF;
$t67 = C83::f83($l7, 4);
$l8 = $t67;
$t68 = $l8;
if ($t68) { break 1; }
$l8 = $l7;
$l7 = 4;
$l5 = 1;
break 3;
} while (false);
$l8 = $l8;
$l7 = $l4;
} while (false);
$l5 = 0;
} while (false);
$l2 = $l7;
$l7 = $l8;
$t69 = $l5;
if ($t69) { break 5; }
do {
$t70 = $l4;
if ($t70) { break 1; }
$l8 = 0;
break 12;
} while (false);
$l8 = ($l4 << (2 & 31)) & 0xFFFFFFFF;
$t71 = ($l8 === 0);
if ($t71) { break 10; }
__copy($__astroPHP_M, $l7, $l6, $l8);
break 10;
} while (false);
$l8 = $l4;
$t72 = $l2 + 4; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l7 = unpack('V', $__astroPHP_M, $t72)[1];
} while (false);
$l5 = 4294967295;
break 10;
} while (false);
$t73 = 0 + 1105504; if ($t73 < 0 || $t73 + 8 > $__astroPHP_N) __oob($t73);
$t74 = $l0 + 8; $t75 = unpack('P', $__astroPHP_M, $t73)[1]; if ($t74 < 0 || $t74 + 8 > $__astroPHP_N) __oob($t74);
__st64($__astroPHP_M, $t74, $t75);
$t76 = 0 + 1105496; if ($t76 < 0 || $t76 + 8 > $__astroPHP_N) __oob($t76);
$t77 = $l0; $t78 = unpack('P', $__astroPHP_M, $t76)[1]; if ($t77 < 0 || $t77 + 8 > $__astroPHP_N) __oob($t77);
__st64($__astroPHP_M, $t77, $t78);
break 14;
} while (false);
$t79 = $l1 + 8; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$l4 = unpack('V', $__astroPHP_M, $t79)[1];
do {
do {
$t80 = ($l10 === 4294967295);
if ($t80) { break 1; }
$t81 = $l1 + 4; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$l5 = unpack('V', $__astroPHP_M, $t81)[1];
$l1 = $l4;
$l7 = 4294967295;
do {
do {
$t82 = $l4;
if ($t82 === 0) { break 9; } elseif ($t82 === 1) { break 1; } else { break 2; }
} while (false);
$t83 = $l5; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$l8 = unpack('V', $__astroPHP_M, $t83)[1];
$l1 = 1;
break 3;
} while (false);
do {
do {
do {
$t84 = $l4;
if ($t84) { break 1; }
$l8 = 4;
$l1 = 0;
break 2;
} while (false);
C87::f87();
do {
$l1 = ($l4 << (2 & 31)) & 0xFFFFFFFF;
$t85 = C83::f83($l1, 4);
$l8 = $t85;
$t86 = $l8;
if ($t86) { break 1; }
$l8 = $l1;
$l1 = 4;
$l7 = 1;
break 3;
} while (false);
$l8 = $l8;
$l1 = $l4;
} while (false);
$l7 = 0;
} while (false);
$l6 = $l1;
$l1 = $l8;
$t87 = $l7;
if ($t87) { break 4; }
do {
$t88 = $l4;
if ($t88) { break 1; }
$l8 = 0;
break 7;
} while (false);
$l8 = ($l4 << (2 & 31)) & 0xFFFFFFFF;
$t89 = ($l8 === 0);
if ($t89) { break 5; }
__copy($__astroPHP_M, $l1, $l5, $l8);
break 5;
} while (false);
$l8 = $l4;
$t90 = $l1 + 4; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$l1 = unpack('V', $__astroPHP_M, $t90)[1];
} while (false);
$l7 = 4294967295;
break 5;
} while (false);
C1851::f1851($l2, $l7);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1851::f1851($l6, $l1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = $l4;
} while (false);
$l1 = $l1;
$l7 = $l6;
} while (false);
$t91 = $l3 + 28; $t92 = $l8; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255); $__astroPHP_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroPHP_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroPHP_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l3 + 24; $t94 = $l1; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$__astroPHP_M[$t93] = chr($t94 & 255); $__astroPHP_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroPHP_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroPHP_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l3 + 20; $t96 = $l7; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255); $__astroPHP_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroPHP_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroPHP_M[$t95 + 3] = chr(($t96 >> 24) & 255);
C995::f995(($l3 + 20) & 0xFFFFFFFF, $l2);
$t97 = $l3 + 28; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$t98 = $l3 + 16; $t99 = unpack('V', $__astroPHP_M, $t97)[1]; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$__astroPHP_M[$t98] = chr($t99 & 255); $__astroPHP_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroPHP_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroPHP_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$t100 = $l3 + 20; if ($t100 < 0 || $t100 + 8 > $__astroPHP_N) __oob($t100);
$l19 = unpack('P', $__astroPHP_M, $t100)[1];
$t101 = $l3 + 8; $t102 = $l19; if ($t101 < 0 || $t101 + 8 > $__astroPHP_N) __oob($t101);
__st64($__astroPHP_M, $t101, $t102);
$l4 = ($l19 & 0xFFFFFFFF);
do {
do {
$t103 = ($l9 === 1);
if ($t103) { break 1; }
do {
do {
$t104 = ($l4 === 4294967295);
if ($t104) { break 1; }
$t105 = $l3 + 16; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$l4 = (int)(((unpack('V', $__astroPHP_M, $t105)[1]) === 0));
break 2;
} while (false);
$t106 = $l3 + 12; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$l4 = (unpack('V', $__astroPHP_M, $t106)[1]) ^ 1;
} while (false);
$l4 = ($l4) ? 1 : $l9;
break 2;
} while (false);
$t107 = (((($l3 + 8) & 0xFFFFFFFF) + ((($l4 === 4294967295)) ? 4 : 8)) & 0xFFFFFFFF); $t108 = 0; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$__astroPHP_M[$t107] = chr($t108 & 255); $__astroPHP_M[$t107 + 1] = chr(($t108 >> 8) & 255); $__astroPHP_M[$t107 + 2] = chr(($t108 >> 16) & 255); $__astroPHP_M[$t107 + 3] = chr(($t108 >> 24) & 255);
do {
$t109 = ($l4 !== 4294967295);
if ($t109) { break 1; }
$t110 = $l3 + 12; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$t111 = unpack('V', $__astroPHP_M, $t110)[1];
if ($t111) { break 1; }
$t112 = $l3 + 8; $t113 = 4294967295; if ($t112 < 0 || $t112 + 8 > $__astroPHP_N) __oob($t112);
__st64($__astroPHP_M, $t112, $t113);
} while (false);
C984::f984(($l3 + 8) & 0xFFFFFFFF);
$l4 = 1;
} while (false);
$t114 = $l3 + 16; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$t115 = $l0 + 8; $t116 = unpack('V', $__astroPHP_M, $t114)[1]; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$__astroPHP_M[$t115] = chr($t116 & 255); $__astroPHP_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroPHP_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroPHP_M[$t115 + 3] = chr(($t116 >> 24) & 255);
$t117 = $l3 + 8; if ($t117 < 0 || $t117 + 8 > $__astroPHP_N) __oob($t117);
$t118 = $l0; $t119 = unpack('P', $__astroPHP_M, $t117)[1]; if ($t118 < 0 || $t118 + 8 > $__astroPHP_N) __oob($t118);
__st64($__astroPHP_M, $t118, $t119);
$t120 = $l0 + 12; $t121 = $l4; if ($t120 < 0 || $t120 + 1 > $__astroPHP_N) __oob($t120);
$__astroPHP_M[$t120] = chr($t121 & 255);
break 8;
} while (false);
$l8 = $l4;
} while (false);
$l7 = $l7;
$l5 = $l2;
} while (false);
$t122 = $l3 + 28; $t123 = $l8; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$__astroPHP_M[$t122] = chr($t123 & 255); $__astroPHP_M[$t122 + 1] = chr(($t123 >> 8) & 255); $__astroPHP_M[$t122 + 2] = chr(($t123 >> 16) & 255); $__astroPHP_M[$t122 + 3] = chr(($t123 >> 24) & 255);
$t124 = $l3 + 24; $t125 = $l7; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$__astroPHP_M[$t124] = chr($t125 & 255); $__astroPHP_M[$t124 + 1] = chr(($t125 >> 8) & 255); $__astroPHP_M[$t124 + 2] = chr(($t125 >> 16) & 255); $__astroPHP_M[$t124 + 3] = chr(($t125 >> 24) & 255);
$t126 = $l3 + 20; $t127 = $l5; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$__astroPHP_M[$t126] = chr($t127 & 255); $__astroPHP_M[$t126 + 1] = chr(($t127 >> 8) & 255); $__astroPHP_M[$t126 + 2] = chr(($t127 >> 16) & 255); $__astroPHP_M[$t126 + 3] = chr(($t127 >> 24) & 255);
C995::f995(($l3 + 20) & 0xFFFFFFFF, $l1);
$t128 = $l3 + 28; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$t129 = $l3 + 16; $t130 = unpack('V', $__astroPHP_M, $t128)[1]; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$__astroPHP_M[$t129] = chr($t130 & 255); $__astroPHP_M[$t129 + 1] = chr(($t130 >> 8) & 255); $__astroPHP_M[$t129 + 2] = chr(($t130 >> 16) & 255); $__astroPHP_M[$t129 + 3] = chr(($t130 >> 24) & 255);
$t131 = $l3 + 20; if ($t131 < 0 || $t131 + 8 > $__astroPHP_N) __oob($t131);
$l19 = unpack('P', $__astroPHP_M, $t131)[1];
$t132 = $l3 + 8; $t133 = $l19; if ($t132 < 0 || $t132 + 8 > $__astroPHP_N) __oob($t132);
__st64($__astroPHP_M, $t132, $t133);
$l4 = ($l19 & 0xFFFFFFFF);
do {
do {
$t134 = $l9 & 1;
if ($t134) { break 1; }
$l8 = (2 - $l9) & 0xFFFFFFFF;
do {
do {
$t135 = ($l4 === 4294967295);
if ($t135) { break 1; }
$t136 = $l3 + 16; if ($t136 < 0 || $t136 + 4 > $__astroPHP_N) __oob($t136);
$l4 = (int)(((unpack('V', $__astroPHP_M, $t136)[1]) === 0));
break 2;
} while (false);
$t137 = $l3 + 12; if ($t137 < 0 || $t137 + 4 > $__astroPHP_N) __oob($t137);
$l4 = (unpack('V', $__astroPHP_M, $t137)[1]) ^ 1;
} while (false);
$l4 = ($l4) ? 1 : $l8;
break 2;
} while (false);
$t138 = (((($l3 + 8) & 0xFFFFFFFF) + ((($l4 === 4294967295)) ? 4 : 8)) & 0xFFFFFFFF); $t139 = 0; if ($t138 < 0 || $t138 + 4 > $__astroPHP_N) __oob($t138);
$__astroPHP_M[$t138] = chr($t139 & 255); $__astroPHP_M[$t138 + 1] = chr(($t139 >> 8) & 255); $__astroPHP_M[$t138 + 2] = chr(($t139 >> 16) & 255); $__astroPHP_M[$t138 + 3] = chr(($t139 >> 24) & 255);
do {
$t140 = ($l4 !== 4294967295);
if ($t140) { break 1; }
$t141 = $l3 + 12; if ($t141 < 0 || $t141 + 4 > $__astroPHP_N) __oob($t141);
$t142 = unpack('V', $__astroPHP_M, $t141)[1];
if ($t142) { break 1; }
$t143 = $l3 + 8; $t144 = 4294967295; if ($t143 < 0 || $t143 + 8 > $__astroPHP_N) __oob($t143);
__st64($__astroPHP_M, $t143, $t144);
} while (false);
C984::f984(($l3 + 8) & 0xFFFFFFFF);
$l4 = 1;
} while (false);
$t145 = $l3 + 16; if ($t145 < 0 || $t145 + 4 > $__astroPHP_N) __oob($t145);
$t146 = $l0 + 8; $t147 = unpack('V', $__astroPHP_M, $t145)[1]; if ($t146 < 0 || $t146 + 4 > $__astroPHP_N) __oob($t146);
$__astroPHP_M[$t146] = chr($t147 & 255); $__astroPHP_M[$t146 + 1] = chr(($t147 >> 8) & 255); $__astroPHP_M[$t146 + 2] = chr(($t147 >> 16) & 255); $__astroPHP_M[$t146 + 3] = chr(($t147 >> 24) & 255);
$t148 = $l3 + 8; if ($t148 < 0 || $t148 + 8 > $__astroPHP_N) __oob($t148);
$t149 = $l0; $t150 = unpack('P', $__astroPHP_M, $t148)[1]; if ($t149 < 0 || $t149 + 8 > $__astroPHP_N) __oob($t149);
__st64($__astroPHP_M, $t149, $t150);
$t151 = $l0 + 12; $t152 = $l4; if ($t151 < 0 || $t151 + 1 > $__astroPHP_N) __oob($t151);
$__astroPHP_M[$t151] = chr($t152 & 255);
break 5;
} while (false);
$t153 = $l2 + 8; if ($t153 < 0 || $t153 + 4 > $__astroPHP_N) __oob($t153);
$l8 = unpack('V', $__astroPHP_M, $t153)[1];
do {
do {
do {
do {
do {
do {
$t154 = $l2; if ($t154 < 0 || $t154 + 4 > $__astroPHP_N) __oob($t154);
$t155 = ((unpack('V', $__astroPHP_M, $t154)[1]) === 4294967295);
if ($t155) { break 1; }
$t156 = $l2 + 4; if ($t156 < 0 || $t156 + 4 > $__astroPHP_N) __oob($t156);
$l6 = unpack('V', $__astroPHP_M, $t156)[1];
$l7 = $l8;
$l5 = 4294967295;
do {
do {
$t157 = $l8;
if ($t157 === 0) { break 8; } elseif ($t157 === 1) { break 1; } else { break 2; }
} while (false);
$t158 = $l6; if ($t158 < 0 || $t158 + 4 > $__astroPHP_N) __oob($t158);
$l1 = unpack('V', $__astroPHP_M, $t158)[1];
$l7 = 1;
break 3;
} while (false);
do {
do {
do {
$t159 = $l8;
if ($t159) { break 1; }
$l1 = 4;
$l7 = 0;
break 2;
} while (false);
C87::f87();
do {
$l7 = ($l8 << (2 & 31)) & 0xFFFFFFFF;
$t160 = C83::f83($l7, 4);
$l1 = $t160;
$t161 = $l1;
if ($t161) { break 1; }
$l1 = $l7;
$l7 = 4;
$l5 = 1;
break 3;
} while (false);
$l1 = $l1;
$l7 = $l8;
} while (false);
$l5 = 0;
} while (false);
$l2 = $l7;
$l7 = $l1;
$t162 = $l5;
if ($t162) { break 3; }
do {
$t163 = $l8;
if ($t163) { break 1; }
$l1 = 0;
break 6;
} while (false);
$l1 = ($l8 << (2 & 31)) & 0xFFFFFFFF;
$t164 = ($l1 === 0);
if ($t164) { break 4; }
__copy($__astroPHP_M, $l7, $l6, $l1);
break 4;
} while (false);
$l1 = $l8;
$t165 = $l2 + 4; if ($t165 < 0 || $t165 + 4 > $__astroPHP_N) __oob($t165);
$l7 = unpack('V', $__astroPHP_M, $t165)[1];
} while (false);
$l5 = 4294967295;
break 4;
} while (false);
C1851::f1851($l2, $l7);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = $l8;
} while (false);
$l7 = $l7;
$l5 = $l2;
} while (false);
$t166 = $l0 + 8; $t167 = $l1; if ($t166 < 0 || $t166 + 4 > $__astroPHP_N) __oob($t166);
$__astroPHP_M[$t166] = chr($t167 & 255); $__astroPHP_M[$t166 + 1] = chr(($t167 >> 8) & 255); $__astroPHP_M[$t166 + 2] = chr(($t167 >> 16) & 255); $__astroPHP_M[$t166 + 3] = chr(($t167 >> 24) & 255);
$t168 = $l0 + 4; $t169 = $l7; if ($t168 < 0 || $t168 + 4 > $__astroPHP_N) __oob($t168);
$__astroPHP_M[$t168] = chr($t169 & 255); $__astroPHP_M[$t168 + 1] = chr(($t169 >> 8) & 255); $__astroPHP_M[$t168 + 2] = chr(($t169 >> 16) & 255); $__astroPHP_M[$t168 + 3] = chr(($t169 >> 24) & 255);
$t170 = $l0; $t171 = $l5; if ($t170 < 0 || $t170 + 4 > $__astroPHP_N) __oob($t170);
$__astroPHP_M[$t170] = chr($t171 & 255); $__astroPHP_M[$t170 + 1] = chr(($t171 >> 8) & 255); $__astroPHP_M[$t170 + 2] = chr(($t171 >> 16) & 255); $__astroPHP_M[$t170 + 3] = chr(($t171 >> 24) & 255);
$t172 = $l0 + 12; $t173 = (2 - $l4) & 0xFFFFFFFF; if ($t172 < 0 || $t172 + 1 > $__astroPHP_N) __oob($t172);
$__astroPHP_M[$t172] = chr($t173 & 255);
break 4;
} while (false);
$l8 = $l4;
} while (false);
$l1 = $l1;
$l7 = $l2;
} while (false);
$t174 = $l0 + 8; $t175 = $l8; if ($t174 < 0 || $t174 + 4 > $__astroPHP_N) __oob($t174);
$__astroPHP_M[$t174] = chr($t175 & 255); $__astroPHP_M[$t174 + 1] = chr(($t175 >> 8) & 255); $__astroPHP_M[$t174 + 2] = chr(($t175 >> 16) & 255); $__astroPHP_M[$t174 + 3] = chr(($t175 >> 24) & 255);
$t176 = $l0 + 4; $t177 = $l1; if ($t176 < 0 || $t176 + 4 > $__astroPHP_N) __oob($t176);
$__astroPHP_M[$t176] = chr($t177 & 255); $__astroPHP_M[$t176 + 1] = chr(($t177 >> 8) & 255); $__astroPHP_M[$t176 + 2] = chr(($t177 >> 16) & 255); $__astroPHP_M[$t176 + 3] = chr(($t177 >> 24) & 255);
$t178 = $l0; $t179 = $l7; if ($t178 < 0 || $t178 + 4 > $__astroPHP_N) __oob($t178);
$__astroPHP_M[$t178] = chr($t179 & 255); $__astroPHP_M[$t178 + 1] = chr(($t179 >> 8) & 255); $__astroPHP_M[$t178 + 2] = chr(($t179 >> 16) & 255); $__astroPHP_M[$t178 + 3] = chr(($t179 >> 24) & 255);
$t180 = $l0 + 12; $t181 = $l5; if ($t180 < 0 || $t180 + 1 > $__astroPHP_N) __oob($t180);
$__astroPHP_M[$t180] = chr($t181 & 255);
} while (false);
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
