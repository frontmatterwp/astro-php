<?php
namespace AstroPHP\Internal\Generated;
final class C1823 {
public static function f1823($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l1 = ($l0 + 4294967288) & 0xFFFFFFFF;
$t0 = (($l0 + 4294967292) & 0xFFFFFFFF); if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$l0 = $l2 & 4294967288;
$l3 = ($l1 + $l0) & 0xFFFFFFFF;
do {
do {
$t1 = $l2 & 1;
if ($t1) { break 1; }
$t2 = (($l2 & 2) === 0);
if ($t2) { break 2; }
$t3 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l2 = unpack('V', $__astroPHP_M, $t3)[1];
$l0 = ($l2 + $l0) & 0xFFFFFFFF;
do {
$l1 = ($l1 - $l2) & 0xFFFFFFFF;
$t4 = 0 + 1173712; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ($l1 !== (unpack('V', $__astroPHP_M, $t4)[1]));
if ($t5) { break 1; }
$t6 = $l3 + 4; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = (((unpack('V', $__astroPHP_M, $t6)[1]) & 3) !== 3);
if ($t7) { break 2; }
$t8 = 0 + 1173704; $t9 = $l0; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l3 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = $l3 + 4; $t12 = (unpack('V', $__astroPHP_M, $t10)[1]) & 4294967294; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l1 + 4; $t14 = $l0 | 1; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l3; $t16 = $l0; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
return;
} while (false);
C1825::f1825($l1, $l2);
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
$t17 = $l3 + 4; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l2 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l2 & 2;
if ($t18) { break 1; }
$t19 = 0 + 1173716; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = ($l3 === (unpack('V', $__astroPHP_M, $t19)[1]));
if ($t20) { break 3; }
$t21 = 0 + 1173712; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = ($l3 === (unpack('V', $__astroPHP_M, $t21)[1]));
if ($t22) { break 6; }
$l2 = $l2 & 4294967288;
C1825::f1825($l3, $l2);
$l0 = ($l2 + $l0) & 0xFFFFFFFF;
$t23 = $l1 + 4; $t24 = $l0 | 1; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = (($l1 + $l0) & 0xFFFFFFFF); $t26 = $l0; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = 0 + 1173712; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = ($l1 !== (unpack('V', $__astroPHP_M, $t27)[1]));
if ($t28) { break 2; }
$t29 = 0 + 1173704; $t30 = $l0; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
return;
} while (false);
$t31 = $l3 + 4; $t32 = $l2 & 4294967294; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l1 + 4; $t34 = $l0 | 1; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = (($l1 + $l0) & 0xFFFFFFFF); $t36 = $l0; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
} while (false);
$t37 = ($l0 < 256);
if ($t37) { break 2; }
C1831::f1831($l1, $l0);
$l1 = 0;
$t38 = 0 + 1173736; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l0 = ((unpack('V', $__astroPHP_M, $t38)[1]) + 4294967295) & 0xFFFFFFFF;
$t39 = 0 + 1173736; $t40 = $l0; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = ($l0 === 0);
if ($t41) { break 3; }
break 7;
} while (false);
$t42 = 0 + 1173716; $t43 = $l1; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
$t44 = 0 + 1173708; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l0 = ((unpack('V', $__astroPHP_M, $t44)[1]) + $l0) & 0xFFFFFFFF;
$t45 = 0 + 1173708; $t46 = $l0; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l1 + 4; $t48 = $l0 | 1; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
do {
$t49 = 0 + 1173712; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$t50 = ($l1 !== (unpack('V', $__astroPHP_M, $t49)[1]));
if ($t50) { break 1; }
$t51 = 0 + 1173704; $t52 = 0; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroPHP_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroPHP_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = 0 + 1173712; $t54 = 0; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
} while (false);
$t55 = 0 + 1173728; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l4 = unpack('V', $__astroPHP_M, $t55)[1];
$t56 = ($l0 <= $l4);
if ($t56) { break 6; }
$t57 = 0 + 1173740; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l1 = unpack('V', $__astroPHP_M, $t57)[1];
$t58 = ((((4294967248 - $l1) & 0xFFFFFFFF) & 4294967287) === 3);
if ($t58) { break 6; }
$t59 = 0 + 1173716; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l0 = unpack('V', $__astroPHP_M, $t59)[1];
$t60 = ($l0 === 0);
if ($t60) { break 6; }
$l2 = 0;
$t61 = 0 + 1173708; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$l5 = unpack('V', $__astroPHP_M, $t61)[1];
$t62 = ($l5 < 41);
if ($t62) { break 5; }
$t63 = ($l1 === 0);
if ($t63) { break 4; }
$l1 = 1173416;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$t64 = $l1; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l3 = unpack('V', $__astroPHP_M, $t64)[1];
$t65 = ($l3 > $l0);
if ($t65) { break 1; }
$t66 = $l1 + 4; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$t67 = ($l0 < (($l3 + (unpack('V', $__astroPHP_M, $t66)[1])) & 0xFFFFFFFF));
if ($t67) { break 7; }
} while (false);
$t68 = $l1 + 8; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$l1 = unpack('V', $__astroPHP_M, $t68)[1];
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t69 = 0 + 1173696; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$l3 = unpack('V', $__astroPHP_M, $t69)[1];
$l2 = (1 << (($l0 >> (3 & 31)) & 31)) & 0xFFFFFFFF;
$t70 = $l3 & $l2;
if ($t70) { break 1; }
$t71 = 0 + 1173696; $t72 = $l3 | $l2; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255); $__astroPHP_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroPHP_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroPHP_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$l0 = (($l0 & 248) + 1173432) & 0xFFFFFFFF;
$l3 = $l0;
break 2;
} while (false);
$l0 = $l0 & 248;
$l3 = ($l0 + 1173432) & 0xFFFFFFFF;
$t73 = (($l0 + 1173440) & 0xFFFFFFFF); if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$l0 = unpack('V', $__astroPHP_M, $t73)[1];
} while (false);
$t74 = $l3 + 8; $t75 = $l1; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255); $__astroPHP_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroPHP_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroPHP_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l0 + 12; $t77 = $l1; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255); $__astroPHP_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroPHP_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroPHP_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l1 + 12; $t79 = $l3; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255); $__astroPHP_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroPHP_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroPHP_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l1 + 8; $t81 = $l0; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255); $__astroPHP_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroPHP_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroPHP_M[$t80 + 3] = chr(($t81 >> 24) & 255);
return;
} while (false);
do {
$t82 = 0 + 1173424; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$l0 = unpack('V', $__astroPHP_M, $t82)[1];
$t83 = ($l0 === 0);
if ($t83) { break 1; }
$l1 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t84 = $l0 + 8; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$l0 = unpack('V', $__astroPHP_M, $t84)[1];
$t85 = $l0;
if ($t85) { continue 1; }
break;
}
} while (false);
$t86 = 0 + 1173744; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$l0 = unpack('V', $__astroPHP_M, $t86)[1];
$t87 = 0 + 1173736; $t88 = ($l0) ? ((($l1 > $l0)) ? $l1 : $l0) : 4294967295; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$__astroPHP_M[$t87] = chr($t88 & 255); $__astroPHP_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroPHP_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroPHP_M[$t87 + 3] = chr(($t88 >> 24) & 255);
return;
} while (false);
$t89 = 0 + 1173712; $t90 = $l1; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255); $__astroPHP_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroPHP_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroPHP_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = 0 + 1173704; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$l0 = ((unpack('V', $__astroPHP_M, $t91)[1]) + $l0) & 0xFFFFFFFF;
$t92 = 0 + 1173704; $t93 = $l0; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$__astroPHP_M[$t92] = chr($t93 & 255); $__astroPHP_M[$t92 + 1] = chr(($t93 >> 8) & 255); $__astroPHP_M[$t92 + 2] = chr(($t93 >> 16) & 255); $__astroPHP_M[$t92 + 3] = chr(($t93 >> 24) & 255);
$t94 = $l1 + 4; $t95 = $l0 | 1; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255); $__astroPHP_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroPHP_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroPHP_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$t96 = (($l1 + $l0) & 0xFFFFFFFF); $t97 = $l0; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$__astroPHP_M[$t96] = chr($t97 & 255); $__astroPHP_M[$t96 + 1] = chr(($t97 >> 8) & 255); $__astroPHP_M[$t96 + 2] = chr(($t97 >> 16) & 255); $__astroPHP_M[$t96 + 3] = chr(($t97 >> 24) & 255);
return;
} while (false);
C1909::f1909(1151256);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t98 = 0 + 1173424; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$l1 = unpack('V', $__astroPHP_M, $t98)[1];
$t99 = ($l1 === 0);
if ($t99) { break 1; }
$l2 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$t100 = $l1 + 8; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$l1 = unpack('V', $__astroPHP_M, $t100)[1];
$t101 = $l1;
if ($t101) { continue 1; }
break;
}
} while (false);
$t102 = 0 + 1173744; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$l1 = unpack('V', $__astroPHP_M, $t102)[1];
$t103 = 0 + 1173736; $t104 = ($l1) ? ((($l2 > $l1)) ? $l2 : $l1) : 4294967295; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$__astroPHP_M[$t103] = chr($t104 & 255); $__astroPHP_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroPHP_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroPHP_M[$t103 + 3] = chr(($t104 >> 24) & 255);
$t105 = ($l5 <= $l4);
if ($t105) { break 1; }
$t106 = 0 + 1173728; $t107 = 4294967295; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$__astroPHP_M[$t106] = chr($t107 & 255); $__astroPHP_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroPHP_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroPHP_M[$t106 + 3] = chr(($t107 >> 24) & 255);
return;
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
