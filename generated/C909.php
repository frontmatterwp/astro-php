<?php
namespace AstroPHP\Internal\Generated;
final class C909 {
public static function f909($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l10 = unpack('P', $__astroPHP_M, $t0)[1];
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
$t1 = $l1 + 308; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = unpack('V', $__astroPHP_M, $t1)[1];
$t2 = $l1 + 288; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
$l4 = ((__shru64((unpack('P', $__astroPHP_M, $t2)[1]), 32)) & 0xFFFFFFFF);
$t3 = ($l3 <= $l4);
if ($t3) { break 1; }
$t4 = $l1 + 304; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l5 = unpack('V', $__astroPHP_M, $t4)[1];
$l6 = $l4;
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
$l7 = $l6;
$l8 = ($l5 + $l7) & 0xFFFFFFFF;
$t5 = $l8; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$l6 = ((ord($__astroPHP_M[$t5])) + 4294967287) & 0xFFFFFFFF;
$t6 = ($l6 > 23);
if ($t6) { break 1; }
$t7 = ((1 << ($l6 & 31)) & 0xFFFFFFFF) & 8388627;
if ($t7) { break 2; }
} while (false);
$t8 = $l8; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$l3 = ord($__astroPHP_M[$t8]);
$l6 = ($l3 + 4294967262) & 0xFFFFFFFF;
$t9 = ($l6 <= 28);
if ($t9) { break 3; }
break 4;
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l6 = $l7;
$t10 = ($l3 !== $l7);
if ($t10) { continue 1; }
break 4;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t11 = ((1 << ($l6 & 31)) & 0xFFFFFFFF) & 335544353;
if ($t11) { break 2; }
} while (false);
do {
$l6 = ($l3 + 4294967200) & 0xFFFFFFFF;
$t12 = ($l6 > 29);
if ($t12) { break 1; }
$t13 = ((1 << ($l6 & 31)) & 0xFFFFFFFF) & 671088641;
if ($t13) { break 2; }
} while (false);
$t14 = $l1 + 548; $t15 = $l4; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l1 + 48; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = $l1 + 56; $t18 = ((unpack('V', $__astroPHP_M, $t16)[1]) + $l7) & 0xFFFFFFFF; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
C479::f479(($l2 + 32) & 0xFFFFFFFF, $l1);
$t19 = $l2 + 32; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$l10 = unpack('P', $__astroPHP_M, $t19)[1];
$t20 = $l2 + 40; if ($t20 < 0 || $t20 + 8 > $__astroPHP_N) __oob($t20);
$t21 = $l1 + 296; $t22 = unpack('P', $__astroPHP_M, $t20)[1]; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
__st64($__astroPHP_M, $t21, $t22);
$t23 = $l1 + 288; $t24 = $l10; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
__st64($__astroPHP_M, $t23, $t24);
$l3 = ($l10 & 0xFFFFFFFF);
$l5 = ((__shru64($l10, 32)) & 0xFFFFFFFF);
$t25 = $l1 + 304; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = $l1 + 308; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
C1741::f1741($l2, $l3, $l5, unpack('V', $__astroPHP_M, $t25)[1], unpack('V', $__astroPHP_M, $t26)[1]);
$t27 = $l2 + 4; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l8 = unpack('V', $__astroPHP_M, $t27)[1];
$t28 = $l2; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l4 = unpack('V', $__astroPHP_M, $t28)[1];
do {
$t29 = $l1 + 296; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
$t30 = (((((((unpack('P', $__astroPHP_M, $t29)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t30) { break 1; }
$t31 = $l1 + 298; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$t32 = (((ord($__astroPHP_M[$t31])) & 1) === 0);
if ($t32) { break 1; }
$t33 = $l1 + 288; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
$l10 = unpack('P', $__astroPHP_M, $t33)[1];
C150::f150($l1, ($l10 & 0xFFFFFFFF), ((__shru64($l10, 32)) & 0xFFFFFFFF));
} while (false);
$t34 = $l1 + 292; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = $l1 + 548; $t36 = unpack('V', $__astroPHP_M, $t34)[1]; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
C151::f151(($l2 + 32) & 0xFFFFFFFF, $l1);
$t37 = $l2 + 32; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
$l10 = unpack('P', $__astroPHP_M, $t37)[1];
$t38 = $l2 + 40; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
$t39 = $l1 + 296; $t40 = unpack('P', $__astroPHP_M, $t38)[1]; if ($t39 < 0 || $t39 + 8 > $__astroPHP_N) __oob($t39);
__st64($__astroPHP_M, $t39, $t40);
$t41 = $l1 + 288; $t42 = $l10; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
__st64($__astroPHP_M, $t41, $t42);
$t43 = $l1 + 544; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l9 = unpack('V', $__astroPHP_M, $t43)[1];
$t44 = $l9 + 8; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l7 = unpack('V', $__astroPHP_M, $t44)[1];
$t45 = $l7 + 16; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l1 = unpack('V', $__astroPHP_M, $t45)[1];
$t46 = ($l1 >= 32);
if ($t46) { break 2; }
$l6 = 0;
break 3;
} while (false);
$t47 = $l1 + 220; $t48 = 1; if ($t47 < 0 || $t47 + 1 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255);
do {
$t49 = (((($l10 & 0xFFFFFFFF)) & 255) === 103);
if ($t49) { break 1; }
C149::f149($l1, 103);
} while (false);
$t50 = $l1 + 292; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$t51 = $l1 + 548; $t52 = unpack('V', $__astroPHP_M, $t50)[1]; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroPHP_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroPHP_M[$t51 + 3] = chr(($t52 >> 24) & 255);
C151::f151(($l2 + 32) & 0xFFFFFFFF, $l1);
$t53 = $l2 + 32; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
$l10 = unpack('P', $__astroPHP_M, $t53)[1];
$t54 = $l2 + 40; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
$l11 = unpack('P', $__astroPHP_M, $t54)[1];
$t55 = $l1 + 296; $t56 = $l11; if ($t55 < 0 || $t55 + 8 > $__astroPHP_N) __oob($t55);
__st64($__astroPHP_M, $t55, $t56);
$t57 = $l1 + 288; $t58 = $l10; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
__st64($__astroPHP_M, $t57, $t58);
$t59 = $l1 + 220; $t60 = 0; if ($t59 < 0 || $t59 + 1 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255);
do {
$l7 = ($l11 & 0xFFFFFFFF);
$l6 = $l7 & 255;
$t61 = ($l6 + 4294967136) & 0xFFFFFFFF;
if ($t61 === 0) { break 5; } elseif ($t61 === 1) { break 4; } elseif ($t61 === 2) { break 7; } elseif ($t61 === 3) { break 7; } else { break 1; }
} while (false);
$t62 = ($l6 + 4294967189) & 0xFFFFFFFF;
if ($t62 === 0) { break 4; } elseif ($t62 === 1) { break 3; } elseif ($t62 === 2) { break 5; } else { break 3; }
} while (false);
$l6 = 0;
$l1 = (($l1 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t63 = $l7; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$t64 = ($l1 < (unpack('V', $__astroPHP_M, $t63)[1]));
if ($t64) { break 1; }
$t65 = $l7 + 16; $t66 = $l1; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$l6 = $l1;
} while (false);
$l7 = $l6;
$l6 = $l7;
do {
$t67 = $l7;
if ($t67) { break 1; }
$t68 = C1786::f1786($l9, 4, 32);
$l6 = $t68;
} while (false);
$l7 = $l6;
$t69 = ($l7 === 0);
if ($t69) { break 9; }
$t70 = $l7 + 28; $t71 = 0; if ($t70 < 0 || $t70 + 1 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255);
$t72 = $l7 + 24; $t73 = 4294967295; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l7 + 16; $t75 = 0; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255); $__astroPHP_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroPHP_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroPHP_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l7 + 12; $t77 = $l8; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255); $__astroPHP_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroPHP_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroPHP_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l7 + 8; $t79 = $l4; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255); $__astroPHP_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroPHP_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroPHP_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l7 + 4; $t81 = $l5; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255); $__astroPHP_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroPHP_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroPHP_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l7; $t83 = $l3; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255); $__astroPHP_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroPHP_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroPHP_M[$t82 + 3] = chr(($t83 >> 24) & 255);
$l6 = 0;
$l7 = $l7;
break 8;
} while (false);
$t84 = $l1 + 308; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$l6 = ($l10 & 0xFFFFFFFF);
$t85 = ((unpack('V', $__astroPHP_M, $t84)[1]) <= $l6);
if ($t85) { break 6; }
$t86 = $l1 + 304; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$t87 = (((unpack('V', $__astroPHP_M, $t86)[1]) + $l6) & 0xFFFFFFFF); if ($t87 < 0 || $t87 + 1 > $__astroPHP_N) __oob($t87);
$l7 = ord($__astroPHP_M[$t87]);
$l3 = ($l7 + 4294967249) & 0xFFFFFFFF;
$t88 = ($l3 <= 15);
if ($t88) { break 4; }
break 5;
} while (false);
C883::f883(($l2 + 24) & 0xFFFFFFFF, $l1);
$t89 = $l2 + 24; if ($t89 < 0 || $t89 + 1 > $__astroPHP_N) __oob($t89);
$l6 = ord($__astroPHP_M[$t89]);
$t90 = $l2 + 28; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$l7 = unpack('V', $__astroPHP_M, $t90)[1];
break 6;
} while (false);
$l3 = ($l10 & 0xFFFFFFFF);
do {
$t91 = (((($l7 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t91) { break 1; }
$t92 = $l1 + 298; if ($t92 < 0 || $t92 + 1 > $__astroPHP_N) __oob($t92);
$t93 = (((ord($__astroPHP_M[$t92])) & 1) === 0);
if ($t93) { break 1; }
C150::f150($l1, $l3, ((__shru64($l10, 32)) & 0xFFFFFFFF));
} while (false);
$t94 = $l1 + 292; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$t95 = $l1 + 548; $t96 = unpack('V', $__astroPHP_M, $t94)[1]; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255); $__astroPHP_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroPHP_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroPHP_M[$t95 + 3] = chr(($t96 >> 24) & 255);
C151::f151(($l2 + 32) & 0xFFFFFFFF, $l1);
$t97 = $l2 + 32; if ($t97 < 0 || $t97 + 8 > $__astroPHP_N) __oob($t97);
$l10 = unpack('P', $__astroPHP_M, $t97)[1];
$t98 = $l2 + 40; if ($t98 < 0 || $t98 + 8 > $__astroPHP_N) __oob($t98);
$t99 = $l1 + 296; $t100 = unpack('P', $__astroPHP_M, $t98)[1]; if ($t99 < 0 || $t99 + 8 > $__astroPHP_N) __oob($t99);
__st64($__astroPHP_M, $t99, $t100);
$t101 = $l1 + 288; $t102 = $l10; if ($t101 < 0 || $t101 + 8 > $__astroPHP_N) __oob($t101);
__st64($__astroPHP_M, $t101, $t102);
$l6 = 1;
$t103 = C456::f456($l1, $l3, 0);
$l7 = $t103;
break 5;
} while (false);
C517::f517(($l2 + 32) & 0xFFFFFFFF, $l1, 0);
do {
do {
$t104 = $l1 + 544; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$l5 = unpack('V', $__astroPHP_M, $t104)[1];
$t105 = $l5 + 8; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$l7 = unpack('V', $__astroPHP_M, $t105)[1];
$t106 = $l7 + 16; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$l3 = unpack('V', $__astroPHP_M, $t106)[1];
$t107 = ($l3 >= 44);
if ($t107) { break 1; }
$l6 = 0;
break 2;
} while (false);
$l6 = 0;
$l3 = (($l3 + 4294967252) & 0xFFFFFFFF) & 4294967292;
$t108 = $l7; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$t109 = ($l3 < (unpack('V', $__astroPHP_M, $t108)[1]));
if ($t109) { break 1; }
$t110 = $l7 + 16; $t111 = $l3; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255); $__astroPHP_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroPHP_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroPHP_M[$t110 + 3] = chr(($t111 >> 24) & 255);
$l6 = $l3;
} while (false);
$l7 = $l6;
$l6 = $l7;
do {
$t112 = $l7;
if ($t112) { break 1; }
$t113 = C1786::f1786($l5, 4, 44);
$l6 = $t113;
} while (false);
$l6 = $l6;
$t114 = ($l6 === 0);
if ($t114) { break 5; }
$t115 = $l2 + 72; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$t116 = $l6 + 40; $t117 = unpack('V', $__astroPHP_M, $t115)[1]; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$__astroPHP_M[$t116] = chr($t117 & 255); $__astroPHP_M[$t116 + 1] = chr(($t117 >> 8) & 255); $__astroPHP_M[$t116 + 2] = chr(($t117 >> 16) & 255); $__astroPHP_M[$t116 + 3] = chr(($t117 >> 24) & 255);
$t118 = $l2 + 64; if ($t118 < 0 || $t118 + 8 > $__astroPHP_N) __oob($t118);
$t119 = $l6 + 32; $t120 = unpack('P', $__astroPHP_M, $t118)[1]; if ($t119 < 0 || $t119 + 8 > $__astroPHP_N) __oob($t119);
__st64($__astroPHP_M, $t119, $t120);
$t121 = $l2 + 56; if ($t121 < 0 || $t121 + 8 > $__astroPHP_N) __oob($t121);
$t122 = $l6 + 24; $t123 = unpack('P', $__astroPHP_M, $t121)[1]; if ($t122 < 0 || $t122 + 8 > $__astroPHP_N) __oob($t122);
__st64($__astroPHP_M, $t122, $t123);
$t124 = $l2 + 48; if ($t124 < 0 || $t124 + 8 > $__astroPHP_N) __oob($t124);
$t125 = $l6 + 16; $t126 = unpack('P', $__astroPHP_M, $t124)[1]; if ($t125 < 0 || $t125 + 8 > $__astroPHP_N) __oob($t125);
__st64($__astroPHP_M, $t125, $t126);
$t127 = $l2 + 40; if ($t127 < 0 || $t127 + 8 > $__astroPHP_N) __oob($t127);
$t128 = $l6 + 8; $t129 = unpack('P', $__astroPHP_M, $t127)[1]; if ($t128 < 0 || $t128 + 8 > $__astroPHP_N) __oob($t128);
__st64($__astroPHP_M, $t128, $t129);
$t130 = $l2 + 32; if ($t130 < 0 || $t130 + 8 > $__astroPHP_N) __oob($t130);
$t131 = $l6; $t132 = unpack('P', $__astroPHP_M, $t130)[1]; if ($t131 < 0 || $t131 + 8 > $__astroPHP_N) __oob($t131);
__st64($__astroPHP_M, $t131, $t132);
$t133 = $l1 + 548; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$l3 = unpack('V', $__astroPHP_M, $t133)[1];
do {
do {
$t134 = $l1 + 544; if ($t134 < 0 || $t134 + 4 > $__astroPHP_N) __oob($t134);
$l8 = unpack('V', $__astroPHP_M, $t134)[1];
$t135 = $l8 + 8; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$l1 = unpack('V', $__astroPHP_M, $t135)[1];
$t136 = $l1 + 16; if ($t136 < 0 || $t136 + 4 > $__astroPHP_N) __oob($t136);
$l5 = unpack('V', $__astroPHP_M, $t136)[1];
$t137 = ($l5 >= 28);
if ($t137) { break 1; }
$l7 = 0;
break 2;
} while (false);
$l7 = 0;
$l5 = (($l5 + 4294967268) & 0xFFFFFFFF) & 4294967292;
$t138 = $l1; if ($t138 < 0 || $t138 + 4 > $__astroPHP_N) __oob($t138);
$t139 = ($l5 < (unpack('V', $__astroPHP_M, $t138)[1]));
if ($t139) { break 1; }
$t140 = $l1 + 16; $t141 = $l5; if ($t140 < 0 || $t140 + 4 > $__astroPHP_N) __oob($t140);
$__astroPHP_M[$t140] = chr($t141 & 255); $__astroPHP_M[$t140 + 1] = chr(($t141 >> 8) & 255); $__astroPHP_M[$t140 + 2] = chr(($t141 >> 16) & 255); $__astroPHP_M[$t140 + 3] = chr(($t141 >> 24) & 255);
$l7 = $l5;
} while (false);
$l1 = $l7;
$l7 = $l1;
do {
$t142 = $l1;
if ($t142) { break 1; }
$t143 = C1786::f1786($l8, 4, 28);
$l7 = $t143;
} while (false);
$l7 = $l7;
$t144 = ($l7 === 0);
if ($t144) { break 5; }
$t145 = $l7 + 24; $t146 = 4294967295; if ($t145 < 0 || $t145 + 4 > $__astroPHP_N) __oob($t145);
$__astroPHP_M[$t145] = chr($t146 & 255); $__astroPHP_M[$t145 + 1] = chr(($t146 >> 8) & 255); $__astroPHP_M[$t145 + 2] = chr(($t146 >> 16) & 255); $__astroPHP_M[$t145 + 3] = chr(($t146 >> 24) & 255);
$t147 = $l7 + 12; $t148 = $l6; if ($t147 < 0 || $t147 + 4 > $__astroPHP_N) __oob($t147);
$__astroPHP_M[$t147] = chr($t148 & 255); $__astroPHP_M[$t147 + 1] = chr(($t148 >> 8) & 255); $__astroPHP_M[$t147 + 2] = chr(($t148 >> 16) & 255); $__astroPHP_M[$t147 + 3] = chr(($t148 >> 24) & 255);
$t149 = $l7 + 8; $t150 = 6; if ($t149 < 0 || $t149 + 1 > $__astroPHP_N) __oob($t149);
$__astroPHP_M[$t149] = chr($t150 & 255);
$t151 = $l7 + 4; $t152 = $l3; if ($t151 < 0 || $t151 + 4 > $__astroPHP_N) __oob($t151);
$__astroPHP_M[$t151] = chr($t152 & 255); $__astroPHP_M[$t151 + 1] = chr(($t152 >> 8) & 255); $__astroPHP_M[$t151 + 2] = chr(($t152 >> 16) & 255); $__astroPHP_M[$t151 + 3] = chr(($t152 >> 24) & 255);
$t153 = $l7; $t154 = ($l10 & 0xFFFFFFFF); if ($t153 < 0 || $t153 + 4 > $__astroPHP_N) __oob($t153);
$__astroPHP_M[$t153] = chr($t154 & 255); $__astroPHP_M[$t153 + 1] = chr(($t154 >> 8) & 255); $__astroPHP_M[$t153 + 2] = chr(($t154 >> 16) & 255); $__astroPHP_M[$t153 + 3] = chr(($t154 >> 24) & 255);
$l6 = 1;
$l7 = $l7;
break 4;
} while (false);
$t155 = ((1 << ($l3 & 31)) & 0xFFFFFFFF) & 40961;
if ($t155) { break 2; }
} while (false);
$t156 = ($l7 === 125);
if ($t156) { break 1; }
$t157 = $l1 + 48; if ($t157 < 0 || $t157 + 4 > $__astroPHP_N) __oob($t157);
$t158 = $l1 + 56; $t159 = ((unpack('V', $__astroPHP_M, $t157)[1]) + $l6) & 0xFFFFFFFF; if ($t158 < 0 || $t158 + 4 > $__astroPHP_N) __oob($t158);
$__astroPHP_M[$t158] = chr($t159 & 255); $__astroPHP_M[$t158 + 1] = chr(($t159 >> 8) & 255); $__astroPHP_M[$t158 + 2] = chr(($t159 >> 16) & 255); $__astroPHP_M[$t158 + 3] = chr(($t159 >> 24) & 255);
C479::f479(($l2 + 32) & 0xFFFFFFFF, $l1);
$t160 = $l2 + 32; if ($t160 < 0 || $t160 + 8 > $__astroPHP_N) __oob($t160);
$l10 = unpack('P', $__astroPHP_M, $t160)[1];
$t161 = $l2 + 40; if ($t161 < 0 || $t161 + 8 > $__astroPHP_N) __oob($t161);
$t162 = $l1 + 296; $t163 = unpack('P', $__astroPHP_M, $t161)[1]; if ($t162 < 0 || $t162 + 8 > $__astroPHP_N) __oob($t162);
__st64($__astroPHP_M, $t162, $t163);
$t164 = $l1 + 288; $t165 = $l10; if ($t164 < 0 || $t164 + 8 > $__astroPHP_N) __oob($t164);
__st64($__astroPHP_M, $t164, $t165);
$l3 = ($l10 & 0xFFFFFFFF);
$l5 = ((__shru64($l10, 32)) & 0xFFFFFFFF);
$t166 = $l1 + 304; if ($t166 < 0 || $t166 + 4 > $__astroPHP_N) __oob($t166);
$t167 = $l1 + 308; if ($t167 < 0 || $t167 + 4 > $__astroPHP_N) __oob($t167);
C1741::f1741(($l2 + 8) & 0xFFFFFFFF, $l3, $l5, unpack('V', $__astroPHP_M, $t166)[1], unpack('V', $__astroPHP_M, $t167)[1]);
$t168 = $l2 + 12; if ($t168 < 0 || $t168 + 4 > $__astroPHP_N) __oob($t168);
$l8 = unpack('V', $__astroPHP_M, $t168)[1];
$t169 = $l2 + 8; if ($t169 < 0 || $t169 + 4 > $__astroPHP_N) __oob($t169);
$l4 = unpack('V', $__astroPHP_M, $t169)[1];
do {
$t170 = $l1 + 296; if ($t170 < 0 || $t170 + 8 > $__astroPHP_N) __oob($t170);
$t171 = (((((((unpack('P', $__astroPHP_M, $t170)[1]) & 0xFFFFFFFF)) + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t171) { break 1; }
$t172 = $l1 + 298; if ($t172 < 0 || $t172 + 1 > $__astroPHP_N) __oob($t172);
$t173 = (((ord($__astroPHP_M[$t172])) & 1) === 0);
if ($t173) { break 1; }
$t174 = $l1 + 288; if ($t174 < 0 || $t174 + 8 > $__astroPHP_N) __oob($t174);
$l10 = unpack('P', $__astroPHP_M, $t174)[1];
C150::f150($l1, ($l10 & 0xFFFFFFFF), ((__shru64($l10, 32)) & 0xFFFFFFFF));
} while (false);
$t175 = $l1 + 292; if ($t175 < 0 || $t175 + 4 > $__astroPHP_N) __oob($t175);
$t176 = $l1 + 548; $t177 = unpack('V', $__astroPHP_M, $t175)[1]; if ($t176 < 0 || $t176 + 4 > $__astroPHP_N) __oob($t176);
$__astroPHP_M[$t176] = chr($t177 & 255); $__astroPHP_M[$t176 + 1] = chr(($t177 >> 8) & 255); $__astroPHP_M[$t176 + 2] = chr(($t177 >> 16) & 255); $__astroPHP_M[$t176 + 3] = chr(($t177 >> 24) & 255);
C151::f151(($l2 + 32) & 0xFFFFFFFF, $l1);
$t178 = $l2 + 32; if ($t178 < 0 || $t178 + 8 > $__astroPHP_N) __oob($t178);
$l10 = unpack('P', $__astroPHP_M, $t178)[1];
$t179 = $l2 + 40; if ($t179 < 0 || $t179 + 8 > $__astroPHP_N) __oob($t179);
$t180 = $l1 + 296; $t181 = unpack('P', $__astroPHP_M, $t179)[1]; if ($t180 < 0 || $t180 + 8 > $__astroPHP_N) __oob($t180);
__st64($__astroPHP_M, $t180, $t181);
$t182 = $l1 + 288; $t183 = $l10; if ($t182 < 0 || $t182 + 8 > $__astroPHP_N) __oob($t182);
__st64($__astroPHP_M, $t182, $t183);
do {
do {
$t184 = $l1 + 544; if ($t184 < 0 || $t184 + 4 > $__astroPHP_N) __oob($t184);
$l9 = unpack('V', $__astroPHP_M, $t184)[1];
$t185 = $l9 + 8; if ($t185 < 0 || $t185 + 4 > $__astroPHP_N) __oob($t185);
$l7 = unpack('V', $__astroPHP_M, $t185)[1];
$t186 = $l7 + 16; if ($t186 < 0 || $t186 + 4 > $__astroPHP_N) __oob($t186);
$l1 = unpack('V', $__astroPHP_M, $t186)[1];
$t187 = ($l1 >= 32);
if ($t187) { break 1; }
$l6 = 0;
break 2;
} while (false);
$l6 = 0;
$l1 = (($l1 + 4294967264) & 0xFFFFFFFF) & 4294967292;
$t188 = $l7; if ($t188 < 0 || $t188 + 4 > $__astroPHP_N) __oob($t188);
$t189 = ($l1 < (unpack('V', $__astroPHP_M, $t188)[1]));
if ($t189) { break 1; }
$t190 = $l7 + 16; $t191 = $l1; if ($t190 < 0 || $t190 + 4 > $__astroPHP_N) __oob($t190);
$__astroPHP_M[$t190] = chr($t191 & 255); $__astroPHP_M[$t190 + 1] = chr(($t191 >> 8) & 255); $__astroPHP_M[$t190 + 2] = chr(($t191 >> 16) & 255); $__astroPHP_M[$t190 + 3] = chr(($t191 >> 24) & 255);
$l6 = $l1;
} while (false);
$l7 = $l6;
$l6 = $l7;
do {
$t192 = $l7;
if ($t192) { break 1; }
$t193 = C1786::f1786($l9, 4, 32);
$l6 = $t193;
} while (false);
$l7 = $l6;
$t194 = ($l7 === 0);
if ($t194) { break 3; }
$t195 = $l7 + 28; $t196 = 0; if ($t195 < 0 || $t195 + 1 > $__astroPHP_N) __oob($t195);
$__astroPHP_M[$t195] = chr($t196 & 255);
$t197 = $l7 + 24; $t198 = 4294967295; if ($t197 < 0 || $t197 + 4 > $__astroPHP_N) __oob($t197);
$__astroPHP_M[$t197] = chr($t198 & 255); $__astroPHP_M[$t197 + 1] = chr(($t198 >> 8) & 255); $__astroPHP_M[$t197 + 2] = chr(($t198 >> 16) & 255); $__astroPHP_M[$t197 + 3] = chr(($t198 >> 24) & 255);
$t199 = $l7 + 16; $t200 = 0; if ($t199 < 0 || $t199 + 4 > $__astroPHP_N) __oob($t199);
$__astroPHP_M[$t199] = chr($t200 & 255); $__astroPHP_M[$t199 + 1] = chr(($t200 >> 8) & 255); $__astroPHP_M[$t199 + 2] = chr(($t200 >> 16) & 255); $__astroPHP_M[$t199 + 3] = chr(($t200 >> 24) & 255);
$t201 = $l7 + 12; $t202 = $l8; if ($t201 < 0 || $t201 + 4 > $__astroPHP_N) __oob($t201);
$__astroPHP_M[$t201] = chr($t202 & 255); $__astroPHP_M[$t201 + 1] = chr(($t202 >> 8) & 255); $__astroPHP_M[$t201 + 2] = chr(($t202 >> 16) & 255); $__astroPHP_M[$t201 + 3] = chr(($t202 >> 24) & 255);
$t203 = $l7 + 8; $t204 = $l4; if ($t203 < 0 || $t203 + 4 > $__astroPHP_N) __oob($t203);
$__astroPHP_M[$t203] = chr($t204 & 255); $__astroPHP_M[$t203 + 1] = chr(($t204 >> 8) & 255); $__astroPHP_M[$t203 + 2] = chr(($t204 >> 16) & 255); $__astroPHP_M[$t203 + 3] = chr(($t204 >> 24) & 255);
$t205 = $l7 + 4; $t206 = $l5; if ($t205 < 0 || $t205 + 4 > $__astroPHP_N) __oob($t205);
$__astroPHP_M[$t205] = chr($t206 & 255); $__astroPHP_M[$t205 + 1] = chr(($t206 >> 8) & 255); $__astroPHP_M[$t205 + 2] = chr(($t206 >> 16) & 255); $__astroPHP_M[$t205 + 3] = chr(($t206 >> 24) & 255);
$t207 = $l7; $t208 = $l3; if ($t207 < 0 || $t207 + 4 > $__astroPHP_N) __oob($t207);
$__astroPHP_M[$t207] = chr($t208 & 255); $__astroPHP_M[$t207 + 1] = chr(($t208 >> 8) & 255); $__astroPHP_M[$t207 + 2] = chr(($t208 >> 16) & 255); $__astroPHP_M[$t207 + 3] = chr(($t208 >> 24) & 255);
$l6 = 0;
$l7 = $l7;
break 2;
} while (false);
C138::f138($l1);
$t209 = $l1 + 544; if ($t209 < 0 || $t209 + 4 > $__astroPHP_N) __oob($t209);
C1609::f1609(($l2 + 16) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t209)[1]);
$t210 = $l2 + 16; if ($t210 < 0 || $t210 + 1 > $__astroPHP_N) __oob($t210);
$l6 = ord($__astroPHP_M[$t210]);
$t211 = $l2 + 20; if ($t211 < 0 || $t211 + 4 > $__astroPHP_N) __oob($t211);
$l7 = unpack('V', $__astroPHP_M, $t211)[1];
} while (false);
$t212 = $l0; $t213 = $l6; if ($t212 < 0 || $t212 + 1 > $__astroPHP_N) __oob($t212);
$__astroPHP_M[$t212] = chr($t213 & 255);
$t214 = $l0 + 4; $t215 = $l7; if ($t214 < 0 || $t214 + 4 > $__astroPHP_N) __oob($t214);
$__astroPHP_M[$t214] = chr($t215 & 255); $__astroPHP_M[$t214 + 1] = chr(($t215 >> 8) & 255); $__astroPHP_M[$t214 + 2] = chr(($t215 >> 16) & 255); $__astroPHP_M[$t214 + 3] = chr(($t215 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 80) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
