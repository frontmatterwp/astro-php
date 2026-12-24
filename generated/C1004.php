<?php
namespace AstroPHP\Internal\Generated;
final class C1004 {
public static function f1004($l0, $l1, $l2) {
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
$t0 = $l2 + 12; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l4 = ord($__astroPHP_M[$t0]);
$t1 = ($l4 !== 1);
if ($t1) { break 1; }
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$t3 = $l0 + 8; $t4 = unpack('P', $__astroPHP_M, $t2)[1]; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
__st64($__astroPHP_M, $t3, $t4);
$t5 = $l1; if ($t5 < 0 || $t5 + 8 > $__astroPHP_N) __oob($t5);
$t6 = $l0; $t7 = unpack('P', $__astroPHP_M, $t5)[1]; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
__st64($__astroPHP_M, $t6, $t7);
break 2;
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
$t8 = $l1 + 12; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$l5 = ord($__astroPHP_M[$t8]);
$t9 = $l5;
if ($t9 === 0) { break 1; } elseif ($t9 === 1) { break 8; } elseif ($t9 === 2) { break 2; } else { break 1; }
} while (false);
$t10 = ($l4 === 0);
if ($t10) { break 2; }
break 3;
} while (false);
$t11 = ($l4 === 0);
if ($t11) { break 2; }
} while (false);
do {
do {
$t12 = $l1; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = ((unpack('V', $__astroPHP_M, $t12)[1]) === 4294967295);
if ($t13) { break 1; }
$t14 = $l1 + 8; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l4 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l1 + 4; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l6 = unpack('V', $__astroPHP_M, $t15)[1];
break 2;
} while (false);
do {
$t16 = $l1 + 4; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = ((unpack('V', $__astroPHP_M, $t16)[1]) === 1);
if ($t17) { break 1; }
$l4 = 0;
$l6 = 4;
break 2;
} while (false);
$l4 = 1;
$l6 = ($l1 + 8) & 0xFFFFFFFF;
} while (false);
$l7 = $l6;
$l6 = $l4;
do {
do {
$t18 = $l2; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = ((unpack('V', $__astroPHP_M, $t18)[1]) === 4294967295);
if ($t19) { break 1; }
$t20 = $l2 + 8; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l4 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l2 + 4; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l8 = unpack('V', $__astroPHP_M, $t21)[1];
break 2;
} while (false);
do {
$t22 = $l2 + 4; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = ((unpack('V', $__astroPHP_M, $t22)[1]) === 1);
if ($t23) { break 1; }
$l4 = 0;
$l8 = 4;
break 2;
} while (false);
$l4 = 1;
$l8 = ($l2 + 8) & 0xFFFFFFFF;
} while (false);
$l9 = $l8;
do {
do {
$l4 = $l4;
$t24 = ($l6 === $l4);
if ($t24) { break 1; }
$l4 = (((int)(($l6 > $l4))) - ((int)(($l6 < $l4)))) & 0xFFFFFFFF;
break 2;
} while (false);
$l4 = ($l9 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l10 = $l4;
$l4 = $l4;
$l6 = ($l7 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
$l10 = $l10;
do {
$l8 = $l6;
$l11 = (int)(($l7 === $l8));
$t25 = ($l11 === 0);
if ($t25) { break 1; }
$l12 = $l10;
break 3;
} while (false);
$l13 = ($l8 + 4294967292) & 0xFFFFFFFF;
$l6 = ($l4 + 4294967292) & 0xFFFFFFFF;
do {
do {
$l12 = (int)(($l9 === $l4));
$t26 = ($l12 === 0);
if ($t26) { break 1; }
$l14 = 1;
$l15 = 0;
break 2;
} while (false);
$t27 = $l13; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l14 = unpack('V', $__astroPHP_M, $t27)[1];
$t28 = $l6; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l15 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = (((int)(($l14 > $l15))) - ((int)(($l14 < $l15)))) & 0xFFFFFFFF;
$l15 = (int)(($l14 === $l15));
$l14 = ($l15) ? 4294967294 : $t29;
$l15 = $l15;
} while (false);
$l16 = ($l12) ? $l10 : $l6;
$l10 = $l16;
$l4 = ($l12) ? $l4 : $l6;
$l6 = ($l11) ? $l8 : $l13;
$l12 = $l16;
$l13 = $l14;
$t30 = $l15;
if ($t30) { continue 1; }
break;
}
} while (false);
$l6 = $l12;
$l4 = $l13;
$t31 = ($l7 !== $l8);
if ($t31) { break 1; }
$l4 = (($l9 !== $l6)) ? 4294967295 : 0;
} while (false);
$t32 = $l4 & 255;
if ($t32 === 0) { break 3; } elseif ($t32 === 1) { break 4; } else { break 2; }
} while (false);
$t33 = $l1 + 8; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = $l3 + 24; $t35 = unpack('V', $__astroPHP_M, $t33)[1]; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l1; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
$t37 = $l3 + 16; $t38 = unpack('P', $__astroPHP_M, $t36)[1]; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
__st64($__astroPHP_M, $t37, $t38);
C983::f983(($l3 + 16) & 0xFFFFFFFF, $l2);
$t39 = $l3 + 24; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$t40 = $l3 + 8; $t41 = unpack('V', $__astroPHP_M, $t39)[1]; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$t42 = $l3 + 16; if ($t42 < 0 || $t42 + 8 > $__astroPHP_N) __oob($t42);
$l17 = unpack('P', $__astroPHP_M, $t42)[1];
$t43 = $l3; $t44 = $l17; if ($t43 < 0 || $t43 + 8 > $__astroPHP_N) __oob($t43);
__st64($__astroPHP_M, $t43, $t44);
$l4 = ($l17 & 0xFFFFFFFF);
do {
do {
$t45 = ($l5 === 1);
if ($t45) { break 1; }
do {
do {
$t46 = ($l4 === 4294967295);
if ($t46) { break 1; }
$t47 = $l3 + 8; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l4 = (int)(((unpack('V', $__astroPHP_M, $t47)[1]) === 0));
break 2;
} while (false);
$t48 = $l3 + 4; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l4 = (unpack('V', $__astroPHP_M, $t48)[1]) ^ 1;
} while (false);
$l4 = ($l4) ? 1 : $l5;
break 2;
} while (false);
$t49 = (($l3 + ((($l4 === 4294967295)) ? 4 : 8)) & 0xFFFFFFFF); $t50 = 0; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
do {
$t51 = ($l4 !== 4294967295);
if ($t51) { break 1; }
$t52 = $l3 + 4; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$t53 = unpack('V', $__astroPHP_M, $t52)[1];
if ($t53) { break 1; }
$t54 = $l3; $t55 = 4294967295; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
__st64($__astroPHP_M, $t54, $t55);
} while (false);
C984::f984($l3);
$l4 = 1;
} while (false);
$t56 = $l3 + 8; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$t57 = $l0 + 8; $t58 = unpack('V', $__astroPHP_M, $t56)[1]; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l3; if ($t59 < 0 || $t59 + 8 > $__astroPHP_N) __oob($t59);
$t60 = $l0; $t61 = unpack('P', $__astroPHP_M, $t59)[1]; if ($t60 < 0 || $t60 + 8 > $__astroPHP_N) __oob($t60);
__st64($__astroPHP_M, $t60, $t61);
$t62 = $l0 + 12; $t63 = $l4; if ($t62 < 0 || $t62 + 1 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255);
break 6;
} while (false);
$l4 = 2;
do {
do {
do {
do {
$t64 = $l5;
if ($t64 === 0) { break 2; } elseif ($t64 === 1) { break 3; } elseif ($t64 === 2) { break 1; } else { break 2; }
} while (false);
$l4 = 0;
} while (false);
$l6 = $l4;
$t65 = $l1 + 8; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$t66 = $l3 + 24; $t67 = unpack('V', $__astroPHP_M, $t65)[1]; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$t68 = $l1; if ($t68 < 0 || $t68 + 8 > $__astroPHP_N) __oob($t68);
$t69 = $l3 + 16; $t70 = unpack('P', $__astroPHP_M, $t68)[1]; if ($t69 < 0 || $t69 + 8 > $__astroPHP_N) __oob($t69);
__st64($__astroPHP_M, $t69, $t70);
C993::f993($l3, $l2, ($l3 + 16) & 0xFFFFFFFF);
do {
do {
$t71 = $l3; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$t72 = ((unpack('V', $__astroPHP_M, $t71)[1]) === 4294967295);
if ($t72) { break 1; }
$t73 = $l3 + 8; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$l4 = (int)(((unpack('V', $__astroPHP_M, $t73)[1]) === 0));
break 2;
} while (false);
$t74 = $l3 + 4; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$l4 = (unpack('V', $__astroPHP_M, $t74)[1]) ^ 1;
} while (false);
$l4 = ($l4) ? 1 : $l6;
break 2;
} while (false);
$t75 = $l1 + 8; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$t76 = $l3 + 24; $t77 = unpack('V', $__astroPHP_M, $t75)[1]; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255); $__astroPHP_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroPHP_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroPHP_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l1; if ($t78 < 0 || $t78 + 8 > $__astroPHP_N) __oob($t78);
$t79 = $l3 + 16; $t80 = unpack('P', $__astroPHP_M, $t78)[1]; if ($t79 < 0 || $t79 + 8 > $__astroPHP_N) __oob($t79);
__st64($__astroPHP_M, $t79, $t80);
C993::f993($l3, $l2, ($l3 + 16) & 0xFFFFFFFF);
$t81 = $l3; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$l4 = (int)(((unpack('V', $__astroPHP_M, $t81)[1]) === 4294967295));
$t82 = (($l3 + (($l4) ? 4 : 8)) & 0xFFFFFFFF); $t83 = 0; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255); $__astroPHP_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroPHP_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroPHP_M[$t82 + 3] = chr(($t83 >> 24) & 255);
do {
$t84 = ($l4 === 0);
if ($t84) { break 1; }
$t85 = $l3 + 4; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$t86 = unpack('V', $__astroPHP_M, $t85)[1];
if ($t86) { break 1; }
$t87 = $l3; $t88 = 4294967295; if ($t87 < 0 || $t87 + 8 > $__astroPHP_N) __oob($t87);
__st64($__astroPHP_M, $t87, $t88);
} while (false);
C984::f984($l3);
$l4 = 1;
} while (false);
$t89 = $l3 + 8; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$t90 = $l0 + 8; $t91 = unpack('V', $__astroPHP_M, $t89)[1]; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$__astroPHP_M[$t90] = chr($t91 & 255); $__astroPHP_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroPHP_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroPHP_M[$t90 + 3] = chr(($t91 >> 24) & 255);
$t92 = $l3; if ($t92 < 0 || $t92 + 8 > $__astroPHP_N) __oob($t92);
$t93 = $l0; $t94 = unpack('P', $__astroPHP_M, $t92)[1]; if ($t93 < 0 || $t93 + 8 > $__astroPHP_N) __oob($t93);
__st64($__astroPHP_M, $t93, $t94);
$t95 = $l0 + 12; $t96 = $l4; if ($t95 < 0 || $t95 + 1 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255);
break 5;
} while (false);
$t97 = 0 + 1105504; if ($t97 < 0 || $t97 + 8 > $__astroPHP_N) __oob($t97);
$t98 = $l0 + 8; $t99 = unpack('P', $__astroPHP_M, $t97)[1]; if ($t98 < 0 || $t98 + 8 > $__astroPHP_N) __oob($t98);
__st64($__astroPHP_M, $t98, $t99);
$t100 = 0 + 1105496; if ($t100 < 0 || $t100 + 8 > $__astroPHP_N) __oob($t100);
$t101 = $l0; $t102 = unpack('P', $__astroPHP_M, $t100)[1]; if ($t101 < 0 || $t101 + 8 > $__astroPHP_N) __oob($t101);
__st64($__astroPHP_M, $t101, $t102);
break 3;
} while (false);
$t103 = $l1 + 8; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$t104 = $l3 + 24; $t105 = unpack('V', $__astroPHP_M, $t103)[1]; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$__astroPHP_M[$t104] = chr($t105 & 255); $__astroPHP_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroPHP_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroPHP_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l1; if ($t106 < 0 || $t106 + 8 > $__astroPHP_N) __oob($t106);
$t107 = $l3 + 16; $t108 = unpack('P', $__astroPHP_M, $t106)[1]; if ($t107 < 0 || $t107 + 8 > $__astroPHP_N) __oob($t107);
__st64($__astroPHP_M, $t107, $t108);
C995::f995(($l3 + 16) & 0xFFFFFFFF, $l2);
$t109 = $l3 + 24; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$t110 = $l3 + 8; $t111 = unpack('V', $__astroPHP_M, $t109)[1]; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255); $__astroPHP_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroPHP_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroPHP_M[$t110 + 3] = chr(($t111 >> 24) & 255);
$t112 = $l3 + 16; if ($t112 < 0 || $t112 + 8 > $__astroPHP_N) __oob($t112);
$l17 = unpack('P', $__astroPHP_M, $t112)[1];
$t113 = $l3; $t114 = $l17; if ($t113 < 0 || $t113 + 8 > $__astroPHP_N) __oob($t113);
__st64($__astroPHP_M, $t113, $t114);
$l4 = ($l17 & 0xFFFFFFFF);
do {
do {
$t115 = ($l5 === 1);
if ($t115) { break 1; }
do {
do {
$t116 = ($l4 === 4294967295);
if ($t116) { break 1; }
$t117 = $l3 + 8; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$l4 = (int)(((unpack('V', $__astroPHP_M, $t117)[1]) === 0));
break 2;
} while (false);
$t118 = $l3 + 4; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$l4 = (unpack('V', $__astroPHP_M, $t118)[1]) ^ 1;
} while (false);
$l4 = ($l4) ? 1 : $l5;
break 2;
} while (false);
$t119 = (($l3 + ((($l4 === 4294967295)) ? 4 : 8)) & 0xFFFFFFFF); $t120 = 0; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$__astroPHP_M[$t119] = chr($t120 & 255); $__astroPHP_M[$t119 + 1] = chr(($t120 >> 8) & 255); $__astroPHP_M[$t119 + 2] = chr(($t120 >> 16) & 255); $__astroPHP_M[$t119 + 3] = chr(($t120 >> 24) & 255);
do {
$t121 = ($l4 !== 4294967295);
if ($t121) { break 1; }
$t122 = $l3 + 4; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$t123 = unpack('V', $__astroPHP_M, $t122)[1];
if ($t123) { break 1; }
$t124 = $l3; $t125 = 4294967295; if ($t124 < 0 || $t124 + 8 > $__astroPHP_N) __oob($t124);
__st64($__astroPHP_M, $t124, $t125);
} while (false);
C984::f984($l3);
$l4 = 1;
} while (false);
$t126 = $l3 + 8; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$t127 = $l0 + 8; $t128 = unpack('V', $__astroPHP_M, $t126)[1]; if ($t127 < 0 || $t127 + 4 > $__astroPHP_N) __oob($t127);
$__astroPHP_M[$t127] = chr($t128 & 255); $__astroPHP_M[$t127 + 1] = chr(($t128 >> 8) & 255); $__astroPHP_M[$t127 + 2] = chr(($t128 >> 16) & 255); $__astroPHP_M[$t127 + 3] = chr(($t128 >> 24) & 255);
$t129 = $l3; if ($t129 < 0 || $t129 + 8 > $__astroPHP_N) __oob($t129);
$t130 = $l0; $t131 = unpack('P', $__astroPHP_M, $t129)[1]; if ($t130 < 0 || $t130 + 8 > $__astroPHP_N) __oob($t130);
__st64($__astroPHP_M, $t130, $t131);
$t132 = $l0 + 12; $t133 = $l4; if ($t132 < 0 || $t132 + 1 > $__astroPHP_N) __oob($t132);
$__astroPHP_M[$t132] = chr($t133 & 255);
break 3;
} while (false);
$t134 = $l2 + 8; if ($t134 < 0 || $t134 + 4 > $__astroPHP_N) __oob($t134);
$l6 = unpack('V', $__astroPHP_M, $t134)[1];
do {
do {
do {
do {
do {
do {
$t135 = $l2; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$t136 = ((unpack('V', $__astroPHP_M, $t135)[1]) === 4294967295);
if ($t136) { break 1; }
$t137 = $l2 + 4; if ($t137 < 0 || $t137 + 4 > $__astroPHP_N) __oob($t137);
$l2 = unpack('V', $__astroPHP_M, $t137)[1];
$l12 = $l6;
$l13 = 4294967295;
do {
do {
$t138 = $l6;
if ($t138 === 0) { break 8; } elseif ($t138 === 1) { break 1; } else { break 2; }
} while (false);
$t139 = $l2; if ($t139 < 0 || $t139 + 4 > $__astroPHP_N) __oob($t139);
$l8 = unpack('V', $__astroPHP_M, $t139)[1];
$l12 = 1;
break 3;
} while (false);
do {
do {
do {
$t140 = $l6;
if ($t140) { break 1; }
$l8 = 4;
$l12 = 0;
break 2;
} while (false);
C87::f87();
do {
$l12 = ($l6 << (2 & 31)) & 0xFFFFFFFF;
$t141 = C83::f83($l12, 4);
$l8 = $t141;
$t142 = $l8;
if ($t142) { break 1; }
$l8 = $l12;
$l12 = 4;
$l13 = 1;
break 3;
} while (false);
$l8 = $l8;
$l12 = $l6;
} while (false);
$l13 = 0;
} while (false);
$l10 = $l12;
$l12 = $l8;
$t143 = $l13;
if ($t143) { break 3; }
do {
$t144 = $l6;
if ($t144) { break 1; }
$l8 = 0;
break 6;
} while (false);
$l8 = ($l6 << (2 & 31)) & 0xFFFFFFFF;
$t145 = ($l8 === 0);
if ($t145) { break 4; }
__copy($__astroPHP_M, $l12, $l2, $l8);
break 4;
} while (false);
$l8 = $l6;
$t146 = $l2 + 4; if ($t146 < 0 || $t146 + 4 > $__astroPHP_N) __oob($t146);
$l12 = unpack('V', $__astroPHP_M, $t146)[1];
} while (false);
$l13 = 4294967295;
break 4;
} while (false);
C1851::f1851($l10, $l12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = $l6;
} while (false);
$l12 = $l12;
$l13 = $l10;
} while (false);
$t147 = $l0 + 8; $t148 = $l8; if ($t147 < 0 || $t147 + 4 > $__astroPHP_N) __oob($t147);
$__astroPHP_M[$t147] = chr($t148 & 255); $__astroPHP_M[$t147 + 1] = chr(($t148 >> 8) & 255); $__astroPHP_M[$t147 + 2] = chr(($t148 >> 16) & 255); $__astroPHP_M[$t147 + 3] = chr(($t148 >> 24) & 255);
$t149 = $l0 + 4; $t150 = $l12; if ($t149 < 0 || $t149 + 4 > $__astroPHP_N) __oob($t149);
$__astroPHP_M[$t149] = chr($t150 & 255); $__astroPHP_M[$t149 + 1] = chr(($t150 >> 8) & 255); $__astroPHP_M[$t149 + 2] = chr(($t150 >> 16) & 255); $__astroPHP_M[$t149 + 3] = chr(($t150 >> 24) & 255);
$t151 = $l0; $t152 = $l13; if ($t151 < 0 || $t151 + 4 > $__astroPHP_N) __oob($t151);
$__astroPHP_M[$t151] = chr($t152 & 255); $__astroPHP_M[$t151 + 1] = chr(($t152 >> 8) & 255); $__astroPHP_M[$t151 + 2] = chr(($t152 >> 16) & 255); $__astroPHP_M[$t151 + 3] = chr(($t152 >> 24) & 255);
$t153 = $l0 + 12; $t154 = (2 - $l4) & 0xFFFFFFFF; if ($t153 < 0 || $t153 + 1 > $__astroPHP_N) __oob($t153);
$__astroPHP_M[$t153] = chr($t154 & 255);
} while (false);
$t155 = $l1; if ($t155 < 0 || $t155 + 4 > $__astroPHP_N) __oob($t155);
$l4 = unpack('V', $__astroPHP_M, $t155)[1];
$t156 = ($l4 === 4294967295);
if ($t156) { break 1; }
$t157 = ($l4 === 0);
if ($t157) { break 1; }
$t158 = $l1 + 4; if ($t158 < 0 || $t158 + 4 > $__astroPHP_N) __oob($t158);
C84::f84(unpack('V', $__astroPHP_M, $t158)[1], ($l4 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
