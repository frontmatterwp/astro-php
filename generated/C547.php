<?php
namespace AstroPHP\Internal\Generated;
final class C547 {
public static function f547($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l12 = unpack('P', $__astroPHP_M, $t0)[1];
$l3 = ((__shru64($l12, 32)) & 0xFFFFFFFF);
$t1 = $l1 + 207; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l4 = ord($__astroPHP_M[$t1]);
$l5 = ($l12 & 0xFFFFFFFF);
do {
$t2 = $l1 + 296; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$t3 = (((((unpack('V', $__astroPHP_M, $t2)[1]) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t3) { break 1; }
$t4 = $l1 + 298; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = (((ord($__astroPHP_M[$t4])) & 1) === 0);
if ($t5) { break 1; }
C150::f150($l1, $l5, $l3);
} while (false);
$t6 = $l1 + 292; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = $l1 + 548; $t8 = unpack('V', $__astroPHP_M, $t6)[1]; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$__astroPHP_M[$t7] = chr($t8 & 255); $__astroPHP_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroPHP_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroPHP_M[$t7 + 3] = chr(($t8 >> 24) & 255);
C151::f151(($l2 + 16) & 0xFFFFFFFF, $l1);
$t9 = $l2 + 16; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$l12 = unpack('P', $__astroPHP_M, $t9)[1];
$t10 = $l2 + 24; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
$t11 = $l1 + 296; $t12 = unpack('P', $__astroPHP_M, $t10)[1]; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
__st64($__astroPHP_M, $t11, $t12);
$t13 = $l1 + 288; $t14 = $l12; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$t15 = $l1 + 553; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$l6 = ord($__astroPHP_M[$t15]);
$t16 = $l1 + 553; $t17 = ($l6 & 238) | 1; if ($t16 < 0 || $t16 + 1 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255);
C176::f176(($l2 + 16) & 0xFFFFFFFF, $l1, 133, 100, $l5, $l3);
$t18 = $l1 + 553; $t19 = $l6; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$__astroPHP_M[$t18] = chr($t19 & 255);
do {
do {
do {
$t20 = $l2 + 32; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = ((unpack('V', $__astroPHP_M, $t20)[1]) !== 1);
if ($t21) { break 1; }
$t22 = $l2 + 36; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = $l1 + 548; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = C200::f200(1080283, 25, unpack('V', $__astroPHP_M, $t22)[1], unpack('V', $__astroPHP_M, $t23)[1]);
C144::f144($l1, $t24);
$t25 = $l1 + 544; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
C1621::f1621($l2, unpack('V', $__astroPHP_M, $t25)[1]);
$t26 = $l2; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$l1 = ord($__astroPHP_M[$t26]);
$t27 = $l2 + 4; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l3 = unpack('V', $__astroPHP_M, $t27)[1];
break 2;
} while (false);
do {
do {
$t28 = $l2 + 20; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l6 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = ($l6 === 0);
if ($t29) { break 1; }
$t30 = $l2 + 16; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l7 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = $l2 + 24; if ($t31 < 0 || $t31 + 8 > $__astroPHP_N) __oob($t31);
$l13 = unpack('P', $__astroPHP_M, $t31)[1];
$t32 = $l1 + 548; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l8 = unpack('V', $__astroPHP_M, $t32)[1];
do {
$t33 = $l1 + 296; if ($t33 < 0 || $t33 + 1 > $__astroPHP_N) __oob($t33);
$t34 = ((ord($__astroPHP_M[$t33])) === 133);
if ($t34) { break 1; }
C149::f149($l1, 133);
} while (false);
$t35 = $l1 + 292; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = $l1 + 548; $t37 = unpack('V', $__astroPHP_M, $t35)[1]; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
C151::f151(($l2 + 16) & 0xFFFFFFFF, $l1);
$t38 = $l2 + 16; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
$l14 = unpack('P', $__astroPHP_M, $t38)[1];
$t39 = $l2 + 24; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
$t40 = $l1 + 296; $t41 = unpack('P', $__astroPHP_M, $t39)[1]; if ($t40 < 0 || $t40 + 8 > $__astroPHP_N) __oob($t40);
__st64($__astroPHP_M, $t40, $t41);
$t42 = $l1 + 288; $t43 = $l14; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
__st64($__astroPHP_M, $t42, $t43);
do {
do {
$t44 = ($l6 !== 1);
if ($t44) { break 1; }
$t45 = $l7; if ($t45 < 0 || $t45 + 1 > $__astroPHP_N) __oob($t45);
$l6 = ord($__astroPHP_M[$t45]);
$t46 = $l7 + 4; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l3 = unpack('V', $__astroPHP_M, $t46)[1];
break 2;
} while (false);
do {
do {
$t47 = $l1 + 544; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l9 = unpack('V', $__astroPHP_M, $t47)[1];
$t48 = $l9 + 8; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l10 = unpack('V', $__astroPHP_M, $t48)[1];
$t49 = $l10 + 16; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l11 = unpack('V', $__astroPHP_M, $t49)[1];
$t50 = ($l11 >= 28);
if ($t50) { break 1; }
$l3 = 0;
break 2;
} while (false);
$l3 = 0;
$l11 = (($l11 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t51 = $l10; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$t52 = ($l11 < (unpack('V', $__astroPHP_M, $t51)[1]));
if ($t52) { break 1; }
$t53 = $l10 + 16; $t54 = $l11; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$l3 = $l11;
} while (false);
$l10 = $l3;
$l3 = $l10;
do {
$t55 = $l10;
if ($t55) { break 1; }
$t56 = C1786::f1786($l9, 4, 28);
$l3 = $t56;
} while (false);
$l3 = $l3;
$t57 = ($l3 === 0);
if ($t57) { break 5; }
$t58 = $l3 + 24; $t59 = 4294967295; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l3 + 16; $t61 = $l13; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
__st64($__astroPHP_M, $t60, $t61);
$t62 = $l3 + 12; $t63 = $l6; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l3 + 8; $t65 = $l7; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l3 + 4; $t67 = $l8; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l3; $t69 = ($l12 & 0xFFFFFFFF); if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$l6 = 25;
$l3 = $l3;
} while (false);
$l3 = $l3;
do {
do {
$l6 = $l6;
$t70 = (($l6 & 255) + 4294967285) & 0xFFFFFFFF;
if ($t70 === 0) { break 1; } elseif ($t70 === 1) { break 4; } elseif ($t70 === 2) { break 4; } elseif ($t70 === 3) { break 4; } elseif ($t70 === 4) { break 4; } elseif ($t70 === 5) { break 4; } elseif ($t70 === 6) { break 4; } elseif ($t70 === 7) { break 4; } elseif ($t70 === 8) { break 2; } else { break 4; }
} while (false);
$t71 = $l3 + 35; $t72 = 1; if ($t71 < 0 || $t71 + 1 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255);
$t73 = (($l4 & 1) === 0);
if ($t73) { break 3; }
$t74 = $l3 + 34; $t75 = 1; if ($t74 < 0 || $t74 + 1 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255);
break 3;
} while (false);
$t76 = $l3 + 69; $t77 = 1; if ($t76 < 0 || $t76 + 1 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255);
$t78 = (($l4 & 1) === 0);
if ($t78) { break 2; }
$t79 = $l3 + 68; $t80 = 1; if ($t79 < 0 || $t79 + 1 > $__astroPHP_N) __oob($t79);
$__astroPHP_M[$t79] = chr($t80 & 255);
break 2;
} while (false);
C483::f483($l1, 133);
$t81 = $l1 + 548; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$t82 = C579::f579($l5, unpack('V', $__astroPHP_M, $t81)[1]);
C144::f144($l1, $t82);
$t83 = $l1 + 544; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
C1621::f1621(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t83)[1]);
$t84 = $l2 + 8; if ($t84 < 0 || $t84 + 1 > $__astroPHP_N) __oob($t84);
$l1 = ord($__astroPHP_M[$t84]);
$t85 = $l2 + 12; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$l3 = unpack('V', $__astroPHP_M, $t85)[1];
break 2;
} while (false);
do {
do {
$t86 = $l1 + 358; if ($t86 < 0 || $t86 + 1 > $__astroPHP_N) __oob($t86);
$t87 = ord($__astroPHP_M[$t86]);
if ($t87) { break 1; }
$l3 = $l3;
$l1 = $l6;
break 2;
} while (false);
$t88 = $l1 + 548; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$l4 = unpack('V', $__astroPHP_M, $t88)[1];
do {
do {
$t89 = $l1 + 544; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$l10 = unpack('V', $__astroPHP_M, $t89)[1];
$t90 = $l10 + 8; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$l7 = unpack('V', $__astroPHP_M, $t90)[1];
$t91 = $l7 + 16; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$l8 = unpack('V', $__astroPHP_M, $t91)[1];
$t92 = ($l8 >= 20);
if ($t92) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l8 = (($l8 + 4294967276) & 0xFFFFFFFF) & 4294967292;
$t93 = $l7; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$t94 = ($l8 < (unpack('V', $__astroPHP_M, $t93)[1]));
if ($t94) { break 1; }
$t95 = $l7 + 16; $t96 = $l8; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255); $__astroPHP_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroPHP_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroPHP_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$l1 = $l8;
} while (false);
$l7 = $l1;
$l1 = $l7;
do {
$t97 = $l7;
if ($t97) { break 1; }
$t98 = C1786::f1786($l10, 4, 20);
$l1 = $t98;
} while (false);
$l1 = $l1;
$t99 = ($l1 === 0);
if ($t99) { break 3; }
$t100 = $l1 + 16; $t101 = 4294967295; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$__astroPHP_M[$t100] = chr($t101 & 255); $__astroPHP_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroPHP_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroPHP_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l1 + 12; $t103 = $l3; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$__astroPHP_M[$t102] = chr($t103 & 255); $__astroPHP_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroPHP_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroPHP_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l1 + 8; $t105 = $l6; if ($t104 < 0 || $t104 + 1 > $__astroPHP_N) __oob($t104);
$__astroPHP_M[$t104] = chr($t105 & 255);
$t106 = $l1 + 4; $t107 = $l4; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$__astroPHP_M[$t106] = chr($t107 & 255); $__astroPHP_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroPHP_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroPHP_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = $l1; $t109 = $l5; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255); $__astroPHP_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroPHP_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroPHP_M[$t108 + 3] = chr(($t109 >> 24) & 255);
$l3 = $l1;
$l1 = 24;
} while (false);
$l1 = $l1;
$l3 = $l3;
} while (false);
$t110 = $l0; $t111 = $l1; if ($t110 < 0 || $t110 + 1 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255);
$t112 = $l0 + 4; $t113 = $l3; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255); $__astroPHP_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroPHP_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroPHP_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 48) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
