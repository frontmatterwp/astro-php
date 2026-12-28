<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11720 {
public static function f11720($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
$t0 = ($l0 === 0);
if ($t0) { break 1; }
$l1 = ($l0 + 4294967288) & 0xFFFFFFFF;
$t1 = (($l0 + 4294967292) & 0xFFFFFFFF); if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l2 = unpack('V', $__astroCompiler_M, $t1)[1];
$l0 = $l2 & 4294967288;
$l3 = ($l1 + $l0) & 0xFFFFFFFF;
do {
$t2 = $l2 & 1;
if ($t2) { break 1; }
$t3 = (($l2 & 2) === 0);
if ($t3) { break 2; }
$t4 = $l1; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l4 = unpack('V', $__astroCompiler_M, $t4)[1];
$l1 = ($l1 - $l4) & 0xFFFFFFFF;
$t5 = 0 + 1281852; if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = ($l1 < (unpack('V', $__astroCompiler_M, $t5)[1]));
if ($t6) { break 2; }
$l0 = ($l4 + $l0) & 0xFFFFFFFF;
do {
do {
do {
do {
$t7 = 0 + 1281856; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$t8 = ($l1 === (unpack('V', $__astroCompiler_M, $t7)[1]));
if ($t8) { break 1; }
$t9 = $l1 + 12; if ($t9 < 0 || $t9 + 4 > $__astroCompiler_N) __oob($t9);
$l2 = unpack('V', $__astroCompiler_M, $t9)[1];
do {
$t10 = ($l4 > 255);
if ($t10) { break 1; }
$t11 = $l1 + 8; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$l5 = unpack('V', $__astroCompiler_M, $t11)[1];
$t12 = ($l2 !== $l5);
if ($t12) { break 3; }
$t13 = 0 + 1281836; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$t14 = 0 + 1281836; $t15 = (unpack('V', $__astroCompiler_M, $t13)[1]) & (__rotl32(4294967294, ($l4 >> (3 & 31)))); if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$__astroCompiler_M[$t14] = chr($t15 & 255); $__astroCompiler_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroCompiler_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroCompiler_M[$t14 + 3] = chr(($t15 >> 24) & 255);
break 6;
} while (false);
$t16 = $l1 + 24; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$l6 = unpack('V', $__astroCompiler_M, $t16)[1];
do {
$t17 = ($l2 === $l1);
if ($t17) { break 1; }
$t18 = $l1 + 8; if ($t18 < 0 || $t18 + 4 > $__astroCompiler_N) __oob($t18);
$l4 = unpack('V', $__astroCompiler_M, $t18)[1];
$t19 = $l4 + 12; $t20 = $l2; if ($t19 < 0 || $t19 + 4 > $__astroCompiler_N) __oob($t19);
$__astroCompiler_M[$t19] = chr($t20 & 255); $__astroCompiler_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroCompiler_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroCompiler_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l2 + 8; $t22 = $l4; if ($t21 < 0 || $t21 + 4 > $__astroCompiler_N) __oob($t21);
$__astroCompiler_M[$t21] = chr($t22 & 255); $__astroCompiler_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroCompiler_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroCompiler_M[$t21 + 3] = chr(($t22 >> 24) & 255);
break 5;
} while (false);
do {
do {
$t23 = $l1 + 20; if ($t23 < 0 || $t23 + 4 > $__astroCompiler_N) __oob($t23);
$l4 = unpack('V', $__astroCompiler_M, $t23)[1];
$t24 = ($l4 === 0);
if ($t24) { break 1; }
$l5 = ($l1 + 20) & 0xFFFFFFFF;
break 2;
} while (false);
$t25 = $l1 + 16; if ($t25 < 0 || $t25 + 4 > $__astroCompiler_N) __oob($t25);
$l4 = unpack('V', $__astroCompiler_M, $t25)[1];
$t26 = ($l4 === 0);
if ($t26) { break 4; }
$l5 = ($l1 + 16) & 0xFFFFFFFF;
} while (false);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l7 = $l5;
$l2 = $l4;
$l5 = ($l2 + 20) & 0xFFFFFFFF;
$t27 = $l2 + 20; if ($t27 < 0 || $t27 + 4 > $__astroCompiler_N) __oob($t27);
$l4 = unpack('V', $__astroCompiler_M, $t27)[1];
$t28 = $l4;
if ($t28) { continue 1; }
$l5 = ($l2 + 16) & 0xFFFFFFFF;
$t29 = $l2 + 16; if ($t29 < 0 || $t29 + 4 > $__astroCompiler_N) __oob($t29);
$l4 = unpack('V', $__astroCompiler_M, $t29)[1];
$t30 = $l4;
if ($t30) { continue 1; }
break;
}
$t31 = $l7; $t32 = 0; if ($t31 < 0 || $t31 + 4 > $__astroCompiler_N) __oob($t31);
$__astroCompiler_M[$t31] = chr($t32 & 255); $__astroCompiler_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroCompiler_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroCompiler_M[$t31 + 3] = chr(($t32 >> 24) & 255);
break 4;
} while (false);
$t33 = $l3 + 4; if ($t33 < 0 || $t33 + 4 > $__astroCompiler_N) __oob($t33);
$l2 = unpack('V', $__astroCompiler_M, $t33)[1];
$t34 = (($l2 & 3) !== 3);
if ($t34) { break 4; }
$t35 = $l3 + 4; $t36 = $l2 & 4294967294; if ($t35 < 0 || $t35 + 4 > $__astroCompiler_N) __oob($t35);
$__astroCompiler_M[$t35] = chr($t36 & 255); $__astroCompiler_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroCompiler_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroCompiler_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = 0 + 1281844; $t38 = $l0; if ($t37 < 0 || $t37 + 4 > $__astroCompiler_N) __oob($t37);
$__astroCompiler_M[$t37] = chr($t38 & 255); $__astroCompiler_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroCompiler_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroCompiler_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l3; $t40 = $l0; if ($t39 < 0 || $t39 + 4 > $__astroCompiler_N) __oob($t39);
$__astroCompiler_M[$t39] = chr($t40 & 255); $__astroCompiler_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroCompiler_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroCompiler_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l1 + 4; $t42 = $l0 | 1; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
return;
} while (false);
$t43 = $l2 + 8; $t44 = $l5; if ($t43 < 0 || $t43 + 4 > $__astroCompiler_N) __oob($t43);
$__astroCompiler_M[$t43] = chr($t44 & 255); $__astroCompiler_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroCompiler_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroCompiler_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l5 + 12; $t46 = $l2; if ($t45 < 0 || $t45 + 4 > $__astroCompiler_N) __oob($t45);
$__astroCompiler_M[$t45] = chr($t46 & 255); $__astroCompiler_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroCompiler_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroCompiler_M[$t45 + 3] = chr(($t46 >> 24) & 255);
break 3;
} while (false);
$l2 = 0;
} while (false);
$t47 = ($l6 === 0);
if ($t47) { break 1; }
do {
do {
$t48 = $l1 + 28; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$l5 = unpack('V', $__astroCompiler_M, $t48)[1];
$l4 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
$t49 = $l4 + 1282140; if ($t49 < 0 || $t49 + 4 > $__astroCompiler_N) __oob($t49);
$t50 = ($l1 !== (unpack('V', $__astroCompiler_M, $t49)[1]));
if ($t50) { break 1; }
$t51 = (($l4 + 1282140) & 0xFFFFFFFF); $t52 = $l2; if ($t51 < 0 || $t51 + 4 > $__astroCompiler_N) __oob($t51);
$__astroCompiler_M[$t51] = chr($t52 & 255); $__astroCompiler_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroCompiler_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroCompiler_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l2;
if ($t53) { break 2; }
$t54 = 0 + 1281840; if ($t54 < 0 || $t54 + 4 > $__astroCompiler_N) __oob($t54);
$t55 = 0 + 1281840; $t56 = (unpack('V', $__astroCompiler_M, $t54)[1]) & (__rotl32(4294967294, $l5)); if ($t55 < 0 || $t55 + 4 > $__astroCompiler_N) __oob($t55);
$__astroCompiler_M[$t55] = chr($t56 & 255); $__astroCompiler_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroCompiler_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroCompiler_M[$t55 + 3] = chr(($t56 >> 24) & 255);
break 3;
} while (false);
do {
do {
$t57 = $l6 + 16; if ($t57 < 0 || $t57 + 4 > $__astroCompiler_N) __oob($t57);
$t58 = ((unpack('V', $__astroCompiler_M, $t57)[1]) !== $l1);
if ($t58) { break 1; }
$t59 = $l6 + 16; $t60 = $l2; if ($t59 < 0 || $t59 + 4 > $__astroCompiler_N) __oob($t59);
$__astroCompiler_M[$t59] = chr($t60 & 255); $__astroCompiler_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroCompiler_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroCompiler_M[$t59 + 3] = chr(($t60 >> 24) & 255);
break 2;
} while (false);
$t61 = $l6 + 20; $t62 = $l2; if ($t61 < 0 || $t61 + 4 > $__astroCompiler_N) __oob($t61);
$__astroCompiler_M[$t61] = chr($t62 & 255); $__astroCompiler_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroCompiler_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroCompiler_M[$t61 + 3] = chr(($t62 >> 24) & 255);
} while (false);
$t63 = ($l2 === 0);
if ($t63) { break 2; }
} while (false);
$t64 = $l2 + 24; $t65 = $l6; if ($t64 < 0 || $t64 + 4 > $__astroCompiler_N) __oob($t64);
$__astroCompiler_M[$t64] = chr($t65 & 255); $__astroCompiler_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroCompiler_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroCompiler_M[$t64 + 3] = chr(($t65 >> 24) & 255);
do {
$t66 = $l1 + 16; if ($t66 < 0 || $t66 + 4 > $__astroCompiler_N) __oob($t66);
$l4 = unpack('V', $__astroCompiler_M, $t66)[1];
$t67 = ($l4 === 0);
if ($t67) { break 1; }
$t68 = $l2 + 16; $t69 = $l4; if ($t68 < 0 || $t68 + 4 > $__astroCompiler_N) __oob($t68);
$__astroCompiler_M[$t68] = chr($t69 & 255); $__astroCompiler_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroCompiler_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroCompiler_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = $l4 + 24; $t71 = $l2; if ($t70 < 0 || $t70 + 4 > $__astroCompiler_N) __oob($t70);
$__astroCompiler_M[$t70] = chr($t71 & 255); $__astroCompiler_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroCompiler_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroCompiler_M[$t70 + 3] = chr(($t71 >> 24) & 255);
} while (false);
$t72 = $l1 + 20; if ($t72 < 0 || $t72 + 4 > $__astroCompiler_N) __oob($t72);
$l4 = unpack('V', $__astroCompiler_M, $t72)[1];
$t73 = ($l4 === 0);
if ($t73) { break 1; }
$t74 = $l2 + 20; $t75 = $l4; if ($t74 < 0 || $t74 + 4 > $__astroCompiler_N) __oob($t74);
$__astroCompiler_M[$t74] = chr($t75 & 255); $__astroCompiler_M[$t74 + 1] = chr(($t75 >> 8) & 255); $__astroCompiler_M[$t74 + 2] = chr(($t75 >> 16) & 255); $__astroCompiler_M[$t74 + 3] = chr(($t75 >> 24) & 255);
$t76 = $l4 + 24; $t77 = $l2; if ($t76 < 0 || $t76 + 4 > $__astroCompiler_N) __oob($t76);
$__astroCompiler_M[$t76] = chr($t77 & 255); $__astroCompiler_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroCompiler_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroCompiler_M[$t76 + 3] = chr(($t77 >> 24) & 255);
} while (false);
$t78 = ($l1 >= $l3);
if ($t78) { break 1; }
$t79 = $l3 + 4; if ($t79 < 0 || $t79 + 4 > $__astroCompiler_N) __oob($t79);
$l4 = unpack('V', $__astroCompiler_M, $t79)[1];
$t80 = (($l4 & 1) === 0);
if ($t80) { break 1; }
do {
do {
do {
do {
do {
$t81 = $l4 & 2;
if ($t81) { break 1; }
do {
$t82 = 0 + 1281860; if ($t82 < 0 || $t82 + 4 > $__astroCompiler_N) __oob($t82);
$t83 = ($l3 !== (unpack('V', $__astroCompiler_M, $t82)[1]));
if ($t83) { break 1; }
$t84 = 0 + 1281860; $t85 = $l1; if ($t84 < 0 || $t84 + 4 > $__astroCompiler_N) __oob($t84);
$__astroCompiler_M[$t84] = chr($t85 & 255); $__astroCompiler_M[$t84 + 1] = chr(($t85 >> 8) & 255); $__astroCompiler_M[$t84 + 2] = chr(($t85 >> 16) & 255); $__astroCompiler_M[$t84 + 3] = chr(($t85 >> 24) & 255);
$t86 = 0 + 1281848; if ($t86 < 0 || $t86 + 4 > $__astroCompiler_N) __oob($t86);
$l0 = ((unpack('V', $__astroCompiler_M, $t86)[1]) + $l0) & 0xFFFFFFFF;
$t87 = 0 + 1281848; $t88 = $l0; if ($t87 < 0 || $t87 + 4 > $__astroCompiler_N) __oob($t87);
$__astroCompiler_M[$t87] = chr($t88 & 255); $__astroCompiler_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroCompiler_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroCompiler_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = $l1 + 4; $t90 = $l0 | 1; if ($t89 < 0 || $t89 + 4 > $__astroCompiler_N) __oob($t89);
$__astroCompiler_M[$t89] = chr($t90 & 255); $__astroCompiler_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroCompiler_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroCompiler_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = 0 + 1281856; if ($t91 < 0 || $t91 + 4 > $__astroCompiler_N) __oob($t91);
$t92 = ($l1 !== (unpack('V', $__astroCompiler_M, $t91)[1]));
if ($t92) { break 7; }
$t93 = 0 + 1281844; $t94 = 0; if ($t93 < 0 || $t93 + 4 > $__astroCompiler_N) __oob($t93);
$__astroCompiler_M[$t93] = chr($t94 & 255); $__astroCompiler_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroCompiler_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroCompiler_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = 0 + 1281856; $t96 = 0; if ($t95 < 0 || $t95 + 4 > $__astroCompiler_N) __oob($t95);
$__astroCompiler_M[$t95] = chr($t96 & 255); $__astroCompiler_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroCompiler_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroCompiler_M[$t95 + 3] = chr(($t96 >> 24) & 255);
return;
} while (false);
do {
$t97 = 0 + 1281856; if ($t97 < 0 || $t97 + 4 > $__astroCompiler_N) __oob($t97);
$l6 = unpack('V', $__astroCompiler_M, $t97)[1];
$t98 = ($l3 !== $l6);
if ($t98) { break 1; }
$t99 = 0 + 1281856; $t100 = $l1; if ($t99 < 0 || $t99 + 4 > $__astroCompiler_N) __oob($t99);
$__astroCompiler_M[$t99] = chr($t100 & 255); $__astroCompiler_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroCompiler_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroCompiler_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$t101 = 0 + 1281844; if ($t101 < 0 || $t101 + 4 > $__astroCompiler_N) __oob($t101);
$l0 = ((unpack('V', $__astroCompiler_M, $t101)[1]) + $l0) & 0xFFFFFFFF;
$t102 = 0 + 1281844; $t103 = $l0; if ($t102 < 0 || $t102 + 4 > $__astroCompiler_N) __oob($t102);
$__astroCompiler_M[$t102] = chr($t103 & 255); $__astroCompiler_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroCompiler_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroCompiler_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l1 + 4; $t105 = $l0 | 1; if ($t104 < 0 || $t104 + 4 > $__astroCompiler_N) __oob($t104);
$__astroCompiler_M[$t104] = chr($t105 & 255); $__astroCompiler_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroCompiler_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroCompiler_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = (($l1 + $l0) & 0xFFFFFFFF); $t107 = $l0; if ($t106 < 0 || $t106 + 4 > $__astroCompiler_N) __oob($t106);
$__astroCompiler_M[$t106] = chr($t107 & 255); $__astroCompiler_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroCompiler_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroCompiler_M[$t106 + 3] = chr(($t107 >> 24) & 255);
return;
} while (false);
$l0 = (($l4 & 4294967288) + $l0) & 0xFFFFFFFF;
$t108 = $l3 + 12; if ($t108 < 0 || $t108 + 4 > $__astroCompiler_N) __oob($t108);
$l2 = unpack('V', $__astroCompiler_M, $t108)[1];
do {
$t109 = ($l4 > 255);
if ($t109) { break 1; }
do {
$t110 = $l3 + 8; if ($t110 < 0 || $t110 + 4 > $__astroCompiler_N) __oob($t110);
$l5 = unpack('V', $__astroCompiler_M, $t110)[1];
$t111 = ($l2 !== $l5);
if ($t111) { break 1; }
$t112 = 0 + 1281836; if ($t112 < 0 || $t112 + 4 > $__astroCompiler_N) __oob($t112);
$t113 = 0 + 1281836; $t114 = (unpack('V', $__astroCompiler_M, $t112)[1]) & (__rotl32(4294967294, ($l4 >> (3 & 31)))); if ($t113 < 0 || $t113 + 4 > $__astroCompiler_N) __oob($t113);
$__astroCompiler_M[$t113] = chr($t114 & 255); $__astroCompiler_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroCompiler_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroCompiler_M[$t113 + 3] = chr(($t114 >> 24) & 255);
break 6;
} while (false);
$t115 = $l2 + 8; $t116 = $l5; if ($t115 < 0 || $t115 + 4 > $__astroCompiler_N) __oob($t115);
$__astroCompiler_M[$t115] = chr($t116 & 255); $__astroCompiler_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroCompiler_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroCompiler_M[$t115 + 3] = chr(($t116 >> 24) & 255);
$t117 = $l5 + 12; $t118 = $l2; if ($t117 < 0 || $t117 + 4 > $__astroCompiler_N) __oob($t117);
$__astroCompiler_M[$t117] = chr($t118 & 255); $__astroCompiler_M[$t117 + 1] = chr(($t118 >> 8) & 255); $__astroCompiler_M[$t117 + 2] = chr(($t118 >> 16) & 255); $__astroCompiler_M[$t117 + 3] = chr(($t118 >> 24) & 255);
break 5;
} while (false);
$t119 = $l3 + 24; if ($t119 < 0 || $t119 + 4 > $__astroCompiler_N) __oob($t119);
$l8 = unpack('V', $__astroCompiler_M, $t119)[1];
do {
$t120 = ($l2 === $l3);
if ($t120) { break 1; }
$t121 = $l3 + 8; if ($t121 < 0 || $t121 + 4 > $__astroCompiler_N) __oob($t121);
$l4 = unpack('V', $__astroCompiler_M, $t121)[1];
$t122 = $l4 + 12; $t123 = $l2; if ($t122 < 0 || $t122 + 4 > $__astroCompiler_N) __oob($t122);
$__astroCompiler_M[$t122] = chr($t123 & 255); $__astroCompiler_M[$t122 + 1] = chr(($t123 >> 8) & 255); $__astroCompiler_M[$t122 + 2] = chr(($t123 >> 16) & 255); $__astroCompiler_M[$t122 + 3] = chr(($t123 >> 24) & 255);
$t124 = $l2 + 8; $t125 = $l4; if ($t124 < 0 || $t124 + 4 > $__astroCompiler_N) __oob($t124);
$__astroCompiler_M[$t124] = chr($t125 & 255); $__astroCompiler_M[$t124 + 1] = chr(($t125 >> 8) & 255); $__astroCompiler_M[$t124 + 2] = chr(($t125 >> 16) & 255); $__astroCompiler_M[$t124 + 3] = chr(($t125 >> 24) & 255);
break 4;
} while (false);
do {
do {
$t126 = $l3 + 20; if ($t126 < 0 || $t126 + 4 > $__astroCompiler_N) __oob($t126);
$l4 = unpack('V', $__astroCompiler_M, $t126)[1];
$t127 = ($l4 === 0);
if ($t127) { break 1; }
$l5 = ($l3 + 20) & 0xFFFFFFFF;
break 2;
} while (false);
$t128 = $l3 + 16; if ($t128 < 0 || $t128 + 4 > $__astroCompiler_N) __oob($t128);
$l4 = unpack('V', $__astroCompiler_M, $t128)[1];
$t129 = ($l4 === 0);
if ($t129) { break 3; }
$l5 = ($l3 + 16) & 0xFFFFFFFF;
} while (false);
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l7 = $l5;
$l2 = $l4;
$l5 = ($l2 + 20) & 0xFFFFFFFF;
$t130 = $l2 + 20; if ($t130 < 0 || $t130 + 4 > $__astroCompiler_N) __oob($t130);
$l4 = unpack('V', $__astroCompiler_M, $t130)[1];
$t131 = $l4;
if ($t131) { continue 1; }
$l5 = ($l2 + 16) & 0xFFFFFFFF;
$t132 = $l2 + 16; if ($t132 < 0 || $t132 + 4 > $__astroCompiler_N) __oob($t132);
$l4 = unpack('V', $__astroCompiler_M, $t132)[1];
$t133 = $l4;
if ($t133) { continue 1; }
break;
}
$t134 = $l7; $t135 = 0; if ($t134 < 0 || $t134 + 4 > $__astroCompiler_N) __oob($t134);
$__astroCompiler_M[$t134] = chr($t135 & 255); $__astroCompiler_M[$t134 + 1] = chr(($t135 >> 8) & 255); $__astroCompiler_M[$t134 + 2] = chr(($t135 >> 16) & 255); $__astroCompiler_M[$t134 + 3] = chr(($t135 >> 24) & 255);
break 3;
} while (false);
$t136 = $l3 + 4; $t137 = $l4 & 4294967294; if ($t136 < 0 || $t136 + 4 > $__astroCompiler_N) __oob($t136);
$__astroCompiler_M[$t136] = chr($t137 & 255); $__astroCompiler_M[$t136 + 1] = chr(($t137 >> 8) & 255); $__astroCompiler_M[$t136 + 2] = chr(($t137 >> 16) & 255); $__astroCompiler_M[$t136 + 3] = chr(($t137 >> 24) & 255);
$t138 = (($l1 + $l0) & 0xFFFFFFFF); $t139 = $l0; if ($t138 < 0 || $t138 + 4 > $__astroCompiler_N) __oob($t138);
$__astroCompiler_M[$t138] = chr($t139 & 255); $__astroCompiler_M[$t138 + 1] = chr(($t139 >> 8) & 255); $__astroCompiler_M[$t138 + 2] = chr(($t139 >> 16) & 255); $__astroCompiler_M[$t138 + 3] = chr(($t139 >> 24) & 255);
$t140 = $l1 + 4; $t141 = $l0 | 1; if ($t140 < 0 || $t140 + 4 > $__astroCompiler_N) __oob($t140);
$__astroCompiler_M[$t140] = chr($t141 & 255); $__astroCompiler_M[$t140 + 1] = chr(($t141 >> 8) & 255); $__astroCompiler_M[$t140 + 2] = chr(($t141 >> 16) & 255); $__astroCompiler_M[$t140 + 3] = chr(($t141 >> 24) & 255);
break 4;
} while (false);
$l2 = 0;
} while (false);
$t142 = ($l8 === 0);
if ($t142) { break 1; }
do {
do {
$t143 = $l3 + 28; if ($t143 < 0 || $t143 + 4 > $__astroCompiler_N) __oob($t143);
$l5 = unpack('V', $__astroCompiler_M, $t143)[1];
$l4 = ($l5 << (2 & 31)) & 0xFFFFFFFF;
$t144 = $l4 + 1282140; if ($t144 < 0 || $t144 + 4 > $__astroCompiler_N) __oob($t144);
$t145 = ($l3 !== (unpack('V', $__astroCompiler_M, $t144)[1]));
if ($t145) { break 1; }
$t146 = (($l4 + 1282140) & 0xFFFFFFFF); $t147 = $l2; if ($t146 < 0 || $t146 + 4 > $__astroCompiler_N) __oob($t146);
$__astroCompiler_M[$t146] = chr($t147 & 255); $__astroCompiler_M[$t146 + 1] = chr(($t147 >> 8) & 255); $__astroCompiler_M[$t146 + 2] = chr(($t147 >> 16) & 255); $__astroCompiler_M[$t146 + 3] = chr(($t147 >> 24) & 255);
$t148 = $l2;
if ($t148) { break 2; }
$t149 = 0 + 1281840; if ($t149 < 0 || $t149 + 4 > $__astroCompiler_N) __oob($t149);
$t150 = 0 + 1281840; $t151 = (unpack('V', $__astroCompiler_M, $t149)[1]) & (__rotl32(4294967294, $l5)); if ($t150 < 0 || $t150 + 4 > $__astroCompiler_N) __oob($t150);
$__astroCompiler_M[$t150] = chr($t151 & 255); $__astroCompiler_M[$t150 + 1] = chr(($t151 >> 8) & 255); $__astroCompiler_M[$t150 + 2] = chr(($t151 >> 16) & 255); $__astroCompiler_M[$t150 + 3] = chr(($t151 >> 24) & 255);
break 3;
} while (false);
do {
do {
$t152 = $l8 + 16; if ($t152 < 0 || $t152 + 4 > $__astroCompiler_N) __oob($t152);
$t153 = ((unpack('V', $__astroCompiler_M, $t152)[1]) !== $l3);
if ($t153) { break 1; }
$t154 = $l8 + 16; $t155 = $l2; if ($t154 < 0 || $t154 + 4 > $__astroCompiler_N) __oob($t154);
$__astroCompiler_M[$t154] = chr($t155 & 255); $__astroCompiler_M[$t154 + 1] = chr(($t155 >> 8) & 255); $__astroCompiler_M[$t154 + 2] = chr(($t155 >> 16) & 255); $__astroCompiler_M[$t154 + 3] = chr(($t155 >> 24) & 255);
break 2;
} while (false);
$t156 = $l8 + 20; $t157 = $l2; if ($t156 < 0 || $t156 + 4 > $__astroCompiler_N) __oob($t156);
$__astroCompiler_M[$t156] = chr($t157 & 255); $__astroCompiler_M[$t156 + 1] = chr(($t157 >> 8) & 255); $__astroCompiler_M[$t156 + 2] = chr(($t157 >> 16) & 255); $__astroCompiler_M[$t156 + 3] = chr(($t157 >> 24) & 255);
} while (false);
$t158 = ($l2 === 0);
if ($t158) { break 2; }
} while (false);
$t159 = $l2 + 24; $t160 = $l8; if ($t159 < 0 || $t159 + 4 > $__astroCompiler_N) __oob($t159);
$__astroCompiler_M[$t159] = chr($t160 & 255); $__astroCompiler_M[$t159 + 1] = chr(($t160 >> 8) & 255); $__astroCompiler_M[$t159 + 2] = chr(($t160 >> 16) & 255); $__astroCompiler_M[$t159 + 3] = chr(($t160 >> 24) & 255);
do {
$t161 = $l3 + 16; if ($t161 < 0 || $t161 + 4 > $__astroCompiler_N) __oob($t161);
$l4 = unpack('V', $__astroCompiler_M, $t161)[1];
$t162 = ($l4 === 0);
if ($t162) { break 1; }
$t163 = $l2 + 16; $t164 = $l4; if ($t163 < 0 || $t163 + 4 > $__astroCompiler_N) __oob($t163);
$__astroCompiler_M[$t163] = chr($t164 & 255); $__astroCompiler_M[$t163 + 1] = chr(($t164 >> 8) & 255); $__astroCompiler_M[$t163 + 2] = chr(($t164 >> 16) & 255); $__astroCompiler_M[$t163 + 3] = chr(($t164 >> 24) & 255);
$t165 = $l4 + 24; $t166 = $l2; if ($t165 < 0 || $t165 + 4 > $__astroCompiler_N) __oob($t165);
$__astroCompiler_M[$t165] = chr($t166 & 255); $__astroCompiler_M[$t165 + 1] = chr(($t166 >> 8) & 255); $__astroCompiler_M[$t165 + 2] = chr(($t166 >> 16) & 255); $__astroCompiler_M[$t165 + 3] = chr(($t166 >> 24) & 255);
} while (false);
$t167 = $l3 + 20; if ($t167 < 0 || $t167 + 4 > $__astroCompiler_N) __oob($t167);
$l4 = unpack('V', $__astroCompiler_M, $t167)[1];
$t168 = ($l4 === 0);
if ($t168) { break 1; }
$t169 = $l2 + 20; $t170 = $l4; if ($t169 < 0 || $t169 + 4 > $__astroCompiler_N) __oob($t169);
$__astroCompiler_M[$t169] = chr($t170 & 255); $__astroCompiler_M[$t169 + 1] = chr(($t170 >> 8) & 255); $__astroCompiler_M[$t169 + 2] = chr(($t170 >> 16) & 255); $__astroCompiler_M[$t169 + 3] = chr(($t170 >> 24) & 255);
$t171 = $l4 + 24; $t172 = $l2; if ($t171 < 0 || $t171 + 4 > $__astroCompiler_N) __oob($t171);
$__astroCompiler_M[$t171] = chr($t172 & 255); $__astroCompiler_M[$t171 + 1] = chr(($t172 >> 8) & 255); $__astroCompiler_M[$t171 + 2] = chr(($t172 >> 16) & 255); $__astroCompiler_M[$t171 + 3] = chr(($t172 >> 24) & 255);
} while (false);
$t173 = (($l1 + $l0) & 0xFFFFFFFF); $t174 = $l0; if ($t173 < 0 || $t173 + 4 > $__astroCompiler_N) __oob($t173);
$__astroCompiler_M[$t173] = chr($t174 & 255); $__astroCompiler_M[$t173 + 1] = chr(($t174 >> 8) & 255); $__astroCompiler_M[$t173 + 2] = chr(($t174 >> 16) & 255); $__astroCompiler_M[$t173 + 3] = chr(($t174 >> 24) & 255);
$t175 = $l1 + 4; $t176 = $l0 | 1; if ($t175 < 0 || $t175 + 4 > $__astroCompiler_N) __oob($t175);
$__astroCompiler_M[$t175] = chr($t176 & 255); $__astroCompiler_M[$t175 + 1] = chr(($t176 >> 8) & 255); $__astroCompiler_M[$t175 + 2] = chr(($t176 >> 16) & 255); $__astroCompiler_M[$t175 + 3] = chr(($t176 >> 24) & 255);
$t177 = ($l1 !== $l6);
if ($t177) { break 1; }
$t178 = 0 + 1281844; $t179 = $l0; if ($t178 < 0 || $t178 + 4 > $__astroCompiler_N) __oob($t178);
$__astroCompiler_M[$t178] = chr($t179 & 255); $__astroCompiler_M[$t178 + 1] = chr(($t179 >> 8) & 255); $__astroCompiler_M[$t178 + 2] = chr(($t179 >> 16) & 255); $__astroCompiler_M[$t178 + 3] = chr(($t179 >> 24) & 255);
return;
} while (false);
do {
$t180 = ($l0 > 255);
if ($t180) { break 1; }
$l2 = (($l0 & 248) + 1281876) & 0xFFFFFFFF;
do {
do {
$t181 = 0 + 1281836; if ($t181 < 0 || $t181 + 4 > $__astroCompiler_N) __oob($t181);
$l4 = unpack('V', $__astroCompiler_M, $t181)[1];
$l0 = (1 << (($l0 >> (3 & 31)) & 31)) & 0xFFFFFFFF;
$t182 = $l4 & $l0;
if ($t182) { break 1; }
$t183 = 0 + 1281836; $t184 = $l4 | $l0; if ($t183 < 0 || $t183 + 4 > $__astroCompiler_N) __oob($t183);
$__astroCompiler_M[$t183] = chr($t184 & 255); $__astroCompiler_M[$t183 + 1] = chr(($t184 >> 8) & 255); $__astroCompiler_M[$t183 + 2] = chr(($t184 >> 16) & 255); $__astroCompiler_M[$t183 + 3] = chr(($t184 >> 24) & 255);
$l0 = $l2;
break 2;
} while (false);
$t185 = $l2 + 8; if ($t185 < 0 || $t185 + 4 > $__astroCompiler_N) __oob($t185);
$l0 = unpack('V', $__astroCompiler_M, $t185)[1];
} while (false);
$t186 = $l0 + 12; $t187 = $l1; if ($t186 < 0 || $t186 + 4 > $__astroCompiler_N) __oob($t186);
$__astroCompiler_M[$t186] = chr($t187 & 255); $__astroCompiler_M[$t186 + 1] = chr(($t187 >> 8) & 255); $__astroCompiler_M[$t186 + 2] = chr(($t187 >> 16) & 255); $__astroCompiler_M[$t186 + 3] = chr(($t187 >> 24) & 255);
$t188 = $l2 + 8; $t189 = $l1; if ($t188 < 0 || $t188 + 4 > $__astroCompiler_N) __oob($t188);
$__astroCompiler_M[$t188] = chr($t189 & 255); $__astroCompiler_M[$t188 + 1] = chr(($t189 >> 8) & 255); $__astroCompiler_M[$t188 + 2] = chr(($t189 >> 16) & 255); $__astroCompiler_M[$t188 + 3] = chr(($t189 >> 24) & 255);
$t190 = $l1 + 12; $t191 = $l2; if ($t190 < 0 || $t190 + 4 > $__astroCompiler_N) __oob($t190);
$__astroCompiler_M[$t190] = chr($t191 & 255); $__astroCompiler_M[$t190 + 1] = chr(($t191 >> 8) & 255); $__astroCompiler_M[$t190 + 2] = chr(($t191 >> 16) & 255); $__astroCompiler_M[$t190 + 3] = chr(($t191 >> 24) & 255);
$t192 = $l1 + 8; $t193 = $l0; if ($t192 < 0 || $t192 + 4 > $__astroCompiler_N) __oob($t192);
$__astroCompiler_M[$t192] = chr($t193 & 255); $__astroCompiler_M[$t192 + 1] = chr(($t193 >> 8) & 255); $__astroCompiler_M[$t192 + 2] = chr(($t193 >> 16) & 255); $__astroCompiler_M[$t192 + 3] = chr(($t193 >> 24) & 255);
return;
} while (false);
$l2 = 31;
do {
$t194 = ($l0 > 16777215);
if ($t194) { break 1; }
$l2 = __clz32(($l0 >> (8 & 31)));
$l2 = ((($l0 >> (((38 - $l2) & 0xFFFFFFFF) & 31)) & 1) | (($l2 << (1 & 31)) & 0xFFFFFFFF)) ^ 62;
} while (false);
$t195 = $l1 + 28; $t196 = $l2; if ($t195 < 0 || $t195 + 4 > $__astroCompiler_N) __oob($t195);
$__astroCompiler_M[$t195] = chr($t196 & 255); $__astroCompiler_M[$t195 + 1] = chr(($t196 >> 8) & 255); $__astroCompiler_M[$t195 + 2] = chr(($t196 >> 16) & 255); $__astroCompiler_M[$t195 + 3] = chr(($t196 >> 24) & 255);
$t197 = $l1 + 16; $t198 = 0; if ($t197 < 0 || $t197 + 8 > $__astroCompiler_N) __oob($t197);
__st64($__astroCompiler_M, $t197, $t198);
$l5 = ((($l2 << (2 & 31)) & 0xFFFFFFFF) + 1282140) & 0xFFFFFFFF;
do {
do {
do {
do {
$t199 = 0 + 1281840; if ($t199 < 0 || $t199 + 4 > $__astroCompiler_N) __oob($t199);
$l4 = unpack('V', $__astroCompiler_M, $t199)[1];
$l3 = (1 << ($l2 & 31)) & 0xFFFFFFFF;
$t200 = $l4 & $l3;
if ($t200) { break 1; }
$t201 = $l5; $t202 = $l1; if ($t201 < 0 || $t201 + 4 > $__astroCompiler_N) __oob($t201);
$__astroCompiler_M[$t201] = chr($t202 & 255); $__astroCompiler_M[$t201 + 1] = chr(($t202 >> 8) & 255); $__astroCompiler_M[$t201 + 2] = chr(($t202 >> 16) & 255); $__astroCompiler_M[$t201 + 3] = chr(($t202 >> 24) & 255);
$t203 = 0 + 1281840; $t204 = $l4 | $l3; if ($t203 < 0 || $t203 + 4 > $__astroCompiler_N) __oob($t203);
$__astroCompiler_M[$t203] = chr($t204 & 255); $__astroCompiler_M[$t203 + 1] = chr(($t204 >> 8) & 255); $__astroCompiler_M[$t203 + 2] = chr(($t204 >> 16) & 255); $__astroCompiler_M[$t203 + 3] = chr(($t204 >> 24) & 255);
$l0 = 8;
$l2 = 24;
break 2;
} while (false);
$l2 = ($l0 << (((($l2 === 31)) ? 0 : ((25 - ($l2 >> (1 & 31))) & 0xFFFFFFFF)) & 31)) & 0xFFFFFFFF;
$t205 = $l5; if ($t205 < 0 || $t205 + 4 > $__astroCompiler_N) __oob($t205);
$l5 = unpack('V', $__astroCompiler_M, $t205)[1];
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l4 = $l5;
$t206 = $l4 + 4; if ($t206 < 0 || $t206 + 4 > $__astroCompiler_N) __oob($t206);
$t207 = (((unpack('V', $__astroCompiler_M, $t206)[1]) & 4294967288) === $l0);
if ($t207) { break 3; }
$l5 = $l2 >> (29 & 31);
$l2 = ($l2 << (1 & 31)) & 0xFFFFFFFF;
$l3 = ($l4 + ($l5 & 4)) & 0xFFFFFFFF;
$t208 = $l3 + 16; if ($t208 < 0 || $t208 + 4 > $__astroCompiler_N) __oob($t208);
$l5 = unpack('V', $__astroCompiler_M, $t208)[1];
$t209 = $l5;
if ($t209) { continue 1; }
break;
}
$t210 = (($l3 + 16) & 0xFFFFFFFF); $t211 = $l1; if ($t210 < 0 || $t210 + 4 > $__astroCompiler_N) __oob($t210);
$__astroCompiler_M[$t210] = chr($t211 & 255); $__astroCompiler_M[$t210 + 1] = chr(($t211 >> 8) & 255); $__astroCompiler_M[$t210 + 2] = chr(($t211 >> 16) & 255); $__astroCompiler_M[$t210 + 3] = chr(($t211 >> 24) & 255);
$l0 = 8;
$l2 = 24;
$l5 = $l4;
} while (false);
$l4 = $l1;
$l3 = $l1;
break 2;
} while (false);
$t212 = $l4 + 8; if ($t212 < 0 || $t212 + 4 > $__astroCompiler_N) __oob($t212);
$l5 = unpack('V', $__astroCompiler_M, $t212)[1];
$t213 = $l5 + 12; $t214 = $l1; if ($t213 < 0 || $t213 + 4 > $__astroCompiler_N) __oob($t213);
$__astroCompiler_M[$t213] = chr($t214 & 255); $__astroCompiler_M[$t213 + 1] = chr(($t214 >> 8) & 255); $__astroCompiler_M[$t213 + 2] = chr(($t214 >> 16) & 255); $__astroCompiler_M[$t213 + 3] = chr(($t214 >> 24) & 255);
$t215 = $l4 + 8; $t216 = $l1; if ($t215 < 0 || $t215 + 4 > $__astroCompiler_N) __oob($t215);
$__astroCompiler_M[$t215] = chr($t216 & 255); $__astroCompiler_M[$t215 + 1] = chr(($t216 >> 8) & 255); $__astroCompiler_M[$t215 + 2] = chr(($t216 >> 16) & 255); $__astroCompiler_M[$t215 + 3] = chr(($t216 >> 24) & 255);
$l3 = 0;
$l0 = 24;
$l2 = 8;
} while (false);
$t217 = (($l1 + $l2) & 0xFFFFFFFF); $t218 = $l5; if ($t217 < 0 || $t217 + 4 > $__astroCompiler_N) __oob($t217);
$__astroCompiler_M[$t217] = chr($t218 & 255); $__astroCompiler_M[$t217 + 1] = chr(($t218 >> 8) & 255); $__astroCompiler_M[$t217 + 2] = chr(($t218 >> 16) & 255); $__astroCompiler_M[$t217 + 3] = chr(($t218 >> 24) & 255);
$t219 = $l1 + 12; $t220 = $l4; if ($t219 < 0 || $t219 + 4 > $__astroCompiler_N) __oob($t219);
$__astroCompiler_M[$t219] = chr($t220 & 255); $__astroCompiler_M[$t219 + 1] = chr(($t220 >> 8) & 255); $__astroCompiler_M[$t219 + 2] = chr(($t220 >> 16) & 255); $__astroCompiler_M[$t219 + 3] = chr(($t220 >> 24) & 255);
$t221 = (($l1 + $l0) & 0xFFFFFFFF); $t222 = $l3; if ($t221 < 0 || $t221 + 4 > $__astroCompiler_N) __oob($t221);
$__astroCompiler_M[$t221] = chr($t222 & 255); $__astroCompiler_M[$t221 + 1] = chr(($t222 >> 8) & 255); $__astroCompiler_M[$t221 + 2] = chr(($t222 >> 16) & 255); $__astroCompiler_M[$t221 + 3] = chr(($t222 >> 24) & 255);
$t223 = 0 + 1281868; if ($t223 < 0 || $t223 + 4 > $__astroCompiler_N) __oob($t223);
$l1 = ((unpack('V', $__astroCompiler_M, $t223)[1]) + 4294967295) & 0xFFFFFFFF;
$t224 = 0 + 1281868; $t225 = ($l1) ? $l1 : 4294967295; if ($t224 < 0 || $t224 + 4 > $__astroCompiler_N) __oob($t224);
$__astroCompiler_M[$t224] = chr($t225 & 255); $__astroCompiler_M[$t224 + 1] = chr(($t225 >> 8) & 255); $__astroCompiler_M[$t224 + 2] = chr(($t225 >> 16) & 255); $__astroCompiler_M[$t224 + 3] = chr(($t225 >> 24) & 255);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
