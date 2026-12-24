<?php
namespace AstroPHP\Internal\Generated;
final class C1006 {
public static function f1006($l0, $l1, $l2) {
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
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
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
$l9 = $l1;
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
C1851::f1851($l9, $l1);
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
$t16 = $l1 + 12; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$l10 = ord($__astroPHP_M[$t16]);
$t17 = $l10;
if ($t17 === 0) { break 1; } elseif ($t17 === 1) { break 8; } elseif ($t17 === 2) { break 2; } else { break 1; }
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
$t21 = ((unpack('V', $__astroPHP_M, $t20)[1]) === 4294967295);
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
$t27 = ((unpack('V', $__astroPHP_M, $t26)[1]) === 4294967295);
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
$l12 = $l7;
do {
do {
$l4 = $l4;
$t32 = ($l8 === $l4);
if ($t32) { break 1; }
$l4 = (((int)(($l8 > $l4))) - ((int)(($l8 < $l4)))) & 0xFFFFFFFF;
break 2;
} while (false);
$l4 = ($l12 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l9 = $l4;
$l4 = $l4;
$l8 = ($l11 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
$l9 = $l9;
do {
$l7 = $l8;
$l13 = (int)(($l11 === $l7));
$t33 = ($l13 === 0);
if ($t33) { break 1; }
$l5 = $l9;
break 3;
} while (false);
$l6 = ($l7 + 4294967292) & 0xFFFFFFFF;
$l8 = ($l4 + 4294967292) & 0xFFFFFFFF;
do {
do {
$l5 = (int)(($l12 === $l4));
$t34 = ($l5 === 0);
if ($t34) { break 1; }
$l14 = 1;
$l15 = 0;
break 2;
} while (false);
$t35 = $l6; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l14 = unpack('V', $__astroPHP_M, $t35)[1];
$t36 = $l8; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l15 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = (((int)(($l14 > $l15))) - ((int)(($l14 < $l15)))) & 0xFFFFFFFF;
$l15 = (int)(($l14 === $l15));
$l14 = ($l15) ? 4294967294 : $t37;
$l15 = $l15;
} while (false);
$l16 = ($l5) ? $l9 : $l8;
$l9 = $l16;
$l4 = ($l5) ? $l4 : $l8;
$l8 = ($l13) ? $l7 : $l6;
$l5 = $l16;
$l6 = $l14;
$t38 = $l15;
if ($t38) { continue 1; }
break;
}
} while (false);
$l8 = $l5;
$l4 = $l6;
$t39 = ($l11 !== $l7);
if ($t39) { break 1; }
$l4 = (($l12 !== $l8)) ? 4294967295 : 0;
} while (false);
$t40 = $l4 & 255;
if ($t40 === 0) { break 3; } elseif ($t40 === 1) { break 4; } else { break 2; }
} while (false);
$t41 = $l2 + 8; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$t42 = $l3 + 24; $t43 = unpack('V', $__astroPHP_M, $t41)[1]; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = $l2; if ($t44 < 0 || $t44 + 8 > $__astroPHP_N) __oob($t44);
$t45 = $l3 + 16; $t46 = unpack('P', $__astroPHP_M, $t44)[1]; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
__st64($__astroPHP_M, $t45, $t46);
C983::f983(($l3 + 16) & 0xFFFFFFFF, $l1);
$t47 = $l3 + 24; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$t48 = $l3 + 8; $t49 = unpack('V', $__astroPHP_M, $t47)[1]; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l3 + 16; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
$l17 = unpack('P', $__astroPHP_M, $t50)[1];
$t51 = $l3; $t52 = $l17; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
__st64($__astroPHP_M, $t51, $t52);
$l4 = ($l17 & 0xFFFFFFFF);
do {
do {
$t53 = ($l10 === 1);
if ($t53) { break 1; }
do {
do {
$t54 = ($l4 === 4294967295);
if ($t54) { break 1; }
$t55 = $l3 + 8; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l4 = (int)(((unpack('V', $__astroPHP_M, $t55)[1]) === 0));
break 2;
} while (false);
$t56 = $l3 + 4; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l4 = (unpack('V', $__astroPHP_M, $t56)[1]) ^ 1;
} while (false);
$l4 = ($l4) ? 1 : $l10;
break 2;
} while (false);
$t57 = (($l3 + ((($l4 === 4294967295)) ? 4 : 8)) & 0xFFFFFFFF); $t58 = 0; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
do {
$t59 = ($l4 !== 4294967295);
if ($t59) { break 1; }
$t60 = $l3 + 4; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$t61 = unpack('V', $__astroPHP_M, $t60)[1];
if ($t61) { break 1; }
$t62 = $l3; $t63 = 4294967295; if ($t62 < 0 || $t62 + 8 > $__astroPHP_N) __oob($t62);
__st64($__astroPHP_M, $t62, $t63);
} while (false);
C984::f984($l3);
$l4 = 1;
} while (false);
$t64 = $l3 + 8; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$t65 = $l0 + 8; $t66 = unpack('V', $__astroPHP_M, $t64)[1]; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l3; if ($t67 < 0 || $t67 + 8 > $__astroPHP_N) __oob($t67);
$t68 = $l0; $t69 = unpack('P', $__astroPHP_M, $t67)[1]; if ($t68 < 0 || $t68 + 8 > $__astroPHP_N) __oob($t68);
__st64($__astroPHP_M, $t68, $t69);
$t70 = $l0 + 12; $t71 = $l4; if ($t70 < 0 || $t70 + 1 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255);
break 9;
} while (false);
$l4 = 2;
do {
do {
do {
do {
$t72 = $l10;
if ($t72 === 0) { break 2; } elseif ($t72 === 1) { break 3; } elseif ($t72 === 2) { break 1; } else { break 2; }
} while (false);
$l4 = 0;
} while (false);
$l8 = $l4;
$t73 = $l2 + 8; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$t74 = $l3 + 24; $t75 = unpack('V', $__astroPHP_M, $t73)[1]; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255); $__astroPHP_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroPHP_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroPHP_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l2; if ($t76 < 0 || $t76 + 8 > $__astroPHP_N) __oob($t76);
$t77 = $l3 + 16; $t78 = unpack('P', $__astroPHP_M, $t76)[1]; if ($t77 < 0 || $t77 + 8 > $__astroPHP_N) __oob($t77);
__st64($__astroPHP_M, $t77, $t78);
C995::f995(($l3 + 16) & 0xFFFFFFFF, $l1);
$t79 = $l3 + 24; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$t80 = $l3 + 8; $t81 = unpack('V', $__astroPHP_M, $t79)[1]; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255); $__astroPHP_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroPHP_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroPHP_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l3 + 16; if ($t82 < 0 || $t82 + 8 > $__astroPHP_N) __oob($t82);
$l17 = unpack('P', $__astroPHP_M, $t82)[1];
$t83 = $l3; $t84 = $l17; if ($t83 < 0 || $t83 + 8 > $__astroPHP_N) __oob($t83);
__st64($__astroPHP_M, $t83, $t84);
do {
do {
$t85 = ((($l17 & 0xFFFFFFFF)) === 4294967295);
if ($t85) { break 1; }
$t86 = $l3 + 8; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$l4 = (int)(((unpack('V', $__astroPHP_M, $t86)[1]) === 0));
break 2;
} while (false);
$t87 = $l3 + 4; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$l4 = (unpack('V', $__astroPHP_M, $t87)[1]) ^ 1;
} while (false);
$l4 = ($l4) ? 1 : $l8;
break 2;
} while (false);
$t88 = $l2 + 8; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$t89 = $l3 + 24; $t90 = unpack('V', $__astroPHP_M, $t88)[1]; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255); $__astroPHP_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroPHP_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroPHP_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l2; if ($t91 < 0 || $t91 + 8 > $__astroPHP_N) __oob($t91);
$t92 = $l3 + 16; $t93 = unpack('P', $__astroPHP_M, $t91)[1]; if ($t92 < 0 || $t92 + 8 > $__astroPHP_N) __oob($t92);
__st64($__astroPHP_M, $t92, $t93);
C995::f995(($l3 + 16) & 0xFFFFFFFF, $l1);
$t94 = $l3 + 24; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$t95 = $l3 + 8; $t96 = unpack('V', $__astroPHP_M, $t94)[1]; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255); $__astroPHP_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroPHP_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroPHP_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$t97 = $l3 + 16; if ($t97 < 0 || $t97 + 8 > $__astroPHP_N) __oob($t97);
$l17 = unpack('P', $__astroPHP_M, $t97)[1];
$t98 = $l3; $t99 = $l17; if ($t98 < 0 || $t98 + 8 > $__astroPHP_N) __oob($t98);
__st64($__astroPHP_M, $t98, $t99);
$l4 = (int)(((($l17 & 0xFFFFFFFF)) === 4294967295));
$t100 = (($l3 + (($l4) ? 4 : 8)) & 0xFFFFFFFF); $t101 = 0; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$__astroPHP_M[$t100] = chr($t101 & 255); $__astroPHP_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroPHP_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroPHP_M[$t100 + 3] = chr(($t101 >> 24) & 255);
do {
$t102 = ($l4 === 0);
if ($t102) { break 1; }
$t103 = $l3 + 4; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$t104 = unpack('V', $__astroPHP_M, $t103)[1];
if ($t104) { break 1; }
$t105 = $l3; $t106 = 4294967295; if ($t105 < 0 || $t105 + 8 > $__astroPHP_N) __oob($t105);
__st64($__astroPHP_M, $t105, $t106);
} while (false);
C984::f984($l3);
$l4 = 1;
} while (false);
$t107 = $l3 + 8; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$t108 = $l0 + 8; $t109 = unpack('V', $__astroPHP_M, $t107)[1]; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255); $__astroPHP_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroPHP_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroPHP_M[$t108 + 3] = chr(($t109 >> 24) & 255);
$t110 = $l3; if ($t110 < 0 || $t110 + 8 > $__astroPHP_N) __oob($t110);
$t111 = $l0; $t112 = unpack('P', $__astroPHP_M, $t110)[1]; if ($t111 < 0 || $t111 + 8 > $__astroPHP_N) __oob($t111);
__st64($__astroPHP_M, $t111, $t112);
$t113 = $l0 + 12; $t114 = $l4; if ($t113 < 0 || $t113 + 1 > $__astroPHP_N) __oob($t113);
$__astroPHP_M[$t113] = chr($t114 & 255);
break 8;
} while (false);
$t115 = 0 + 1105504; if ($t115 < 0 || $t115 + 8 > $__astroPHP_N) __oob($t115);
$t116 = $l0 + 8; $t117 = unpack('P', $__astroPHP_M, $t115)[1]; if ($t116 < 0 || $t116 + 8 > $__astroPHP_N) __oob($t116);
__st64($__astroPHP_M, $t116, $t117);
$t118 = 0 + 1105496; if ($t118 < 0 || $t118 + 8 > $__astroPHP_N) __oob($t118);
$t119 = $l0; $t120 = unpack('P', $__astroPHP_M, $t118)[1]; if ($t119 < 0 || $t119 + 8 > $__astroPHP_N) __oob($t119);
__st64($__astroPHP_M, $t119, $t120);
break 6;
} while (false);
$t121 = $l2 + 8; if ($t121 < 0 || $t121 + 4 > $__astroPHP_N) __oob($t121);
$t122 = $l3 + 24; $t123 = unpack('V', $__astroPHP_M, $t121)[1]; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$__astroPHP_M[$t122] = chr($t123 & 255); $__astroPHP_M[$t122 + 1] = chr(($t123 >> 8) & 255); $__astroPHP_M[$t122 + 2] = chr(($t123 >> 16) & 255); $__astroPHP_M[$t122 + 3] = chr(($t123 >> 24) & 255);
$t124 = $l2; if ($t124 < 0 || $t124 + 8 > $__astroPHP_N) __oob($t124);
$t125 = $l3 + 16; $t126 = unpack('P', $__astroPHP_M, $t124)[1]; if ($t125 < 0 || $t125 + 8 > $__astroPHP_N) __oob($t125);
__st64($__astroPHP_M, $t125, $t126);
C993::f993($l3, $l1, ($l3 + 16) & 0xFFFFFFFF);
$t127 = $l3; if ($t127 < 0 || $t127 + 4 > $__astroPHP_N) __oob($t127);
$l4 = unpack('V', $__astroPHP_M, $t127)[1];
do {
do {
$t128 = ($l10 === 1);
if ($t128) { break 1; }
do {
do {
$t129 = ($l4 === 4294967295);
if ($t129) { break 1; }
$t130 = $l3 + 8; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$l4 = (int)(((unpack('V', $__astroPHP_M, $t130)[1]) === 0));
break 2;
} while (false);
$t131 = $l3 + 4; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
$l4 = (unpack('V', $__astroPHP_M, $t131)[1]) ^ 1;
} while (false);
$l4 = ($l4) ? 1 : $l10;
break 2;
} while (false);
$t132 = (($l3 + ((($l4 === 4294967295)) ? 4 : 8)) & 0xFFFFFFFF); $t133 = 0; if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
$__astroPHP_M[$t132] = chr($t133 & 255); $__astroPHP_M[$t132 + 1] = chr(($t133 >> 8) & 255); $__astroPHP_M[$t132 + 2] = chr(($t133 >> 16) & 255); $__astroPHP_M[$t132 + 3] = chr(($t133 >> 24) & 255);
do {
$t134 = ($l4 !== 4294967295);
if ($t134) { break 1; }
$t135 = $l3 + 4; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$t136 = unpack('V', $__astroPHP_M, $t135)[1];
if ($t136) { break 1; }
$t137 = $l3; $t138 = 4294967295; if ($t137 < 0 || $t137 + 8 > $__astroPHP_N) __oob($t137);
__st64($__astroPHP_M, $t137, $t138);
} while (false);
C984::f984($l3);
$l4 = 1;
} while (false);
$t139 = $l3 + 8; if ($t139 < 0 || $t139 + 4 > $__astroPHP_N) __oob($t139);
$t140 = $l0 + 8; $t141 = unpack('V', $__astroPHP_M, $t139)[1]; if ($t140 < 0 || $t140 + 4 > $__astroPHP_N) __oob($t140);
$__astroPHP_M[$t140] = chr($t141 & 255); $__astroPHP_M[$t140 + 1] = chr(($t141 >> 8) & 255); $__astroPHP_M[$t140 + 2] = chr(($t141 >> 16) & 255); $__astroPHP_M[$t140 + 3] = chr(($t141 >> 24) & 255);
$t142 = $l3; if ($t142 < 0 || $t142 + 8 > $__astroPHP_N) __oob($t142);
$t143 = $l0; $t144 = unpack('P', $__astroPHP_M, $t142)[1]; if ($t143 < 0 || $t143 + 8 > $__astroPHP_N) __oob($t143);
__st64($__astroPHP_M, $t143, $t144);
$t145 = $l0 + 12; $t146 = $l4; if ($t145 < 0 || $t145 + 1 > $__astroPHP_N) __oob($t145);
$__astroPHP_M[$t145] = chr($t146 & 255);
break 6;
} while (false);
$t147 = $l2 + 8; if ($t147 < 0 || $t147 + 4 > $__astroPHP_N) __oob($t147);
$t148 = $l0 + 8; $t149 = unpack('V', $__astroPHP_M, $t147)[1]; if ($t148 < 0 || $t148 + 4 > $__astroPHP_N) __oob($t148);
$__astroPHP_M[$t148] = chr($t149 & 255); $__astroPHP_M[$t148 + 1] = chr(($t149 >> 8) & 255); $__astroPHP_M[$t148 + 2] = chr(($t149 >> 16) & 255); $__astroPHP_M[$t148 + 3] = chr(($t149 >> 24) & 255);
$t150 = $l2; if ($t150 < 0 || $t150 + 8 > $__astroPHP_N) __oob($t150);
$t151 = $l0; $t152 = unpack('P', $__astroPHP_M, $t150)[1]; if ($t151 < 0 || $t151 + 8 > $__astroPHP_N) __oob($t151);
__st64($__astroPHP_M, $t151, $t152);
$t153 = $l0 + 12; $t154 = (2 - $l4) & 0xFFFFFFFF; if ($t153 < 0 || $t153 + 1 > $__astroPHP_N) __oob($t153);
$__astroPHP_M[$t153] = chr($t154 & 255);
$t155 = $l2 + 13; if ($t155 < 0 || $t155 + 2 > $__astroPHP_N) __oob($t155);
$t156 = $l0 + 13; $t157 = (ord($__astroPHP_M[$t155]) | (ord($__astroPHP_M[$t155 + 1]) << 8)); if ($t156 < 0 || $t156 + 2 > $__astroPHP_N) __oob($t156);
$__astroPHP_M[$t156] = chr($t157 & 255); $__astroPHP_M[$t156 + 1] = chr(($t157 >> 8) & 255);
$t158 = $l2 + 15; if ($t158 < 0 || $t158 + 1 > $__astroPHP_N) __oob($t158);
$t159 = $l0 + 15; $t160 = ord($__astroPHP_M[$t158]); if ($t159 < 0 || $t159 + 1 > $__astroPHP_N) __oob($t159);
$__astroPHP_M[$t159] = chr($t160 & 255);
break 5;
} while (false);
$l8 = $l4;
} while (false);
$l1 = $l1;
$l7 = $l9;
} while (false);
$t161 = $l0 + 8; $t162 = $l8; if ($t161 < 0 || $t161 + 4 > $__astroPHP_N) __oob($t161);
$__astroPHP_M[$t161] = chr($t162 & 255); $__astroPHP_M[$t161 + 1] = chr(($t162 >> 8) & 255); $__astroPHP_M[$t161 + 2] = chr(($t162 >> 16) & 255); $__astroPHP_M[$t161 + 3] = chr(($t162 >> 24) & 255);
$t163 = $l0 + 4; $t164 = $l1; if ($t163 < 0 || $t163 + 4 > $__astroPHP_N) __oob($t163);
$__astroPHP_M[$t163] = chr($t164 & 255); $__astroPHP_M[$t163 + 1] = chr(($t164 >> 8) & 255); $__astroPHP_M[$t163 + 2] = chr(($t164 >> 16) & 255); $__astroPHP_M[$t163 + 3] = chr(($t164 >> 24) & 255);
$t165 = $l0; $t166 = $l7; if ($t165 < 0 || $t165 + 4 > $__astroPHP_N) __oob($t165);
$__astroPHP_M[$t165] = chr($t166 & 255); $__astroPHP_M[$t165 + 1] = chr(($t166 >> 8) & 255); $__astroPHP_M[$t165 + 2] = chr(($t166 >> 16) & 255); $__astroPHP_M[$t165 + 3] = chr(($t166 >> 24) & 255);
$t167 = $l0 + 12; $t168 = $l5; if ($t167 < 0 || $t167 + 1 > $__astroPHP_N) __oob($t167);
$__astroPHP_M[$t167] = chr($t168 & 255);
} while (false);
$t169 = $l2; if ($t169 < 0 || $t169 + 4 > $__astroPHP_N) __oob($t169);
$l4 = unpack('V', $__astroPHP_M, $t169)[1];
$t170 = ($l4 === 4294967295);
if ($t170) { break 1; }
$t171 = ($l4 === 0);
if ($t171) { break 1; }
$t172 = $l2 + 4; if ($t172 < 0 || $t172 + 4 > $__astroPHP_N) __oob($t172);
C84::f84(unpack('V', $__astroPHP_M, $t172)[1], ($l4 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
