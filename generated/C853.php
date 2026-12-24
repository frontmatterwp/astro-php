<?php
namespace AstroPHP\Internal\Generated;
final class C853 {
public static function f853($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l7 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l7;
$t0 = $l7 + 3; $t1 = $l4; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255);
$l4 = $l2;
$l3 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = $l3;
$t2 = $l0 + 60; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l9 = unpack('V', $__astroPHP_M, $t2)[1];
$l4 = $l4;
do {
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$l2 = $l4;
$t3 = ($l9 >= $l2);
if ($t3) { break 1; }
do {
$t4 = $l0 + 52; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l10 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = ($l2 === $l10);
if ($t5) { break 1; }
$l4 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
$t6 = (($l2 + $l4) & 0xFFFFFFFF); if ($t6 < 0 || $t6 + 1 > $__astroPHP_N) __oob($t6);
$l3 = ord($__astroPHP_M[$t6]);
$t7 = $l3 + 1097856; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$t8 = ord($__astroPHP_M[$t7]);
if ($t8) { break 2; }
$l3 = ($l4 + 1) & 0xFFFFFFFF;
$l4 = $l3;
$t9 = ((($l2 + $l3) & 0xFFFFFFFF) === $l10);
if ($t9) { break 3; }
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = $l3;
$l4 = $l4;
break 7;
} while (false);
$t10 = $l0 + 56; $t11 = $l10; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l0 + 64; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = $l0 + 48; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = C300::f300(unpack('V', $__astroPHP_M, $t12)[1], ($l10 - (unpack('V', $__astroPHP_M, $t13)[1])) & 0xFFFFFFFF);
$l3 = $t14;
do {
$t15 = $l0 + 160; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l4 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = $l0 + 152; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = ($l4 !== (unpack('V', $__astroPHP_M, $t16)[1]));
if ($t17) { break 1; }
C201::f201(($l0 + 152) & 0xFFFFFFFF);
} while (false);
$t18 = $l0 + 156; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = (((unpack('V', $__astroPHP_M, $t18)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t20 = $l3; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0 + 160; $t22 = ($l4 + 1) & 0xFFFFFFFF; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$l4 = 1;
break 7;
} while (false);
$l11 = ($l2 + 32) & 0xFFFFFFFF;
$l4 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l4;
$l4 = ($l2 + $l3) & 0xFFFFFFFF;
$t23 = $l4; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$l10 = ord($__astroPHP_M[$t23]);
$t24 = $l10 + 1097856; if ($t24 < 0 || $t24 + 1 > $__astroPHP_N) __oob($t24);
$t25 = ord($__astroPHP_M[$t24]);
if ($t25) { break 2; }
$t26 = (($l4 + 1) & 0xFFFFFFFF); if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$l10 = ord($__astroPHP_M[$t26]);
$t27 = $l10 + 1097856; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$t28 = ord($__astroPHP_M[$t27]);
if ($t28) { break 6; }
$t29 = (($l4 + 2) & 0xFFFFFFFF); if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$l10 = ord($__astroPHP_M[$t29]);
$t30 = $l10 + 1097856; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$t31 = ord($__astroPHP_M[$t30]);
if ($t31) { break 5; }
$t32 = (($l4 + 3) & 0xFFFFFFFF); if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$l4 = ord($__astroPHP_M[$t32]);
$t33 = $l4 + 1097856; if ($t33 < 0 || $t33 + 1 > $__astroPHP_N) __oob($t33);
$t34 = ord($__astroPHP_M[$t33]);
if ($t34) { break 4; }
$l3 = ($l3 + 4) & 0xFFFFFFFF;
$l4 = $l3;
$t35 = ($l3 !== 32);
if ($t35) { continue 1; }
break;
}
$l4 = $l11;
continue 2;
} while (false);
break;
}
$l10 = $l10;
$l4 = $l3;
break 4;
} while (false);
$l10 = $l4;
$l4 = ($l3 + 3) & 0xFFFFFFFF;
break 3;
} while (false);
$l10 = $l10;
$l4 = ($l3 + 2) & 0xFFFFFFFF;
break 2;
} while (false);
$l10 = $l10;
$l4 = ($l3 + 1) & 0xFFFFFFFF;
} while (false);
$l4 = ($l2 + $l4) & 0xFFFFFFFF;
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
$l2 = $l10;
$t36 = ($l2 !== 36);
if ($t36) { break 1; }
$l3 = ($l4 + 1) & 0xFFFFFFFF;
$t37 = $l0 + 52; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = ($l3 !== (unpack('V', $__astroPHP_M, $t37)[1]));
if ($t38) { break 2; }
break 13;
} while (false);
do {
$t39 = $l1 + 8; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$t40 = $l1 + 4; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l3 = ($l4 - $l8) & 0xFFFFFFFF;
$t41 = ((((unpack('V', $__astroPHP_M, $t39)[1]) - (unpack('V', $__astroPHP_M, $t40)[1])) & 0xFFFFFFFF) >= $l3);
if ($t41) { break 1; }
C1785::f1785($l1, $l3);
} while (false);
do {
$t42 = ($l3 === 0);
if ($t42) { break 1; }
$t43 = $l1 + 4; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
__copy($__astroPHP_M, unpack('V', $__astroPHP_M, $t43)[1], $l8, $l3);
} while (false);
$t44 = $l1 + 4; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l3 = ((unpack('V', $__astroPHP_M, $t44)[1]) + $l3) & 0xFFFFFFFF;
$t45 = $l1 + 4; $t46 = $l3; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$l10 = ($l4 + 1) & 0xFFFFFFFF;
$t47 = ($l2 + 4294967204) & 0xFFFFFFFF;
if ($t47 === 0) { break 7; } elseif ($t47 === 1) { break 5; } elseif ($t47 === 2) { break 5; } elseif ($t47 === 3) { break 5; } elseif ($t47 === 4) { break 2; } else { break 4; }
} while (false);
$t48 = $l3; if ($t48 < 0 || $t48 + 1 > $__astroPHP_N) __oob($t48);
$t49 = ((ord($__astroPHP_M[$t48])) !== 123);
if ($t49) { break 11; }
do {
$t50 = $l1 + 8; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$t51 = $l1 + 4; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l3 = ($l4 - $l8) & 0xFFFFFFFF;
$t52 = ((((unpack('V', $__astroPHP_M, $t50)[1]) - (unpack('V', $__astroPHP_M, $t51)[1])) & 0xFFFFFFFF) >= $l3);
if ($t52) { break 1; }
C1785::f1785($l1, $l3);
} while (false);
do {
$t53 = ($l3 === 0);
if ($t53) { break 1; }
$t54 = $l1 + 4; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
__copy($__astroPHP_M, unpack('V', $__astroPHP_M, $t54)[1], $l8, $l3);
} while (false);
$t55 = $l1 + 4; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$t56 = $l1 + 4; $t57 = ((unpack('V', $__astroPHP_M, $t55)[1]) + $l3) & 0xFFFFFFFF; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$l4 = ($l4 + 2) & 0xFFFFFFFF;
$l3 = $l5;
break 2;
} while (false);
$l4 = $l10;
$l3 = $l6;
} while (false);
$t58 = $l0 + 56; $t59 = $l4; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l0 + 64; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$t61 = $l1; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$l4 = unpack('V', $__astroPHP_M, $t61)[1];
$t62 = $l7 + 3; if ($t62 < 0 || $t62 + 1 > $__astroPHP_N) __oob($t62);
$t63 = $l1 + 4; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
C851::f851(($l7 + 4) & 0xFFFFFFFF, ($l0 + 16) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t60)[1], (ord($__astroPHP_M[$t62])) ? $l4 : 0, ((unpack('V', $__astroPHP_M, $t63)[1]) - $l4) & 0xFFFFFFFF);
$t64 = (($l0 + 74) & 0xFFFFFFFF); $t65 = 1; if ($t64 < 0 || $t64 + 1 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255);
$l4 = $l3;
break 11;
} while (false);
$t66 = ($l2 === 13);
if ($t66) { break 2; }
} while (false);
do {
$t67 = $l10; if ($t67 < 0 || $t67 + 2 > $__astroPHP_N) __oob($t67);
$l2 = (ord($__astroPHP_M[$t67]) | (ord($__astroPHP_M[$t67 + 1]) << 8));
$t68 = ($l2 !== 48575);
if ($t68) { break 1; }
$t69 = $l0 + 75; if ($t69 < 0 || $t69 + 1 > $__astroPHP_N) __oob($t69);
$t70 = (ord($__astroPHP_M[$t69])) & 1;
if ($t70) { break 4; }
} while (false);
$l10 = $l2 >> (8 & 31);
do {
$t71 = $l1 + 8; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$t72 = ((((unpack('V', $__astroPHP_M, $t71)[1]) - $l3) & 0xFFFFFFFF) > 2);
if ($t72) { break 1; }
C1785::f1785($l1, 3);
} while (false);
$t73 = $l1 + 4; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$l3 = unpack('V', $__astroPHP_M, $t73)[1];
$t74 = $l3 + 2; $t75 = $l10; if ($t74 < 0 || $t74 + 1 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255);
$t76 = $l3 + 1; $t77 = $l2; if ($t76 < 0 || $t76 + 1 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255);
$t78 = $l3; $t79 = 239; if ($t78 < 0 || $t78 + 1 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255);
$l3 = 3;
break 4;
} while (false);
$t80 = $l0 + 52; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$t81 = ($l10 === (unpack('V', $__astroPHP_M, $t80)[1]));
if ($t81) { break 5; }
do {
$t82 = $l10; if ($t82 < 0 || $t82 + 1 > $__astroPHP_N) __oob($t82);
$t83 = ((ord($__astroPHP_M[$t82])) !== 10);
if ($t83) { break 1; }
$l3 = $l10;
$l2 = $l10;
break 8;
} while (false);
do {
$t84 = $l1 + 8; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$t85 = ($l3 !== (unpack('V', $__astroPHP_M, $t84)[1]));
if ($t85) { break 1; }
C1788::f1788($l1);
} while (false);
$t86 = $l1 + 4; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$t87 = (unpack('V', $__astroPHP_M, $t86)[1]); $t88 = 10; if ($t87 < 0 || $t87 + 1 > $__astroPHP_N) __oob($t87);
$__astroPHP_M[$t87] = chr($t88 & 255);
$t89 = $l1 + 4; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$t90 = $l1 + 4; $t91 = ((unpack('V', $__astroPHP_M, $t89)[1]) + 1) & 0xFFFFFFFF; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$__astroPHP_M[$t90] = chr($t91 & 255); $__astroPHP_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroPHP_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroPHP_M[$t90 + 3] = chr(($t91 >> 24) & 255);
break 5;
} while (false);
$t92 = $l0 + 56; $t93 = $l10; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$__astroPHP_M[$t92] = chr($t93 & 255); $__astroPHP_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroPHP_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroPHP_M[$t92 + 3] = chr(($t93 >> 24) & 255);
C302::f302($l0, $l1, 1, ($l7 + 3) & 0xFFFFFFFF);
$t94 = $l0 + 56; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$l4 = unpack('V', $__astroPHP_M, $t94)[1];
$t95 = (__s32((($l4 - $l10) & 0xFFFFFFFF)) <= __s32(4294967295));
if ($t95) { break 3; }
$l3 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l2 = $l4;
break 6;
} while (false);
do {
$t96 = $l1 + 8; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$t97 = ((((unpack('V', $__astroPHP_M, $t96)[1]) - $l3) & 0xFFFFFFFF) > 6);
if ($t97) { break 1; }
C1785::f1785($l1, 7);
} while (false);
$t98 = $l1 + 4; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$l3 = unpack('V', $__astroPHP_M, $t98)[1];
$t99 = 0 + 1081682; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$t100 = $l3 + 3; $t101 = unpack('V', $__astroPHP_M, $t99)[1]; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$__astroPHP_M[$t100] = chr($t101 & 255); $__astroPHP_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroPHP_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroPHP_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = 0 + 1081679; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$t103 = $l3; $t104 = unpack('V', $__astroPHP_M, $t102)[1]; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$__astroPHP_M[$t103] = chr($t104 & 255); $__astroPHP_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroPHP_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroPHP_M[$t103 + 3] = chr(($t104 >> 24) & 255);
$l3 = 7;
} while (false);
$t105 = $l1 + 4; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$t106 = $l1 + 4; $t107 = ((unpack('V', $__astroPHP_M, $t105)[1]) + $l3) & 0xFFFFFFFF; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$__astroPHP_M[$t106] = chr($t107 & 255); $__astroPHP_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroPHP_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroPHP_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$l3 = ($l4 + 2) & 0xFFFFFFFF;
$l2 = ($l4 + 3) & 0xFFFFFFFF;
break 4;
} while (false);
C1867::f1867(1081716, 48, 1081764);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = $l4;
$l2 = $l10;
break 2;
} while (false);
$l3 = $l4;
$l2 = $l8;
} while (false);
$l4 = ($l3 + 1) & 0xFFFFFFFF;
$l3 = $l2;
continue 2;
} while (false);
break;
}
$__astroPHP_G0 = ($l7 + 16) & 0xFFFFFFFF;
return $l4;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
