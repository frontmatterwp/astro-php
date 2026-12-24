<?php
namespace AstroPHP\Internal\Generated;
final class C1820 {
public static function f1820($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l1 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
do {
do {
do {
do {
$t0 = ($l0 < 245);
if ($t0) { break 1; }
$l2 = 0;
$t1 = 0 + 1173740; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l3 = ((((4294967248 - (unpack('V', $__astroPHP_M, $t1)[1])) & 0xFFFFFFFF) & 4294967287) + 4294967293) & 0xFFFFFFFF;
$t2 = ($l0 >= ((($l3 < 4294967232)) ? $l3 : 4294967232));
if ($t2) { break 4; }
$l2 = ($l0 + 11) & 0xFFFFFFFF;
$l3 = $l2 & 4294967288;
$t3 = 0 + 1173700; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l4 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l4 === 0);
if ($t4) { break 3; }
$l5 = 31;
$t5 = ($l0 >= 16777205);
if ($t5) { break 2; }
$l0 = __clz32(($l2 >> (8 & 31)));
$l5 = ((((($l3 >> (((38 - $l0) & 0xFFFFFFFF) & 31)) & 1) - (($l0 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 62) & 0xFFFFFFFF;
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
$t6 = 0 + 1173696; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l6 = unpack('V', $__astroPHP_M, $t6)[1];
$l3 = (($l0 < 11)) ? 16 : ((($l0 + 11) & 0xFFFFFFFF) & 504);
$l2 = $l3 >> (3 & 31);
$l0 = $l6 >> ($l2 & 31);
$t7 = (($l0 & 3) === 0);
if ($t7) { break 1; }
$l7 = ((($l0 ^ 4294967295) & 1) + $l2) & 0xFFFFFFFF;
$l0 = ($l7 << (3 & 31)) & 0xFFFFFFFF;
$l2 = ($l0 + 1173432) & 0xFFFFFFFF;
$t8 = (($l0 + 1173440) & 0xFFFFFFFF); if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l3 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l3 + 8; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l8 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = ($l2 === $l8);
if ($t10) { break 2; }
$t11 = $l8 + 12; $t12 = $l2; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l2 + 8; $t14 = $l8; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
break 3;
} while (false);
$t15 = 0 + 1173704; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = ($l3 <= (unpack('V', $__astroPHP_M, $t15)[1]));
if ($t16) { break 7; }
do {
$t17 = $l0;
if ($t17) { break 1; }
$t18 = 0 + 1173700; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l0 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = ($l0 === 0);
if ($t19) { break 8; }
$t20 = (((((__ctz32($l0)) << (2 & 31)) & 0xFFFFFFFF) + 1173288) & 0xFFFFFFFF); if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l8 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l8 + 4; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l2 = (((unpack('V', $__astroPHP_M, $t21)[1]) & 4294967288) - $l3) & 0xFFFFFFFF;
$l6 = $l8;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$t22 = $l8 + 16; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l0 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = $l0;
if ($t23) { break 1; }
$t24 = $l8 + 20; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l0 = unpack('V', $__astroPHP_M, $t24)[1];
$t25 = ($l0 === 0);
if ($t25) { break 3; }
} while (false);
$t26 = $l0 + 4; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l8 = (((unpack('V', $__astroPHP_M, $t26)[1]) & 4294967288) - $l3) & 0xFFFFFFFF;
$t27 = $l8;
$l8 = (int)(($l8 < $l2));
$l2 = ($l8) ? $t27 : $l2;
$l6 = ($l8) ? $l0 : $l6;
$l8 = $l0;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t28 = $l6 + 24; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l5 = unpack('V', $__astroPHP_M, $t28)[1];
do {
do {
do {
$t29 = $l6 + 12; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l0 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = ($l0 !== $l6);
if ($t30) { break 1; }
$t31 = $l6 + 20; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l0 = unpack('V', $__astroPHP_M, $t31)[1];
$t32 = (($l6 + (($l0) ? 20 : 16)) & 0xFFFFFFFF); if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l8 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = $l8;
if ($t33) { break 2; }
$l0 = 0;
break 3;
} while (false);
$t34 = $l6 + 8; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l8 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = $l8 + 12; $t36 = $l0; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l0 + 8; $t38 = $l8; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
break 2;
} while (false);
$l7 = ($l0) ? (($l6 + 20) & 0xFFFFFFFF) : (($l6 + 16) & 0xFFFFFFFF);
while (true) {
\AstroPHP\Internal\Budget::tick();
$l9 = $l7;
$l0 = $l8;
$t39 = $l0 + 20; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l8 = unpack('V', $__astroPHP_M, $t39)[1];
$l7 = ($l8) ? (($l0 + 20) & 0xFFFFFFFF) : (($l0 + 16) & 0xFFFFFFFF);
$t40 = (($l0 + (($l8) ? 20 : 16)) & 0xFFFFFFFF); if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l8 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = $l8;
if ($t41) { continue 1; }
break;
}
$t42 = $l9; $t43 = 0; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
} while (false);
$t44 = ($l5 === 0);
if ($t44) { break 6; }
do {
do {
$t45 = $l6 + 28; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l8 = ((((unpack('V', $__astroPHP_M, $t45)[1]) << (2 & 31)) & 0xFFFFFFFF) + 1173288) & 0xFFFFFFFF;
$t46 = $l8; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$t47 = ($l6 === (unpack('V', $__astroPHP_M, $t46)[1]));
if ($t47) { break 1; }
do {
$t48 = $l5 + 16; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$t49 = ((unpack('V', $__astroPHP_M, $t48)[1]) === $l6);
if ($t49) { break 1; }
$t50 = $l5 + 20; $t51 = $l0; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l0;
if ($t52) { break 3; }
break 9;
} while (false);
$t53 = $l5 + 16; $t54 = $l0; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l0;
if ($t55) { break 2; }
break 8;
} while (false);
$t56 = $l8; $t57 = $l0; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = ($l0 === 0);
if ($t58) { break 6; }
} while (false);
$t59 = $l0 + 24; $t60 = $l5; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255); $__astroPHP_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroPHP_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroPHP_M[$t59 + 3] = chr(($t60 >> 24) & 255);
do {
$t61 = $l6 + 16; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$l8 = unpack('V', $__astroPHP_M, $t61)[1];
$t62 = ($l8 === 0);
if ($t62) { break 1; }
$t63 = $l0 + 16; $t64 = $l8; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l8 + 24; $t66 = $l0; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
} while (false);
$t67 = $l6 + 20; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$l8 = unpack('V', $__astroPHP_M, $t67)[1];
$t68 = ($l8 === 0);
if ($t68) { break 6; }
$t69 = $l0 + 20; $t70 = $l8; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l8 + 24; $t72 = $l0; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255); $__astroPHP_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroPHP_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroPHP_M[$t71 + 3] = chr(($t72 >> 24) & 255);
break 6;
} while (false);
do {
do {
$t73 = ($l0 << ($l2 & 31)) & 0xFFFFFFFF;
$l0 = (2 << ($l2 & 31)) & 0xFFFFFFFF;
$l9 = __ctz32(($t73 & ($l0 | ((0 - $l0) & 0xFFFFFFFF))));
$l2 = ($l9 << (3 & 31)) & 0xFFFFFFFF;
$l8 = ($l2 + 1173432) & 0xFFFFFFFF;
$t74 = (($l2 + 1173440) & 0xFFFFFFFF); if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$l0 = unpack('V', $__astroPHP_M, $t74)[1];
$t75 = $l0 + 8; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$l7 = unpack('V', $__astroPHP_M, $t75)[1];
$t76 = ($l8 === $l7);
if ($t76) { break 1; }
$t77 = $l7 + 12; $t78 = $l8; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$__astroPHP_M[$t77] = chr($t78 & 255); $__astroPHP_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroPHP_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroPHP_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = $l8 + 8; $t80 = $l7; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$__astroPHP_M[$t79] = chr($t80 & 255); $__astroPHP_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroPHP_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroPHP_M[$t79 + 3] = chr(($t80 >> 24) & 255);
break 2;
} while (false);
$t81 = 0 + 1173696; $t82 = $l6 & (__rotl32(4294967294, $l9)); if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$__astroPHP_M[$t81] = chr($t82 & 255); $__astroPHP_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroPHP_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroPHP_M[$t81 + 3] = chr(($t82 >> 24) & 255);
} while (false);
$t83 = $l0 + 4; $t84 = $l3 | 3; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$__astroPHP_M[$t83] = chr($t84 & 255); $__astroPHP_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroPHP_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroPHP_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$l8 = ($l2 - $l3) & 0xFFFFFFFF;
$t85 = (($l0 + $l2) & 0xFFFFFFFF); $t86 = $l8; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$__astroPHP_M[$t85] = chr($t86 & 255); $__astroPHP_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroPHP_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroPHP_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$l6 = ($l0 + $l3) & 0xFFFFFFFF;
$t87 = $l6 + 4; $t88 = $l8 | 1; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$__astroPHP_M[$t87] = chr($t88 & 255); $__astroPHP_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroPHP_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroPHP_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = 0 + 1173704; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$l3 = unpack('V', $__astroPHP_M, $t89)[1];
$t90 = ($l3 === 0);
if ($t90) { break 3; }
$t91 = 0 + 1173712; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$l2 = unpack('V', $__astroPHP_M, $t91)[1];
do {
do {
$t92 = 0 + 1173696; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$l7 = unpack('V', $__astroPHP_M, $t92)[1];
$l9 = (1 << (($l3 >> (3 & 31)) & 31)) & 0xFFFFFFFF;
$t93 = $l7 & $l9;
if ($t93) { break 1; }
$t94 = 0 + 1173696; $t95 = $l7 | $l9; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255); $__astroPHP_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroPHP_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroPHP_M[$t94 + 3] = chr(($t95 >> 24) & 255);
$l3 = (($l3 & 4294967288) + 1173432) & 0xFFFFFFFF;
$l7 = $l3;
break 2;
} while (false);
$l3 = $l3 & 4294967288;
$l7 = ($l3 + 1173432) & 0xFFFFFFFF;
$t96 = (($l3 + 1173440) & 0xFFFFFFFF); if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$l3 = unpack('V', $__astroPHP_M, $t96)[1];
} while (false);
$t97 = $l7 + 8; $t98 = $l2; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$__astroPHP_M[$t97] = chr($t98 & 255); $__astroPHP_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroPHP_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroPHP_M[$t97 + 3] = chr(($t98 >> 24) & 255);
$t99 = $l3 + 12; $t100 = $l2; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255); $__astroPHP_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroPHP_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroPHP_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$t101 = $l2 + 12; $t102 = $l7; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$__astroPHP_M[$t101] = chr($t102 & 255); $__astroPHP_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroPHP_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroPHP_M[$t101 + 3] = chr(($t102 >> 24) & 255);
$t103 = $l2 + 8; $t104 = $l3; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$__astroPHP_M[$t103] = chr($t104 & 255); $__astroPHP_M[$t103 + 1] = chr(($t104 >> 8) & 255); $__astroPHP_M[$t103 + 2] = chr(($t104 >> 16) & 255); $__astroPHP_M[$t103 + 3] = chr(($t104 >> 24) & 255);
break 3;
} while (false);
$t105 = 0 + 1173696; $t106 = $l6 & (__rotl32(4294967294, $l7)); if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$__astroPHP_M[$t105] = chr($t106 & 255); $__astroPHP_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroPHP_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroPHP_M[$t105 + 3] = chr(($t106 >> 24) & 255);
} while (false);
$l2 = ($l3 + 8) & 0xFFFFFFFF;
$t107 = $l3 + 4; $t108 = $l0 | 3; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$__astroPHP_M[$t107] = chr($t108 & 255); $__astroPHP_M[$t107 + 1] = chr(($t108 >> 8) & 255); $__astroPHP_M[$t107 + 2] = chr(($t108 >> 16) & 255); $__astroPHP_M[$t107 + 3] = chr(($t108 >> 24) & 255);
$l0 = ($l3 + $l0) & 0xFFFFFFFF;
$t109 = $l0 + 4; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$t110 = $l0 + 4; $t111 = (unpack('V', $__astroPHP_M, $t109)[1]) | 1; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$__astroPHP_M[$t110] = chr($t111 & 255); $__astroPHP_M[$t110 + 1] = chr(($t111 >> 8) & 255); $__astroPHP_M[$t110 + 2] = chr(($t111 >> 16) & 255); $__astroPHP_M[$t110 + 3] = chr(($t111 >> 24) & 255);
break 6;
} while (false);
$l2 = ($l0 + 8) & 0xFFFFFFFF;
$t112 = 0 + 1173712; $t113 = $l6; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$__astroPHP_M[$t112] = chr($t113 & 255); $__astroPHP_M[$t112 + 1] = chr(($t113 >> 8) & 255); $__astroPHP_M[$t112 + 2] = chr(($t113 >> 16) & 255); $__astroPHP_M[$t112 + 3] = chr(($t113 >> 24) & 255);
$t114 = 0 + 1173704; $t115 = $l8; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$__astroPHP_M[$t114] = chr($t115 & 255); $__astroPHP_M[$t114 + 1] = chr(($t115 >> 8) & 255); $__astroPHP_M[$t114 + 2] = chr(($t115 >> 16) & 255); $__astroPHP_M[$t114 + 3] = chr(($t115 >> 24) & 255);
break 5;
} while (false);
$t116 = 0 + 1173700; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$t117 = $l6 + 28; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$t118 = 0 + 1173700; $t119 = (unpack('V', $__astroPHP_M, $t116)[1]) & (__rotl32(4294967294, (unpack('V', $__astroPHP_M, $t117)[1]))); if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$__astroPHP_M[$t118] = chr($t119 & 255); $__astroPHP_M[$t118 + 1] = chr(($t119 >> 8) & 255); $__astroPHP_M[$t118 + 2] = chr(($t119 >> 16) & 255); $__astroPHP_M[$t118 + 3] = chr(($t119 >> 24) & 255);
} while (false);
do {
do {
do {
$t120 = ($l2 < 16);
if ($t120) { break 1; }
$t121 = $l6 + 4; $t122 = $l3 | 3; if ($t121 < 0 || $t121 + 4 > $__astroPHP_N) __oob($t121);
$__astroPHP_M[$t121] = chr($t122 & 255); $__astroPHP_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroPHP_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroPHP_M[$t121 + 3] = chr(($t122 >> 24) & 255);
$l8 = ($l6 + $l3) & 0xFFFFFFFF;
$t123 = $l8 + 4; $t124 = $l2 | 1; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$__astroPHP_M[$t123] = chr($t124 & 255); $__astroPHP_M[$t123 + 1] = chr(($t124 >> 8) & 255); $__astroPHP_M[$t123 + 2] = chr(($t124 >> 16) & 255); $__astroPHP_M[$t123 + 3] = chr(($t124 >> 24) & 255);
$t125 = (($l8 + $l2) & 0xFFFFFFFF); $t126 = $l2; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$__astroPHP_M[$t125] = chr($t126 & 255); $__astroPHP_M[$t125 + 1] = chr(($t126 >> 8) & 255); $__astroPHP_M[$t125 + 2] = chr(($t126 >> 16) & 255); $__astroPHP_M[$t125 + 3] = chr(($t126 >> 24) & 255);
$t127 = 0 + 1173704; if ($t127 < 0 || $t127 + 4 > $__astroPHP_N) __oob($t127);
$l7 = unpack('V', $__astroPHP_M, $t127)[1];
$t128 = ($l7 === 0);
if ($t128) { break 2; }
$t129 = 0 + 1173712; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$l0 = unpack('V', $__astroPHP_M, $t129)[1];
do {
do {
$t130 = 0 + 1173696; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$l9 = unpack('V', $__astroPHP_M, $t130)[1];
$l5 = (1 << (($l7 >> (3 & 31)) & 31)) & 0xFFFFFFFF;
$t131 = $l9 & $l5;
if ($t131) { break 1; }
$t132 = 0 + 1173696; $t133 = $l9 | $l5; if ($t132 < 0 || $t132 + 4 > $__astroPHP_N) __oob($t132);
$__astroPHP_M[$t132] = chr($t133 & 255); $__astroPHP_M[$t132 + 1] = chr(($t133 >> 8) & 255); $__astroPHP_M[$t132 + 2] = chr(($t133 >> 16) & 255); $__astroPHP_M[$t132 + 3] = chr(($t133 >> 24) & 255);
$l7 = (($l7 & 4294967288) + 1173432) & 0xFFFFFFFF;
$l9 = $l7;
break 2;
} while (false);
$l7 = $l7 & 4294967288;
$l9 = ($l7 + 1173432) & 0xFFFFFFFF;
$t134 = (($l7 + 1173440) & 0xFFFFFFFF); if ($t134 < 0 || $t134 + 4 > $__astroPHP_N) __oob($t134);
$l7 = unpack('V', $__astroPHP_M, $t134)[1];
} while (false);
$t135 = $l9 + 8; $t136 = $l0; if ($t135 < 0 || $t135 + 4 > $__astroPHP_N) __oob($t135);
$__astroPHP_M[$t135] = chr($t136 & 255); $__astroPHP_M[$t135 + 1] = chr(($t136 >> 8) & 255); $__astroPHP_M[$t135 + 2] = chr(($t136 >> 16) & 255); $__astroPHP_M[$t135 + 3] = chr(($t136 >> 24) & 255);
$t137 = $l7 + 12; $t138 = $l0; if ($t137 < 0 || $t137 + 4 > $__astroPHP_N) __oob($t137);
$__astroPHP_M[$t137] = chr($t138 & 255); $__astroPHP_M[$t137 + 1] = chr(($t138 >> 8) & 255); $__astroPHP_M[$t137 + 2] = chr(($t138 >> 16) & 255); $__astroPHP_M[$t137 + 3] = chr(($t138 >> 24) & 255);
$t139 = $l0 + 12; $t140 = $l9; if ($t139 < 0 || $t139 + 4 > $__astroPHP_N) __oob($t139);
$__astroPHP_M[$t139] = chr($t140 & 255); $__astroPHP_M[$t139 + 1] = chr(($t140 >> 8) & 255); $__astroPHP_M[$t139 + 2] = chr(($t140 >> 16) & 255); $__astroPHP_M[$t139 + 3] = chr(($t140 >> 24) & 255);
$t141 = $l0 + 8; $t142 = $l7; if ($t141 < 0 || $t141 + 4 > $__astroPHP_N) __oob($t141);
$__astroPHP_M[$t141] = chr($t142 & 255); $__astroPHP_M[$t141 + 1] = chr(($t142 >> 8) & 255); $__astroPHP_M[$t141 + 2] = chr(($t142 >> 16) & 255); $__astroPHP_M[$t141 + 3] = chr(($t142 >> 24) & 255);
break 2;
} while (false);
$l0 = ($l2 + $l3) & 0xFFFFFFFF;
$t143 = $l6 + 4; $t144 = $l0 | 3; if ($t143 < 0 || $t143 + 4 > $__astroPHP_N) __oob($t143);
$__astroPHP_M[$t143] = chr($t144 & 255); $__astroPHP_M[$t143 + 1] = chr(($t144 >> 8) & 255); $__astroPHP_M[$t143 + 2] = chr(($t144 >> 16) & 255); $__astroPHP_M[$t143 + 3] = chr(($t144 >> 24) & 255);
$l0 = ($l6 + $l0) & 0xFFFFFFFF;
$t145 = $l0 + 4; if ($t145 < 0 || $t145 + 4 > $__astroPHP_N) __oob($t145);
$t146 = $l0 + 4; $t147 = (unpack('V', $__astroPHP_M, $t145)[1]) | 1; if ($t146 < 0 || $t146 + 4 > $__astroPHP_N) __oob($t146);
$__astroPHP_M[$t146] = chr($t147 & 255); $__astroPHP_M[$t146 + 1] = chr(($t147 >> 8) & 255); $__astroPHP_M[$t146 + 2] = chr(($t147 >> 16) & 255); $__astroPHP_M[$t146 + 3] = chr(($t147 >> 24) & 255);
break 2;
} while (false);
$t148 = 0 + 1173712; $t149 = $l8; if ($t148 < 0 || $t148 + 4 > $__astroPHP_N) __oob($t148);
$__astroPHP_M[$t148] = chr($t149 & 255); $__astroPHP_M[$t148 + 1] = chr(($t149 >> 8) & 255); $__astroPHP_M[$t148 + 2] = chr(($t149 >> 16) & 255); $__astroPHP_M[$t148 + 3] = chr(($t149 >> 24) & 255);
$t150 = 0 + 1173704; $t151 = $l2; if ($t150 < 0 || $t150 + 4 > $__astroPHP_N) __oob($t150);
$__astroPHP_M[$t150] = chr($t151 & 255); $__astroPHP_M[$t150 + 1] = chr(($t151 >> 8) & 255); $__astroPHP_M[$t150 + 2] = chr(($t151 >> 16) & 255); $__astroPHP_M[$t150 + 3] = chr(($t151 >> 24) & 255);
} while (false);
$l2 = ($l6 + 8) & 0xFFFFFFFF;
$t152 = ($l2 === 0);
if ($t152) { break 2; }
break 3;
} while (false);
$l2 = (0 - $l3) & 0xFFFFFFFF;
do {
do {
do {
do {
$t153 = (((($l5 << (2 & 31)) & 0xFFFFFFFF) + 1173288) & 0xFFFFFFFF); if ($t153 < 0 || $t153 + 4 > $__astroPHP_N) __oob($t153);
$l6 = unpack('V', $__astroPHP_M, $t153)[1];
$t154 = $l6;
if ($t154) { break 1; }
$l8 = 0;
$l0 = 0;
break 2;
} while (false);
$l8 = 0;
$l7 = ($l3 << (((($l5 === 31)) ? 0 : ((25 - ($l5 >> (1 & 31))) & 0xFFFFFFFF)) & 31)) & 0xFFFFFFFF;
$l0 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$l6 = $l6;
$t155 = $l6 + 4; if ($t155 < 0 || $t155 + 4 > $__astroPHP_N) __oob($t155);
$l9 = (unpack('V', $__astroPHP_M, $t155)[1]) & 4294967288;
$t156 = ($l9 < $l3);
if ($t156) { break 1; }
$l9 = ($l9 - $l3) & 0xFFFFFFFF;
$t157 = ($l9 >= $l2);
if ($t157) { break 1; }
$l8 = $l6;
$l2 = $l9;
$t158 = $l9;
if ($t158) { break 1; }
$l2 = 0;
$l0 = $l6;
$l8 = $l6;
break 4;
} while (false);
$t159 = $l6 + 20; if ($t159 < 0 || $t159 + 4 > $__astroPHP_N) __oob($t159);
$l9 = unpack('V', $__astroPHP_M, $t159)[1];
$t160 = (($l6 + (($l7 >> (29 & 31)) & 4)) & 0xFFFFFFFF) + 16; if ($t160 < 0 || $t160 + 4 > $__astroPHP_N) __oob($t160);
$l6 = unpack('V', $__astroPHP_M, $t160)[1];
$l0 = ($l9) ? ((($l9 !== $l6)) ? $l9 : $l0) : $l0;
$l7 = ($l7 << (1 & 31)) & 0xFFFFFFFF;
$t161 = $l6;
if ($t161) { continue 1; }
break;
}
} while (false);
do {
$t162 = $l0 | $l8;
if ($t162) { break 1; }
$l8 = 0;
$l0 = (2 << ($l5 & 31)) & 0xFFFFFFFF;
$l0 = ($l0 | ((0 - $l0) & 0xFFFFFFFF)) & $l4;
$t163 = ($l0 === 0);
if ($t163) { break 4; }
$t164 = (((((__ctz32($l0)) << (2 & 31)) & 0xFFFFFFFF) + 1173288) & 0xFFFFFFFF); if ($t164 < 0 || $t164 + 4 > $__astroPHP_N) __oob($t164);
$l0 = unpack('V', $__astroPHP_M, $t164)[1];
} while (false);
$t165 = ($l0 === 0);
if ($t165) { break 2; }
} while (false);
while (true) {
\AstroPHP\Internal\Budget::tick();
$t166 = $l0 + 4; if ($t166 < 0 || $t166 + 4 > $__astroPHP_N) __oob($t166);
$l7 = (unpack('V', $__astroPHP_M, $t166)[1]) & 4294967288;
$l6 = ($l7 - $l3) & 0xFFFFFFFF;
$l9 = (($l6 < $l2)) ? $l6 : $l2;
$l7 = (int)(($l7 < $l3));
$l5 = (($l6 >= $l2)) ? $l8 : $l0;
do {
$t167 = $l0 + 16; if ($t167 < 0 || $t167 + 4 > $__astroPHP_N) __oob($t167);
$l6 = unpack('V', $__astroPHP_M, $t167)[1];
$t168 = $l6;
if ($t168) { break 1; }
$t169 = $l0 + 20; if ($t169 < 0 || $t169 + 4 > $__astroPHP_N) __oob($t169);
$l6 = unpack('V', $__astroPHP_M, $t169)[1];
} while (false);
$l2 = ($l7) ? $l2 : $l9;
$l8 = ($l7) ? $l8 : $l5;
$l0 = $l6;
$t170 = $l6;
if ($t170) { continue 1; }
break;
}
} while (false);
$t171 = ($l8 === 0);
if ($t171) { break 1; }
do {
$t172 = 0 + 1173704; if ($t172 < 0 || $t172 + 4 > $__astroPHP_N) __oob($t172);
$l0 = unpack('V', $__astroPHP_M, $t172)[1];
$t173 = ($l0 < $l3);
if ($t173) { break 1; }
$t174 = ($l2 >= (($l0 - $l3) & 0xFFFFFFFF));
if ($t174) { break 2; }
} while (false);
$t175 = $l8 + 24; if ($t175 < 0 || $t175 + 4 > $__astroPHP_N) __oob($t175);
$l5 = unpack('V', $__astroPHP_M, $t175)[1];
do {
do {
do {
$t176 = $l8 + 12; if ($t176 < 0 || $t176 + 4 > $__astroPHP_N) __oob($t176);
$l0 = unpack('V', $__astroPHP_M, $t176)[1];
$t177 = ($l0 !== $l8);
if ($t177) { break 1; }
$t178 = $l8 + 20; if ($t178 < 0 || $t178 + 4 > $__astroPHP_N) __oob($t178);
$l0 = unpack('V', $__astroPHP_M, $t178)[1];
$t179 = (($l8 + (($l0) ? 20 : 16)) & 0xFFFFFFFF); if ($t179 < 0 || $t179 + 4 > $__astroPHP_N) __oob($t179);
$l6 = unpack('V', $__astroPHP_M, $t179)[1];
$t180 = $l6;
if ($t180) { break 2; }
$l0 = 0;
break 3;
} while (false);
$t181 = $l8 + 8; if ($t181 < 0 || $t181 + 4 > $__astroPHP_N) __oob($t181);
$l6 = unpack('V', $__astroPHP_M, $t181)[1];
$t182 = $l6 + 12; $t183 = $l0; if ($t182 < 0 || $t182 + 4 > $__astroPHP_N) __oob($t182);
$__astroPHP_M[$t182] = chr($t183 & 255); $__astroPHP_M[$t182 + 1] = chr(($t183 >> 8) & 255); $__astroPHP_M[$t182 + 2] = chr(($t183 >> 16) & 255); $__astroPHP_M[$t182 + 3] = chr(($t183 >> 24) & 255);
$t184 = $l0 + 8; $t185 = $l6; if ($t184 < 0 || $t184 + 4 > $__astroPHP_N) __oob($t184);
$__astroPHP_M[$t184] = chr($t185 & 255); $__astroPHP_M[$t184 + 1] = chr(($t185 >> 8) & 255); $__astroPHP_M[$t184 + 2] = chr(($t185 >> 16) & 255); $__astroPHP_M[$t184 + 3] = chr(($t185 >> 24) & 255);
break 2;
} while (false);
$l7 = ($l0) ? (($l8 + 20) & 0xFFFFFFFF) : (($l8 + 16) & 0xFFFFFFFF);
while (true) {
\AstroPHP\Internal\Budget::tick();
$l9 = $l7;
$l0 = $l6;
$t186 = $l0 + 20; if ($t186 < 0 || $t186 + 4 > $__astroPHP_N) __oob($t186);
$l6 = unpack('V', $__astroPHP_M, $t186)[1];
$l7 = ($l6) ? (($l0 + 20) & 0xFFFFFFFF) : (($l0 + 16) & 0xFFFFFFFF);
$t187 = (($l0 + (($l6) ? 20 : 16)) & 0xFFFFFFFF); if ($t187 < 0 || $t187 + 4 > $__astroPHP_N) __oob($t187);
$l6 = unpack('V', $__astroPHP_M, $t187)[1];
$t188 = $l6;
if ($t188) { continue 1; }
break;
}
$t189 = $l9; $t190 = 0; if ($t189 < 0 || $t189 + 4 > $__astroPHP_N) __oob($t189);
$__astroPHP_M[$t189] = chr($t190 & 255); $__astroPHP_M[$t189 + 1] = chr(($t190 >> 8) & 255); $__astroPHP_M[$t189 + 2] = chr(($t190 >> 16) & 255); $__astroPHP_M[$t189 + 3] = chr(($t190 >> 24) & 255);
} while (false);
do {
$t191 = ($l5 === 0);
if ($t191) { break 1; }
do {
do {
do {
$t192 = $l8 + 28; if ($t192 < 0 || $t192 + 4 > $__astroPHP_N) __oob($t192);
$l6 = ((((unpack('V', $__astroPHP_M, $t192)[1]) << (2 & 31)) & 0xFFFFFFFF) + 1173288) & 0xFFFFFFFF;
$t193 = $l6; if ($t193 < 0 || $t193 + 4 > $__astroPHP_N) __oob($t193);
$t194 = ($l8 === (unpack('V', $__astroPHP_M, $t193)[1]));
if ($t194) { break 1; }
do {
$t195 = $l5 + 16; if ($t195 < 0 || $t195 + 4 > $__astroPHP_N) __oob($t195);
$t196 = ((unpack('V', $__astroPHP_M, $t195)[1]) === $l8);
if ($t196) { break 1; }
$t197 = $l5 + 20; $t198 = $l0; if ($t197 < 0 || $t197 + 4 > $__astroPHP_N) __oob($t197);
$__astroPHP_M[$t197] = chr($t198 & 255); $__astroPHP_M[$t197 + 1] = chr(($t198 >> 8) & 255); $__astroPHP_M[$t197 + 2] = chr(($t198 >> 16) & 255); $__astroPHP_M[$t197 + 3] = chr(($t198 >> 24) & 255);
$t199 = $l0;
if ($t199) { break 3; }
break 5;
} while (false);
$t200 = $l5 + 16; $t201 = $l0; if ($t200 < 0 || $t200 + 4 > $__astroPHP_N) __oob($t200);
$__astroPHP_M[$t200] = chr($t201 & 255); $__astroPHP_M[$t200 + 1] = chr(($t201 >> 8) & 255); $__astroPHP_M[$t200 + 2] = chr(($t201 >> 16) & 255); $__astroPHP_M[$t200 + 3] = chr(($t201 >> 24) & 255);
$t202 = $l0;
if ($t202) { break 2; }
break 4;
} while (false);
$t203 = $l6; $t204 = $l0; if ($t203 < 0 || $t203 + 4 > $__astroPHP_N) __oob($t203);
$__astroPHP_M[$t203] = chr($t204 & 255); $__astroPHP_M[$t203 + 1] = chr(($t204 >> 8) & 255); $__astroPHP_M[$t203 + 2] = chr(($t204 >> 16) & 255); $__astroPHP_M[$t203 + 3] = chr(($t204 >> 24) & 255);
$t205 = ($l0 === 0);
if ($t205) { break 2; }
} while (false);
$t206 = $l0 + 24; $t207 = $l5; if ($t206 < 0 || $t206 + 4 > $__astroPHP_N) __oob($t206);
$__astroPHP_M[$t206] = chr($t207 & 255); $__astroPHP_M[$t206 + 1] = chr(($t207 >> 8) & 255); $__astroPHP_M[$t206 + 2] = chr(($t207 >> 16) & 255); $__astroPHP_M[$t206 + 3] = chr(($t207 >> 24) & 255);
do {
$t208 = $l8 + 16; if ($t208 < 0 || $t208 + 4 > $__astroPHP_N) __oob($t208);
$l6 = unpack('V', $__astroPHP_M, $t208)[1];
$t209 = ($l6 === 0);
if ($t209) { break 1; }
$t210 = $l0 + 16; $t211 = $l6; if ($t210 < 0 || $t210 + 4 > $__astroPHP_N) __oob($t210);
$__astroPHP_M[$t210] = chr($t211 & 255); $__astroPHP_M[$t210 + 1] = chr(($t211 >> 8) & 255); $__astroPHP_M[$t210 + 2] = chr(($t211 >> 16) & 255); $__astroPHP_M[$t210 + 3] = chr(($t211 >> 24) & 255);
$t212 = $l6 + 24; $t213 = $l0; if ($t212 < 0 || $t212 + 4 > $__astroPHP_N) __oob($t212);
$__astroPHP_M[$t212] = chr($t213 & 255); $__astroPHP_M[$t212 + 1] = chr(($t213 >> 8) & 255); $__astroPHP_M[$t212 + 2] = chr(($t213 >> 16) & 255); $__astroPHP_M[$t212 + 3] = chr(($t213 >> 24) & 255);
} while (false);
$t214 = $l8 + 20; if ($t214 < 0 || $t214 + 4 > $__astroPHP_N) __oob($t214);
$l6 = unpack('V', $__astroPHP_M, $t214)[1];
$t215 = ($l6 === 0);
if ($t215) { break 2; }
$t216 = $l0 + 20; $t217 = $l6; if ($t216 < 0 || $t216 + 4 > $__astroPHP_N) __oob($t216);
$__astroPHP_M[$t216] = chr($t217 & 255); $__astroPHP_M[$t216 + 1] = chr(($t217 >> 8) & 255); $__astroPHP_M[$t216 + 2] = chr(($t217 >> 16) & 255); $__astroPHP_M[$t216 + 3] = chr(($t217 >> 24) & 255);
$t218 = $l6 + 24; $t219 = $l0; if ($t218 < 0 || $t218 + 4 > $__astroPHP_N) __oob($t218);
$__astroPHP_M[$t218] = chr($t219 & 255); $__astroPHP_M[$t218 + 1] = chr(($t219 >> 8) & 255); $__astroPHP_M[$t218 + 2] = chr(($t219 >> 16) & 255); $__astroPHP_M[$t218 + 3] = chr(($t219 >> 24) & 255);
break 2;
} while (false);
$t220 = 0 + 1173700; if ($t220 < 0 || $t220 + 4 > $__astroPHP_N) __oob($t220);
$t221 = $l8 + 28; if ($t221 < 0 || $t221 + 4 > $__astroPHP_N) __oob($t221);
$t222 = 0 + 1173700; $t223 = (unpack('V', $__astroPHP_M, $t220)[1]) & (__rotl32(4294967294, (unpack('V', $__astroPHP_M, $t221)[1]))); if ($t222 < 0 || $t222 + 4 > $__astroPHP_N) __oob($t222);
$__astroPHP_M[$t222] = chr($t223 & 255); $__astroPHP_M[$t222 + 1] = chr(($t223 >> 8) & 255); $__astroPHP_M[$t222 + 2] = chr(($t223 >> 16) & 255); $__astroPHP_M[$t222 + 3] = chr(($t223 >> 24) & 255);
} while (false);
do {
do {
$t224 = ($l2 < 16);
if ($t224) { break 1; }
$t225 = $l8 + 4; $t226 = $l3 | 3; if ($t225 < 0 || $t225 + 4 > $__astroPHP_N) __oob($t225);
$__astroPHP_M[$t225] = chr($t226 & 255); $__astroPHP_M[$t225 + 1] = chr(($t226 >> 8) & 255); $__astroPHP_M[$t225 + 2] = chr(($t226 >> 16) & 255); $__astroPHP_M[$t225 + 3] = chr(($t226 >> 24) & 255);
$l0 = ($l8 + $l3) & 0xFFFFFFFF;
$t227 = $l0 + 4; $t228 = $l2 | 1; if ($t227 < 0 || $t227 + 4 > $__astroPHP_N) __oob($t227);
$__astroPHP_M[$t227] = chr($t228 & 255); $__astroPHP_M[$t227 + 1] = chr(($t228 >> 8) & 255); $__astroPHP_M[$t227 + 2] = chr(($t228 >> 16) & 255); $__astroPHP_M[$t227 + 3] = chr(($t228 >> 24) & 255);
$t229 = (($l0 + $l2) & 0xFFFFFFFF); $t230 = $l2; if ($t229 < 0 || $t229 + 4 > $__astroPHP_N) __oob($t229);
$__astroPHP_M[$t229] = chr($t230 & 255); $__astroPHP_M[$t229 + 1] = chr(($t230 >> 8) & 255); $__astroPHP_M[$t229 + 2] = chr(($t230 >> 16) & 255); $__astroPHP_M[$t229 + 3] = chr(($t230 >> 24) & 255);
do {
$t231 = ($l2 < 256);
if ($t231) { break 1; }
C1831::f1831($l0, $l2);
break 3;
} while (false);
do {
do {
$t232 = 0 + 1173696; if ($t232 < 0 || $t232 + 4 > $__astroPHP_N) __oob($t232);
$l6 = unpack('V', $__astroPHP_M, $t232)[1];
$l7 = (1 << (($l2 >> (3 & 31)) & 31)) & 0xFFFFFFFF;
$t233 = $l6 & $l7;
if ($t233) { break 1; }
$t234 = 0 + 1173696; $t235 = $l6 | $l7; if ($t234 < 0 || $t234 + 4 > $__astroPHP_N) __oob($t234);
$__astroPHP_M[$t234] = chr($t235 & 255); $__astroPHP_M[$t234 + 1] = chr(($t235 >> 8) & 255); $__astroPHP_M[$t234 + 2] = chr(($t235 >> 16) & 255); $__astroPHP_M[$t234 + 3] = chr(($t235 >> 24) & 255);
$l2 = (($l2 & 248) + 1173432) & 0xFFFFFFFF;
$l6 = $l2;
break 2;
} while (false);
$l2 = $l2 & 248;
$l6 = ($l2 + 1173432) & 0xFFFFFFFF;
$t236 = (($l2 + 1173440) & 0xFFFFFFFF); if ($t236 < 0 || $t236 + 4 > $__astroPHP_N) __oob($t236);
$l2 = unpack('V', $__astroPHP_M, $t236)[1];
} while (false);
$t237 = $l6 + 8; $t238 = $l0; if ($t237 < 0 || $t237 + 4 > $__astroPHP_N) __oob($t237);
$__astroPHP_M[$t237] = chr($t238 & 255); $__astroPHP_M[$t237 + 1] = chr(($t238 >> 8) & 255); $__astroPHP_M[$t237 + 2] = chr(($t238 >> 16) & 255); $__astroPHP_M[$t237 + 3] = chr(($t238 >> 24) & 255);
$t239 = $l2 + 12; $t240 = $l0; if ($t239 < 0 || $t239 + 4 > $__astroPHP_N) __oob($t239);
$__astroPHP_M[$t239] = chr($t240 & 255); $__astroPHP_M[$t239 + 1] = chr(($t240 >> 8) & 255); $__astroPHP_M[$t239 + 2] = chr(($t240 >> 16) & 255); $__astroPHP_M[$t239 + 3] = chr(($t240 >> 24) & 255);
$t241 = $l0 + 12; $t242 = $l6; if ($t241 < 0 || $t241 + 4 > $__astroPHP_N) __oob($t241);
$__astroPHP_M[$t241] = chr($t242 & 255); $__astroPHP_M[$t241 + 1] = chr(($t242 >> 8) & 255); $__astroPHP_M[$t241 + 2] = chr(($t242 >> 16) & 255); $__astroPHP_M[$t241 + 3] = chr(($t242 >> 24) & 255);
$t243 = $l0 + 8; $t244 = $l2; if ($t243 < 0 || $t243 + 4 > $__astroPHP_N) __oob($t243);
$__astroPHP_M[$t243] = chr($t244 & 255); $__astroPHP_M[$t243 + 1] = chr(($t244 >> 8) & 255); $__astroPHP_M[$t243 + 2] = chr(($t244 >> 16) & 255); $__astroPHP_M[$t243 + 3] = chr(($t244 >> 24) & 255);
break 2;
} while (false);
$l0 = ($l2 + $l3) & 0xFFFFFFFF;
$t245 = $l8 + 4; $t246 = $l0 | 3; if ($t245 < 0 || $t245 + 4 > $__astroPHP_N) __oob($t245);
$__astroPHP_M[$t245] = chr($t246 & 255); $__astroPHP_M[$t245 + 1] = chr(($t246 >> 8) & 255); $__astroPHP_M[$t245 + 2] = chr(($t246 >> 16) & 255); $__astroPHP_M[$t245 + 3] = chr(($t246 >> 24) & 255);
$l0 = ($l8 + $l0) & 0xFFFFFFFF;
$t247 = $l0 + 4; if ($t247 < 0 || $t247 + 4 > $__astroPHP_N) __oob($t247);
$t248 = $l0 + 4; $t249 = (unpack('V', $__astroPHP_M, $t247)[1]) | 1; if ($t248 < 0 || $t248 + 4 > $__astroPHP_N) __oob($t248);
$__astroPHP_M[$t248] = chr($t249 & 255); $__astroPHP_M[$t248 + 1] = chr(($t249 >> 8) & 255); $__astroPHP_M[$t248 + 2] = chr(($t249 >> 16) & 255); $__astroPHP_M[$t248 + 3] = chr(($t249 >> 24) & 255);
} while (false);
$l2 = ($l8 + 8) & 0xFFFFFFFF;
$t250 = $l2;
if ($t250) { break 2; }
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
$t251 = 0 + 1173704; if ($t251 < 0 || $t251 + 4 > $__astroPHP_N) __oob($t251);
$l0 = unpack('V', $__astroPHP_M, $t251)[1];
$t252 = ($l0 >= $l3);
if ($t252) { break 1; }
do {
$t253 = 0 + 1173708; if ($t253 < 0 || $t253 + 4 > $__astroPHP_N) __oob($t253);
$l0 = unpack('V', $__astroPHP_M, $t253)[1];
$t254 = ($l0 > $l3);
if ($t254) { break 1; }
$l2 = 0;
$t255 = 0 + 1173740; if ($t255 < 0 || $t255 + 4 > $__astroPHP_N) __oob($t255);
$l0 = unpack('V', $__astroPHP_M, $t255)[1];
C1846::f1846(($l1 + 4) & 0xFFFFFFFF, 1173748, (((($l3 + $l0) & 0xFFFFFFFF) + 47) & 0xFFFFFFFF) & ((0 - $l0) & 0xFFFFFFFF));
$t256 = $l1 + 4; if ($t256 < 0 || $t256 + 4 > $__astroPHP_N) __oob($t256);
$l6 = unpack('V', $__astroPHP_M, $t256)[1];
$t257 = ($l6 === 0);
if ($t257) { break 10; }
$t258 = $l1 + 12; if ($t258 < 0 || $t258 + 4 > $__astroPHP_N) __oob($t258);
$l5 = unpack('V', $__astroPHP_M, $t258)[1];
$t259 = 0 + 1173720; if ($t259 < 0 || $t259 + 4 > $__astroPHP_N) __oob($t259);
$t260 = $l1 + 8; if ($t260 < 0 || $t260 + 4 > $__astroPHP_N) __oob($t260);
$l9 = unpack('V', $__astroPHP_M, $t260)[1];
$l0 = ((unpack('V', $__astroPHP_M, $t259)[1]) + $l9) & 0xFFFFFFFF;
$t261 = 0 + 1173720; $t262 = $l0; if ($t261 < 0 || $t261 + 4 > $__astroPHP_N) __oob($t261);
$__astroPHP_M[$t261] = chr($t262 & 255); $__astroPHP_M[$t261 + 1] = chr(($t262 >> 8) & 255); $__astroPHP_M[$t261 + 2] = chr(($t262 >> 16) & 255); $__astroPHP_M[$t261 + 3] = chr(($t262 >> 24) & 255);
$t263 = 0 + 1173724; if ($t263 < 0 || $t263 + 4 > $__astroPHP_N) __oob($t263);
$l2 = unpack('V', $__astroPHP_M, $t263)[1];
$t264 = 0 + 1173724; $t265 = (($l2 > $l0)) ? $l2 : $l0; if ($t264 < 0 || $t264 + 4 > $__astroPHP_N) __oob($t264);
$__astroPHP_M[$t264] = chr($t265 & 255); $__astroPHP_M[$t264 + 1] = chr(($t265 >> 8) & 255); $__astroPHP_M[$t264 + 2] = chr(($t265 >> 16) & 255); $__astroPHP_M[$t264 + 3] = chr(($t265 >> 24) & 255);
do {
do {
do {
$t266 = 0 + 1173716; if ($t266 < 0 || $t266 + 4 > $__astroPHP_N) __oob($t266);
$l2 = unpack('V', $__astroPHP_M, $t266)[1];
$t267 = ($l2 === 0);
if ($t267) { break 1; }
$l0 = 1173416;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t268 = $l0; if ($t268 < 0 || $t268 + 4 > $__astroPHP_N) __oob($t268);
$l8 = unpack('V', $__astroPHP_M, $t268)[1];
$t269 = $l0 + 4; if ($t269 < 0 || $t269 + 4 > $__astroPHP_N) __oob($t269);
$l7 = unpack('V', $__astroPHP_M, $t269)[1];
$t270 = ($l6 === (($l8 + $l7) & 0xFFFFFFFF));
if ($t270) { break 3; }
$t271 = $l0 + 8; if ($t271 < 0 || $t271 + 4 > $__astroPHP_N) __oob($t271);
$l0 = unpack('V', $__astroPHP_M, $t271)[1];
$t272 = $l0;
if ($t272) { continue 1; }
break 4;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t273 = 0 + 1173732; if ($t273 < 0 || $t273 + 4 > $__astroPHP_N) __oob($t273);
$l0 = unpack('V', $__astroPHP_M, $t273)[1];
$t274 = ($l0 === 0);
if ($t274) { break 8; }
$t275 = ($l6 < $l0);
if ($t275) { break 8; }
break 10;
} while (false);
$t276 = ($l2 >= $l6);
if ($t276) { break 1; }
$t277 = ($l8 > $l2);
if ($t277) { break 1; }
$t278 = $l0 + 12; if ($t278 < 0 || $t278 + 4 > $__astroPHP_N) __oob($t278);
$l8 = unpack('V', $__astroPHP_M, $t278)[1];
$t279 = $l8 & 1;
if ($t279) { break 1; }
$t280 = (($l8 >> (1 & 31)) === $l5);
if ($t280) { break 4; }
} while (false);
$t281 = 0 + 1173732; if ($t281 < 0 || $t281 + 4 > $__astroPHP_N) __oob($t281);
$l0 = unpack('V', $__astroPHP_M, $t281)[1];
$t282 = 0 + 1173732; $t283 = (($l0 < $l6)) ? $l0 : $l6; if ($t282 < 0 || $t282 + 4 > $__astroPHP_N) __oob($t282);
$__astroPHP_M[$t282] = chr($t283 & 255); $__astroPHP_M[$t282 + 1] = chr(($t283 >> 8) & 255); $__astroPHP_M[$t282 + 2] = chr(($t283 >> 16) & 255); $__astroPHP_M[$t282 + 3] = chr(($t283 >> 24) & 255);
$l8 = ($l6 + $l9) & 0xFFFFFFFF;
$l0 = 1173416;
do {
do {
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$t284 = $l0; if ($t284 < 0 || $t284 + 4 > $__astroPHP_N) __oob($t284);
$l7 = unpack('V', $__astroPHP_M, $t284)[1];
$t285 = ($l7 === $l8);
if ($t285) { break 2; }
$t286 = $l0 + 8; if ($t286 < 0 || $t286 + 4 > $__astroPHP_N) __oob($t286);
$l0 = unpack('V', $__astroPHP_M, $t286)[1];
$t287 = $l0;
if ($t287) { continue 1; }
break 3;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t288 = $l0 + 12; if ($t288 < 0 || $t288 + 4 > $__astroPHP_N) __oob($t288);
$l8 = unpack('V', $__astroPHP_M, $t288)[1];
$t289 = $l8 & 1;
if ($t289) { break 1; }
$t290 = (($l8 >> (1 & 31)) === $l5);
if ($t290) { break 2; }
} while (false);
$l0 = 1173416;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$t291 = $l0; if ($t291 < 0 || $t291 + 4 > $__astroPHP_N) __oob($t291);
$l8 = unpack('V', $__astroPHP_M, $t291)[1];
$t292 = ($l8 > $l2);
if ($t292) { break 1; }
$t293 = $l0 + 4; if ($t293 < 0 || $t293 + 4 > $__astroPHP_N) __oob($t293);
$l8 = ($l8 + (unpack('V', $__astroPHP_M, $t293)[1])) & 0xFFFFFFFF;
$t294 = ($l2 < $l8);
if ($t294) { break 4; }
} while (false);
$t295 = $l0 + 8; if ($t295 < 0 || $t295 + 4 > $__astroPHP_N) __oob($t295);
$l0 = unpack('V', $__astroPHP_M, $t295)[1];
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t296 = $l0; $t297 = $l6; if ($t296 < 0 || $t296 + 4 > $__astroPHP_N) __oob($t296);
$__astroPHP_M[$t296] = chr($t297 & 255); $__astroPHP_M[$t296 + 1] = chr(($t297 >> 8) & 255); $__astroPHP_M[$t296 + 2] = chr(($t297 >> 16) & 255); $__astroPHP_M[$t296 + 3] = chr(($t297 >> 24) & 255);
$t298 = $l0 + 4; if ($t298 < 0 || $t298 + 4 > $__astroPHP_N) __oob($t298);
$t299 = $l0 + 4; $t300 = ((unpack('V', $__astroPHP_M, $t298)[1]) + $l9) & 0xFFFFFFFF; if ($t299 < 0 || $t299 + 4 > $__astroPHP_N) __oob($t299);
$__astroPHP_M[$t299] = chr($t300 & 255); $__astroPHP_M[$t299 + 1] = chr(($t300 >> 8) & 255); $__astroPHP_M[$t299 + 2] = chr(($t300 >> 16) & 255); $__astroPHP_M[$t299 + 3] = chr(($t300 >> 24) & 255);
$l6 = (((($l6 + 15) & 0xFFFFFFFF) & 4294967288) + 4294967288) & 0xFFFFFFFF;
$t301 = $l6 + 4; $t302 = $l3 | 3; if ($t301 < 0 || $t301 + 4 > $__astroPHP_N) __oob($t301);
$__astroPHP_M[$t301] = chr($t302 & 255); $__astroPHP_M[$t301 + 1] = chr(($t302 >> 8) & 255); $__astroPHP_M[$t301 + 2] = chr(($t302 >> 16) & 255); $__astroPHP_M[$t301 + 3] = chr(($t302 >> 24) & 255);
$l8 = (((($l7 + 15) & 0xFFFFFFFF) & 4294967288) + 4294967288) & 0xFFFFFFFF;
$l0 = ($l6 + $l3) & 0xFFFFFFFF;
$l2 = ($l8 - $l0) & 0xFFFFFFFF;
$t303 = 0 + 1173716; if ($t303 < 0 || $t303 + 4 > $__astroPHP_N) __oob($t303);
$t304 = ($l8 === (unpack('V', $__astroPHP_M, $t303)[1]));
if ($t304) { break 5; }
$t305 = 0 + 1173712; if ($t305 < 0 || $t305 + 4 > $__astroPHP_N) __oob($t305);
$t306 = ($l8 === (unpack('V', $__astroPHP_M, $t305)[1]));
if ($t306) { break 6; }
do {
$t307 = $l8 + 4; if ($t307 < 0 || $t307 + 4 > $__astroPHP_N) __oob($t307);
$l3 = unpack('V', $__astroPHP_M, $t307)[1];
$t308 = (($l3 & 3) !== 1);
if ($t308) { break 1; }
$l3 = $l3 & 4294967288;
C1825::f1825($l8, $l3);
$l2 = ($l3 + $l2) & 0xFFFFFFFF;
$l8 = ($l8 + $l3) & 0xFFFFFFFF;
$t309 = $l8 + 4; if ($t309 < 0 || $t309 + 4 > $__astroPHP_N) __oob($t309);
$l3 = unpack('V', $__astroPHP_M, $t309)[1];
} while (false);
$t310 = $l8 + 4; $t311 = $l3 & 4294967294; if ($t310 < 0 || $t310 + 4 > $__astroPHP_N) __oob($t310);
$__astroPHP_M[$t310] = chr($t311 & 255); $__astroPHP_M[$t310 + 1] = chr(($t311 >> 8) & 255); $__astroPHP_M[$t310 + 2] = chr(($t311 >> 16) & 255); $__astroPHP_M[$t310 + 3] = chr(($t311 >> 24) & 255);
$t312 = $l0 + 4; $t313 = $l2 | 1; if ($t312 < 0 || $t312 + 4 > $__astroPHP_N) __oob($t312);
$__astroPHP_M[$t312] = chr($t313 & 255); $__astroPHP_M[$t312 + 1] = chr(($t313 >> 8) & 255); $__astroPHP_M[$t312 + 2] = chr(($t313 >> 16) & 255); $__astroPHP_M[$t312 + 3] = chr(($t313 >> 24) & 255);
$t314 = (($l0 + $l2) & 0xFFFFFFFF); $t315 = $l2; if ($t314 < 0 || $t314 + 4 > $__astroPHP_N) __oob($t314);
$__astroPHP_M[$t314] = chr($t315 & 255); $__astroPHP_M[$t314 + 1] = chr(($t315 >> 8) & 255); $__astroPHP_M[$t314 + 2] = chr(($t315 >> 16) & 255); $__astroPHP_M[$t314 + 3] = chr(($t315 >> 24) & 255);
do {
$t316 = ($l2 < 256);
if ($t316) { break 1; }
C1831::f1831($l0, $l2);
break 9;
} while (false);
do {
do {
$t317 = 0 + 1173696; if ($t317 < 0 || $t317 + 4 > $__astroPHP_N) __oob($t317);
$l3 = unpack('V', $__astroPHP_M, $t317)[1];
$l8 = (1 << (($l2 >> (3 & 31)) & 31)) & 0xFFFFFFFF;
$t318 = $l3 & $l8;
if ($t318) { break 1; }
$t319 = 0 + 1173696; $t320 = $l3 | $l8; if ($t319 < 0 || $t319 + 4 > $__astroPHP_N) __oob($t319);
$__astroPHP_M[$t319] = chr($t320 & 255); $__astroPHP_M[$t319 + 1] = chr(($t320 >> 8) & 255); $__astroPHP_M[$t319 + 2] = chr(($t320 >> 16) & 255); $__astroPHP_M[$t319 + 3] = chr(($t320 >> 24) & 255);
$l2 = (($l2 & 248) + 1173432) & 0xFFFFFFFF;
$l3 = $l2;
break 2;
} while (false);
$l2 = $l2 & 248;
$l3 = ($l2 + 1173432) & 0xFFFFFFFF;
$t321 = (($l2 + 1173440) & 0xFFFFFFFF); if ($t321 < 0 || $t321 + 4 > $__astroPHP_N) __oob($t321);
$l2 = unpack('V', $__astroPHP_M, $t321)[1];
} while (false);
$t322 = $l3 + 8; $t323 = $l0; if ($t322 < 0 || $t322 + 4 > $__astroPHP_N) __oob($t322);
$__astroPHP_M[$t322] = chr($t323 & 255); $__astroPHP_M[$t322 + 1] = chr(($t323 >> 8) & 255); $__astroPHP_M[$t322 + 2] = chr(($t323 >> 16) & 255); $__astroPHP_M[$t322 + 3] = chr(($t323 >> 24) & 255);
$t324 = $l2 + 12; $t325 = $l0; if ($t324 < 0 || $t324 + 4 > $__astroPHP_N) __oob($t324);
$__astroPHP_M[$t324] = chr($t325 & 255); $__astroPHP_M[$t324 + 1] = chr(($t325 >> 8) & 255); $__astroPHP_M[$t324 + 2] = chr(($t325 >> 16) & 255); $__astroPHP_M[$t324 + 3] = chr(($t325 >> 24) & 255);
$t326 = $l0 + 12; $t327 = $l3; if ($t326 < 0 || $t326 + 4 > $__astroPHP_N) __oob($t326);
$__astroPHP_M[$t326] = chr($t327 & 255); $__astroPHP_M[$t326 + 1] = chr(($t327 >> 8) & 255); $__astroPHP_M[$t326 + 2] = chr(($t327 >> 16) & 255); $__astroPHP_M[$t326 + 3] = chr(($t327 >> 24) & 255);
$t328 = $l0 + 8; $t329 = $l2; if ($t328 < 0 || $t328 + 4 > $__astroPHP_N) __oob($t328);
$__astroPHP_M[$t328] = chr($t329 & 255); $__astroPHP_M[$t328 + 1] = chr(($t329 >> 8) & 255); $__astroPHP_M[$t328 + 2] = chr(($t329 >> 16) & 255); $__astroPHP_M[$t328 + 3] = chr(($t329 >> 24) & 255);
break 8;
} while (false);
$l0 = (($l6 + 15) & 0xFFFFFFFF) & 4294967288;
$l7 = ($l0 + 4294967288) & 0xFFFFFFFF;
$t330 = 0 + 1173716; $t331 = $l7; if ($t330 < 0 || $t330 + 4 > $__astroPHP_N) __oob($t330);
$__astroPHP_M[$t330] = chr($t331 & 255); $__astroPHP_M[$t330 + 1] = chr(($t331 >> 8) & 255); $__astroPHP_M[$t330 + 2] = chr(($t331 >> 16) & 255); $__astroPHP_M[$t330 + 3] = chr(($t331 >> 24) & 255);
$t332 = ($l6 - $l0) & 0xFFFFFFFF;
$l0 = ($l9 + 4294967256) & 0xFFFFFFFF;
$l4 = ((($t332 + $l0) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$t333 = 0 + 1173708; $t334 = $l4; if ($t333 < 0 || $t333 + 4 > $__astroPHP_N) __oob($t333);
$__astroPHP_M[$t333] = chr($t334 & 255); $__astroPHP_M[$t333 + 1] = chr(($t334 >> 8) & 255); $__astroPHP_M[$t333 + 2] = chr(($t334 >> 16) & 255); $__astroPHP_M[$t333 + 3] = chr(($t334 >> 24) & 255);
$t335 = $l7 + 4; $t336 = $l4 | 1; if ($t335 < 0 || $t335 + 4 > $__astroPHP_N) __oob($t335);
$__astroPHP_M[$t335] = chr($t336 & 255); $__astroPHP_M[$t335 + 1] = chr(($t336 >> 8) & 255); $__astroPHP_M[$t335 + 2] = chr(($t336 >> 16) & 255); $__astroPHP_M[$t335 + 3] = chr(($t336 >> 24) & 255);
$t337 = (($l6 + $l0) & 0xFFFFFFFF) + 4; $t338 = 40; if ($t337 < 0 || $t337 + 4 > $__astroPHP_N) __oob($t337);
$__astroPHP_M[$t337] = chr($t338 & 255); $__astroPHP_M[$t337 + 1] = chr(($t338 >> 8) & 255); $__astroPHP_M[$t337 + 2] = chr(($t338 >> 16) & 255); $__astroPHP_M[$t337 + 3] = chr(($t338 >> 24) & 255);
$t339 = 0 + 1173728; $t340 = 2097152; if ($t339 < 0 || $t339 + 4 > $__astroPHP_N) __oob($t339);
$__astroPHP_M[$t339] = chr($t340 & 255); $__astroPHP_M[$t339 + 1] = chr(($t340 >> 8) & 255); $__astroPHP_M[$t339 + 2] = chr(($t340 >> 16) & 255); $__astroPHP_M[$t339 + 3] = chr(($t340 >> 24) & 255);
$l0 = (((($l8 + 4294967264) & 0xFFFFFFFF) & 4294967288) + 4294967288) & 0xFFFFFFFF;
$l7 = (($l0 < (($l2 + 16) & 0xFFFFFFFF))) ? $l2 : $l0;
$t341 = $l7 + 4; $t342 = 27; if ($t341 < 0 || $t341 + 4 > $__astroPHP_N) __oob($t341);
$__astroPHP_M[$t341] = chr($t342 & 255); $__astroPHP_M[$t341 + 1] = chr(($t342 >> 8) & 255); $__astroPHP_M[$t341 + 2] = chr(($t342 >> 16) & 255); $__astroPHP_M[$t341 + 3] = chr(($t342 >> 24) & 255);
$t343 = 0 + 1173416; if ($t343 < 0 || $t343 + 8 > $__astroPHP_N) __oob($t343);
$l10 = unpack('P', $__astroPHP_M, $t343)[1];
$t344 = 0 + 1173424; if ($t344 < 0 || $t344 + 8 > $__astroPHP_N) __oob($t344);
$t345 = (($l7 + 16) & 0xFFFFFFFF); $t346 = unpack('P', $__astroPHP_M, $t344)[1]; if ($t345 < 0 || $t345 + 8 > $__astroPHP_N) __oob($t345);
__st64($__astroPHP_M, $t345, $t346);
$l0 = ($l7 + 8) & 0xFFFFFFFF;
$t347 = $l0; $t348 = $l10; if ($t347 < 0 || $t347 + 8 > $__astroPHP_N) __oob($t347);
__st64($__astroPHP_M, $t347, $t348);
$t349 = 0 + 1173428; $t350 = $l5; if ($t349 < 0 || $t349 + 4 > $__astroPHP_N) __oob($t349);
$__astroPHP_M[$t349] = chr($t350 & 255); $__astroPHP_M[$t349 + 1] = chr(($t350 >> 8) & 255); $__astroPHP_M[$t349 + 2] = chr(($t350 >> 16) & 255); $__astroPHP_M[$t349 + 3] = chr(($t350 >> 24) & 255);
$t351 = 0 + 1173420; $t352 = $l9; if ($t351 < 0 || $t351 + 4 > $__astroPHP_N) __oob($t351);
$__astroPHP_M[$t351] = chr($t352 & 255); $__astroPHP_M[$t351 + 1] = chr(($t352 >> 8) & 255); $__astroPHP_M[$t351 + 2] = chr(($t352 >> 16) & 255); $__astroPHP_M[$t351 + 3] = chr(($t352 >> 24) & 255);
$t353 = 0 + 1173416; $t354 = $l6; if ($t353 < 0 || $t353 + 4 > $__astroPHP_N) __oob($t353);
$__astroPHP_M[$t353] = chr($t354 & 255); $__astroPHP_M[$t353 + 1] = chr(($t354 >> 8) & 255); $__astroPHP_M[$t353 + 2] = chr(($t354 >> 16) & 255); $__astroPHP_M[$t353 + 3] = chr(($t354 >> 24) & 255);
$t355 = 0 + 1173424; $t356 = $l0; if ($t355 < 0 || $t355 + 4 > $__astroPHP_N) __oob($t355);
$__astroPHP_M[$t355] = chr($t356 & 255); $__astroPHP_M[$t355 + 1] = chr(($t356 >> 8) & 255); $__astroPHP_M[$t355 + 2] = chr(($t356 >> 16) & 255); $__astroPHP_M[$t355 + 3] = chr(($t356 >> 24) & 255);
$l0 = ($l7 + 28) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t357 = $l0; $t358 = 7; if ($t357 < 0 || $t357 + 4 > $__astroPHP_N) __oob($t357);
$__astroPHP_M[$t357] = chr($t358 & 255); $__astroPHP_M[$t357 + 1] = chr(($t358 >> 8) & 255); $__astroPHP_M[$t357 + 2] = chr(($t358 >> 16) & 255); $__astroPHP_M[$t357 + 3] = chr(($t358 >> 24) & 255);
$l0 = ($l0 + 4) & 0xFFFFFFFF;
$t359 = ($l0 < $l8);
if ($t359) { continue 1; }
break;
}
$t360 = ($l7 === $l2);
if ($t360) { break 9; }
$t361 = $l7 + 4; if ($t361 < 0 || $t361 + 4 > $__astroPHP_N) __oob($t361);
$t362 = $l7 + 4; $t363 = (unpack('V', $__astroPHP_M, $t361)[1]) & 4294967294; if ($t362 < 0 || $t362 + 4 > $__astroPHP_N) __oob($t362);
$__astroPHP_M[$t362] = chr($t363 & 255); $__astroPHP_M[$t362 + 1] = chr(($t363 >> 8) & 255); $__astroPHP_M[$t362 + 2] = chr(($t363 >> 16) & 255); $__astroPHP_M[$t362 + 3] = chr(($t363 >> 24) & 255);
$l0 = ($l7 - $l2) & 0xFFFFFFFF;
$t364 = $l2 + 4; $t365 = $l0 | 1; if ($t364 < 0 || $t364 + 4 > $__astroPHP_N) __oob($t364);
$__astroPHP_M[$t364] = chr($t365 & 255); $__astroPHP_M[$t364 + 1] = chr(($t365 >> 8) & 255); $__astroPHP_M[$t364 + 2] = chr(($t365 >> 16) & 255); $__astroPHP_M[$t364 + 3] = chr(($t365 >> 24) & 255);
$t366 = $l7; $t367 = $l0; if ($t366 < 0 || $t366 + 4 > $__astroPHP_N) __oob($t366);
$__astroPHP_M[$t366] = chr($t367 & 255); $__astroPHP_M[$t366 + 1] = chr(($t367 >> 8) & 255); $__astroPHP_M[$t366 + 2] = chr(($t367 >> 16) & 255); $__astroPHP_M[$t366 + 3] = chr(($t367 >> 24) & 255);
do {
$t368 = ($l0 < 256);
if ($t368) { break 1; }
C1831::f1831($l2, $l0);
break 10;
} while (false);
do {
do {
$t369 = 0 + 1173696; if ($t369 < 0 || $t369 + 4 > $__astroPHP_N) __oob($t369);
$l8 = unpack('V', $__astroPHP_M, $t369)[1];
$l6 = (1 << (($l0 >> (3 & 31)) & 31)) & 0xFFFFFFFF;
$t370 = $l8 & $l6;
if ($t370) { break 1; }
$t371 = 0 + 1173696; $t372 = $l8 | $l6; if ($t371 < 0 || $t371 + 4 > $__astroPHP_N) __oob($t371);
$__astroPHP_M[$t371] = chr($t372 & 255); $__astroPHP_M[$t371 + 1] = chr(($t372 >> 8) & 255); $__astroPHP_M[$t371 + 2] = chr(($t372 >> 16) & 255); $__astroPHP_M[$t371 + 3] = chr(($t372 >> 24) & 255);
$l0 = (($l0 & 248) + 1173432) & 0xFFFFFFFF;
$l8 = $l0;
break 2;
} while (false);
$l0 = $l0 & 248;
$l8 = ($l0 + 1173432) & 0xFFFFFFFF;
$t373 = (($l0 + 1173440) & 0xFFFFFFFF); if ($t373 < 0 || $t373 + 4 > $__astroPHP_N) __oob($t373);
$l0 = unpack('V', $__astroPHP_M, $t373)[1];
} while (false);
$t374 = $l8 + 8; $t375 = $l2; if ($t374 < 0 || $t374 + 4 > $__astroPHP_N) __oob($t374);
$__astroPHP_M[$t374] = chr($t375 & 255); $__astroPHP_M[$t374 + 1] = chr(($t375 >> 8) & 255); $__astroPHP_M[$t374 + 2] = chr(($t375 >> 16) & 255); $__astroPHP_M[$t374 + 3] = chr(($t375 >> 24) & 255);
$t376 = $l0 + 12; $t377 = $l2; if ($t376 < 0 || $t376 + 4 > $__astroPHP_N) __oob($t376);
$__astroPHP_M[$t376] = chr($t377 & 255); $__astroPHP_M[$t376 + 1] = chr(($t377 >> 8) & 255); $__astroPHP_M[$t376 + 2] = chr(($t377 >> 16) & 255); $__astroPHP_M[$t376 + 3] = chr(($t377 >> 24) & 255);
$t378 = $l2 + 12; $t379 = $l8; if ($t378 < 0 || $t378 + 4 > $__astroPHP_N) __oob($t378);
$__astroPHP_M[$t378] = chr($t379 & 255); $__astroPHP_M[$t378 + 1] = chr(($t379 >> 8) & 255); $__astroPHP_M[$t378 + 2] = chr(($t379 >> 16) & 255); $__astroPHP_M[$t378 + 3] = chr(($t379 >> 24) & 255);
$t380 = $l2 + 8; $t381 = $l0; if ($t380 < 0 || $t380 + 4 > $__astroPHP_N) __oob($t380);
$__astroPHP_M[$t380] = chr($t381 & 255); $__astroPHP_M[$t380 + 1] = chr(($t381 >> 8) & 255); $__astroPHP_M[$t380 + 2] = chr(($t381 >> 16) & 255); $__astroPHP_M[$t380 + 3] = chr(($t381 >> 24) & 255);
break 9;
} while (false);
$l2 = ($l0 - $l3) & 0xFFFFFFFF;
$t382 = 0 + 1173708; $t383 = $l2; if ($t382 < 0 || $t382 + 4 > $__astroPHP_N) __oob($t382);
$__astroPHP_M[$t382] = chr($t383 & 255); $__astroPHP_M[$t382 + 1] = chr(($t383 >> 8) & 255); $__astroPHP_M[$t382 + 2] = chr(($t383 >> 16) & 255); $__astroPHP_M[$t382 + 3] = chr(($t383 >> 24) & 255);
$t384 = 0 + 1173716; if ($t384 < 0 || $t384 + 4 > $__astroPHP_N) __oob($t384);
$l0 = unpack('V', $__astroPHP_M, $t384)[1];
$l8 = ($l0 + $l3) & 0xFFFFFFFF;
$t385 = 0 + 1173716; $t386 = $l8; if ($t385 < 0 || $t385 + 4 > $__astroPHP_N) __oob($t385);
$__astroPHP_M[$t385] = chr($t386 & 255); $__astroPHP_M[$t385 + 1] = chr(($t386 >> 8) & 255); $__astroPHP_M[$t385 + 2] = chr(($t386 >> 16) & 255); $__astroPHP_M[$t385 + 3] = chr(($t386 >> 24) & 255);
$t387 = $l8 + 4; $t388 = $l2 | 1; if ($t387 < 0 || $t387 + 4 > $__astroPHP_N) __oob($t387);
$__astroPHP_M[$t387] = chr($t388 & 255); $__astroPHP_M[$t387 + 1] = chr(($t388 >> 8) & 255); $__astroPHP_M[$t387 + 2] = chr(($t388 >> 16) & 255); $__astroPHP_M[$t387 + 3] = chr(($t388 >> 24) & 255);
$t389 = $l0 + 4; $t390 = $l3 | 3; if ($t389 < 0 || $t389 + 4 > $__astroPHP_N) __oob($t389);
$__astroPHP_M[$t389] = chr($t390 & 255); $__astroPHP_M[$t389 + 1] = chr(($t390 >> 8) & 255); $__astroPHP_M[$t389 + 2] = chr(($t390 >> 16) & 255); $__astroPHP_M[$t389 + 3] = chr(($t390 >> 24) & 255);
$l2 = ($l0 + 8) & 0xFFFFFFFF;
break 9;
} while (false);
$t391 = 0 + 1173712; if ($t391 < 0 || $t391 + 4 > $__astroPHP_N) __oob($t391);
$l2 = unpack('V', $__astroPHP_M, $t391)[1];
do {
do {
$l8 = ($l0 - $l3) & 0xFFFFFFFF;
$t392 = ($l8 > 15);
if ($t392) { break 1; }
$t393 = 0 + 1173712; $t394 = 0; if ($t393 < 0 || $t393 + 4 > $__astroPHP_N) __oob($t393);
$__astroPHP_M[$t393] = chr($t394 & 255); $__astroPHP_M[$t393 + 1] = chr(($t394 >> 8) & 255); $__astroPHP_M[$t393 + 2] = chr(($t394 >> 16) & 255); $__astroPHP_M[$t393 + 3] = chr(($t394 >> 24) & 255);
$t395 = 0 + 1173704; $t396 = 0; if ($t395 < 0 || $t395 + 4 > $__astroPHP_N) __oob($t395);
$__astroPHP_M[$t395] = chr($t396 & 255); $__astroPHP_M[$t395 + 1] = chr(($t396 >> 8) & 255); $__astroPHP_M[$t395 + 2] = chr(($t396 >> 16) & 255); $__astroPHP_M[$t395 + 3] = chr(($t396 >> 24) & 255);
$t397 = $l2 + 4; $t398 = $l0 | 3; if ($t397 < 0 || $t397 + 4 > $__astroPHP_N) __oob($t397);
$__astroPHP_M[$t397] = chr($t398 & 255); $__astroPHP_M[$t397 + 1] = chr(($t398 >> 8) & 255); $__astroPHP_M[$t397 + 2] = chr(($t398 >> 16) & 255); $__astroPHP_M[$t397 + 3] = chr(($t398 >> 24) & 255);
$l0 = ($l2 + $l0) & 0xFFFFFFFF;
$t399 = $l0 + 4; if ($t399 < 0 || $t399 + 4 > $__astroPHP_N) __oob($t399);
$t400 = $l0 + 4; $t401 = (unpack('V', $__astroPHP_M, $t399)[1]) | 1; if ($t400 < 0 || $t400 + 4 > $__astroPHP_N) __oob($t400);
$__astroPHP_M[$t400] = chr($t401 & 255); $__astroPHP_M[$t400 + 1] = chr(($t401 >> 8) & 255); $__astroPHP_M[$t400 + 2] = chr(($t401 >> 16) & 255); $__astroPHP_M[$t400 + 3] = chr(($t401 >> 24) & 255);
break 2;
} while (false);
$t402 = 0 + 1173704; $t403 = $l8; if ($t402 < 0 || $t402 + 4 > $__astroPHP_N) __oob($t402);
$__astroPHP_M[$t402] = chr($t403 & 255); $__astroPHP_M[$t402 + 1] = chr(($t403 >> 8) & 255); $__astroPHP_M[$t402 + 2] = chr(($t403 >> 16) & 255); $__astroPHP_M[$t402 + 3] = chr(($t403 >> 24) & 255);
$l6 = ($l2 + $l3) & 0xFFFFFFFF;
$t404 = 0 + 1173712; $t405 = $l6; if ($t404 < 0 || $t404 + 4 > $__astroPHP_N) __oob($t404);
$__astroPHP_M[$t404] = chr($t405 & 255); $__astroPHP_M[$t404 + 1] = chr(($t405 >> 8) & 255); $__astroPHP_M[$t404 + 2] = chr(($t405 >> 16) & 255); $__astroPHP_M[$t404 + 3] = chr(($t405 >> 24) & 255);
$t406 = $l6 + 4; $t407 = $l8 | 1; if ($t406 < 0 || $t406 + 4 > $__astroPHP_N) __oob($t406);
$__astroPHP_M[$t406] = chr($t407 & 255); $__astroPHP_M[$t406 + 1] = chr(($t407 >> 8) & 255); $__astroPHP_M[$t406 + 2] = chr(($t407 >> 16) & 255); $__astroPHP_M[$t406 + 3] = chr(($t407 >> 24) & 255);
$t408 = (($l2 + $l0) & 0xFFFFFFFF); $t409 = $l8; if ($t408 < 0 || $t408 + 4 > $__astroPHP_N) __oob($t408);
$__astroPHP_M[$t408] = chr($t409 & 255); $__astroPHP_M[$t408 + 1] = chr(($t409 >> 8) & 255); $__astroPHP_M[$t408 + 2] = chr(($t409 >> 16) & 255); $__astroPHP_M[$t408 + 3] = chr(($t409 >> 24) & 255);
$t410 = $l2 + 4; $t411 = $l3 | 3; if ($t410 < 0 || $t410 + 4 > $__astroPHP_N) __oob($t410);
$__astroPHP_M[$t410] = chr($t411 & 255); $__astroPHP_M[$t410 + 1] = chr(($t411 >> 8) & 255); $__astroPHP_M[$t410 + 2] = chr(($t411 >> 16) & 255); $__astroPHP_M[$t410 + 3] = chr(($t411 >> 24) & 255);
} while (false);
$l2 = ($l2 + 8) & 0xFFFFFFFF;
break 8;
} while (false);
$t412 = $l0 + 4; $t413 = ($l7 + $l9) & 0xFFFFFFFF; if ($t412 < 0 || $t412 + 4 > $__astroPHP_N) __oob($t412);
$__astroPHP_M[$t412] = chr($t413 & 255); $__astroPHP_M[$t412 + 1] = chr(($t413 >> 8) & 255); $__astroPHP_M[$t412 + 2] = chr(($t413 >> 16) & 255); $__astroPHP_M[$t412 + 3] = chr(($t413 >> 24) & 255);
$t414 = 0 + 1173716; if ($t414 < 0 || $t414 + 4 > $__astroPHP_N) __oob($t414);
$l0 = unpack('V', $__astroPHP_M, $t414)[1];
$l2 = (($l0 + 15) & 0xFFFFFFFF) & 4294967288;
$l8 = ($l2 + 4294967288) & 0xFFFFFFFF;
$t415 = 0 + 1173716; $t416 = $l8; if ($t415 < 0 || $t415 + 4 > $__astroPHP_N) __oob($t415);
$__astroPHP_M[$t415] = chr($t416 & 255); $__astroPHP_M[$t415 + 1] = chr(($t416 >> 8) & 255); $__astroPHP_M[$t415 + 2] = chr(($t416 >> 16) & 255); $__astroPHP_M[$t415 + 3] = chr(($t416 >> 24) & 255);
$t417 = 0 + 1173708; if ($t417 < 0 || $t417 + 4 > $__astroPHP_N) __oob($t417);
$t418 = ($l0 - $l2) & 0xFFFFFFFF;
$l2 = ((unpack('V', $__astroPHP_M, $t417)[1]) + $l9) & 0xFFFFFFFF;
$l6 = ((($t418 + $l2) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$t419 = 0 + 1173708; $t420 = $l6; if ($t419 < 0 || $t419 + 4 > $__astroPHP_N) __oob($t419);
$__astroPHP_M[$t419] = chr($t420 & 255); $__astroPHP_M[$t419 + 1] = chr(($t420 >> 8) & 255); $__astroPHP_M[$t419 + 2] = chr(($t420 >> 16) & 255); $__astroPHP_M[$t419 + 3] = chr(($t420 >> 24) & 255);
$t421 = $l8 + 4; $t422 = $l6 | 1; if ($t421 < 0 || $t421 + 4 > $__astroPHP_N) __oob($t421);
$__astroPHP_M[$t421] = chr($t422 & 255); $__astroPHP_M[$t421 + 1] = chr(($t422 >> 8) & 255); $__astroPHP_M[$t421 + 2] = chr(($t422 >> 16) & 255); $__astroPHP_M[$t421 + 3] = chr(($t422 >> 24) & 255);
$t423 = (($l0 + $l2) & 0xFFFFFFFF) + 4; $t424 = 40; if ($t423 < 0 || $t423 + 4 > $__astroPHP_N) __oob($t423);
$__astroPHP_M[$t423] = chr($t424 & 255); $__astroPHP_M[$t423 + 1] = chr(($t424 >> 8) & 255); $__astroPHP_M[$t423 + 2] = chr(($t424 >> 16) & 255); $__astroPHP_M[$t423 + 3] = chr(($t424 >> 24) & 255);
$t425 = 0 + 1173728; $t426 = 2097152; if ($t425 < 0 || $t425 + 4 > $__astroPHP_N) __oob($t425);
$__astroPHP_M[$t425] = chr($t426 & 255); $__astroPHP_M[$t425 + 1] = chr(($t426 >> 8) & 255); $__astroPHP_M[$t425 + 2] = chr(($t426 >> 16) & 255); $__astroPHP_M[$t425 + 3] = chr(($t426 >> 24) & 255);
break 6;
} while (false);
$t427 = 0 + 1173716; $t428 = $l0; if ($t427 < 0 || $t427 + 4 > $__astroPHP_N) __oob($t427);
$__astroPHP_M[$t427] = chr($t428 & 255); $__astroPHP_M[$t427 + 1] = chr(($t428 >> 8) & 255); $__astroPHP_M[$t427 + 2] = chr(($t428 >> 16) & 255); $__astroPHP_M[$t427 + 3] = chr(($t428 >> 24) & 255);
$t429 = 0 + 1173708; if ($t429 < 0 || $t429 + 4 > $__astroPHP_N) __oob($t429);
$l2 = ((unpack('V', $__astroPHP_M, $t429)[1]) + $l2) & 0xFFFFFFFF;
$t430 = 0 + 1173708; $t431 = $l2; if ($t430 < 0 || $t430 + 4 > $__astroPHP_N) __oob($t430);
$__astroPHP_M[$t430] = chr($t431 & 255); $__astroPHP_M[$t430 + 1] = chr(($t431 >> 8) & 255); $__astroPHP_M[$t430 + 2] = chr(($t431 >> 16) & 255); $__astroPHP_M[$t430 + 3] = chr(($t431 >> 24) & 255);
$t432 = $l0 + 4; $t433 = $l2 | 1; if ($t432 < 0 || $t432 + 4 > $__astroPHP_N) __oob($t432);
$__astroPHP_M[$t432] = chr($t433 & 255); $__astroPHP_M[$t432 + 1] = chr(($t433 >> 8) & 255); $__astroPHP_M[$t432 + 2] = chr(($t433 >> 16) & 255); $__astroPHP_M[$t432 + 3] = chr(($t433 >> 24) & 255);
break 3;
} while (false);
$t434 = 0 + 1173712; $t435 = $l0; if ($t434 < 0 || $t434 + 4 > $__astroPHP_N) __oob($t434);
$__astroPHP_M[$t434] = chr($t435 & 255); $__astroPHP_M[$t434 + 1] = chr(($t435 >> 8) & 255); $__astroPHP_M[$t434 + 2] = chr(($t435 >> 16) & 255); $__astroPHP_M[$t434 + 3] = chr(($t435 >> 24) & 255);
$t436 = 0 + 1173704; if ($t436 < 0 || $t436 + 4 > $__astroPHP_N) __oob($t436);
$l2 = ((unpack('V', $__astroPHP_M, $t436)[1]) + $l2) & 0xFFFFFFFF;
$t437 = 0 + 1173704; $t438 = $l2; if ($t437 < 0 || $t437 + 4 > $__astroPHP_N) __oob($t437);
$__astroPHP_M[$t437] = chr($t438 & 255); $__astroPHP_M[$t437 + 1] = chr(($t438 >> 8) & 255); $__astroPHP_M[$t437 + 2] = chr(($t438 >> 16) & 255); $__astroPHP_M[$t437 + 3] = chr(($t438 >> 24) & 255);
$t439 = $l0 + 4; $t440 = $l2 | 1; if ($t439 < 0 || $t439 + 4 > $__astroPHP_N) __oob($t439);
$__astroPHP_M[$t439] = chr($t440 & 255); $__astroPHP_M[$t439 + 1] = chr(($t440 >> 8) & 255); $__astroPHP_M[$t439 + 2] = chr(($t440 >> 16) & 255); $__astroPHP_M[$t439 + 3] = chr(($t440 >> 24) & 255);
$t441 = (($l0 + $l2) & 0xFFFFFFFF); $t442 = $l2; if ($t441 < 0 || $t441 + 4 > $__astroPHP_N) __oob($t441);
$__astroPHP_M[$t441] = chr($t442 & 255); $__astroPHP_M[$t441 + 1] = chr(($t442 >> 8) & 255); $__astroPHP_M[$t441 + 2] = chr(($t442 >> 16) & 255); $__astroPHP_M[$t441 + 3] = chr(($t442 >> 24) & 255);
break 2;
} while (false);
$t443 = 0 + 1173732; $t444 = $l6; if ($t443 < 0 || $t443 + 4 > $__astroPHP_N) __oob($t443);
$__astroPHP_M[$t443] = chr($t444 & 255); $__astroPHP_M[$t443 + 1] = chr(($t444 >> 8) & 255); $__astroPHP_M[$t443 + 2] = chr(($t444 >> 16) & 255); $__astroPHP_M[$t443 + 3] = chr(($t444 >> 24) & 255);
break 2;
} while (false);
$l2 = ($l6 + 8) & 0xFFFFFFFF;
break 3;
} while (false);
$t445 = 0 + 1173428; $t446 = $l5; if ($t445 < 0 || $t445 + 4 > $__astroPHP_N) __oob($t445);
$__astroPHP_M[$t445] = chr($t446 & 255); $__astroPHP_M[$t445 + 1] = chr(($t446 >> 8) & 255); $__astroPHP_M[$t445 + 2] = chr(($t446 >> 16) & 255); $__astroPHP_M[$t445 + 3] = chr(($t446 >> 24) & 255);
$t447 = 0 + 1173420; $t448 = $l9; if ($t447 < 0 || $t447 + 4 > $__astroPHP_N) __oob($t447);
$__astroPHP_M[$t447] = chr($t448 & 255); $__astroPHP_M[$t447 + 1] = chr(($t448 >> 8) & 255); $__astroPHP_M[$t447 + 2] = chr(($t448 >> 16) & 255); $__astroPHP_M[$t447 + 3] = chr(($t448 >> 24) & 255);
$t449 = 0 + 1173416; $t450 = $l6; if ($t449 < 0 || $t449 + 4 > $__astroPHP_N) __oob($t449);
$__astroPHP_M[$t449] = chr($t450 & 255); $__astroPHP_M[$t449 + 1] = chr(($t450 >> 8) & 255); $__astroPHP_M[$t449 + 2] = chr(($t450 >> 16) & 255); $__astroPHP_M[$t449 + 3] = chr(($t450 >> 24) & 255);
$t451 = 0 + 1173444; $t452 = 1173432; if ($t451 < 0 || $t451 + 4 > $__astroPHP_N) __oob($t451);
$__astroPHP_M[$t451] = chr($t452 & 255); $__astroPHP_M[$t451 + 1] = chr(($t452 >> 8) & 255); $__astroPHP_M[$t451 + 2] = chr(($t452 >> 16) & 255); $__astroPHP_M[$t451 + 3] = chr(($t452 >> 24) & 255);
$t453 = 0 + 1173452; $t454 = 1173440; if ($t453 < 0 || $t453 + 4 > $__astroPHP_N) __oob($t453);
$__astroPHP_M[$t453] = chr($t454 & 255); $__astroPHP_M[$t453 + 1] = chr(($t454 >> 8) & 255); $__astroPHP_M[$t453 + 2] = chr(($t454 >> 16) & 255); $__astroPHP_M[$t453 + 3] = chr(($t454 >> 24) & 255);
$t455 = 0 + 1173440; $t456 = 1173432; if ($t455 < 0 || $t455 + 4 > $__astroPHP_N) __oob($t455);
$__astroPHP_M[$t455] = chr($t456 & 255); $__astroPHP_M[$t455 + 1] = chr(($t456 >> 8) & 255); $__astroPHP_M[$t455 + 2] = chr(($t456 >> 16) & 255); $__astroPHP_M[$t455 + 3] = chr(($t456 >> 24) & 255);
$t457 = 0 + 1173460; $t458 = 1173448; if ($t457 < 0 || $t457 + 4 > $__astroPHP_N) __oob($t457);
$__astroPHP_M[$t457] = chr($t458 & 255); $__astroPHP_M[$t457 + 1] = chr(($t458 >> 8) & 255); $__astroPHP_M[$t457 + 2] = chr(($t458 >> 16) & 255); $__astroPHP_M[$t457 + 3] = chr(($t458 >> 24) & 255);
$t459 = 0 + 1173448; $t460 = 1173440; if ($t459 < 0 || $t459 + 4 > $__astroPHP_N) __oob($t459);
$__astroPHP_M[$t459] = chr($t460 & 255); $__astroPHP_M[$t459 + 1] = chr(($t460 >> 8) & 255); $__astroPHP_M[$t459 + 2] = chr(($t460 >> 16) & 255); $__astroPHP_M[$t459 + 3] = chr(($t460 >> 24) & 255);
$t461 = 0 + 1173468; $t462 = 1173456; if ($t461 < 0 || $t461 + 4 > $__astroPHP_N) __oob($t461);
$__astroPHP_M[$t461] = chr($t462 & 255); $__astroPHP_M[$t461 + 1] = chr(($t462 >> 8) & 255); $__astroPHP_M[$t461 + 2] = chr(($t462 >> 16) & 255); $__astroPHP_M[$t461 + 3] = chr(($t462 >> 24) & 255);
$t463 = 0 + 1173456; $t464 = 1173448; if ($t463 < 0 || $t463 + 4 > $__astroPHP_N) __oob($t463);
$__astroPHP_M[$t463] = chr($t464 & 255); $__astroPHP_M[$t463 + 1] = chr(($t464 >> 8) & 255); $__astroPHP_M[$t463 + 2] = chr(($t464 >> 16) & 255); $__astroPHP_M[$t463 + 3] = chr(($t464 >> 24) & 255);
$t465 = 0 + 1173476; $t466 = 1173464; if ($t465 < 0 || $t465 + 4 > $__astroPHP_N) __oob($t465);
$__astroPHP_M[$t465] = chr($t466 & 255); $__astroPHP_M[$t465 + 1] = chr(($t466 >> 8) & 255); $__astroPHP_M[$t465 + 2] = chr(($t466 >> 16) & 255); $__astroPHP_M[$t465 + 3] = chr(($t466 >> 24) & 255);
$t467 = 0 + 1173464; $t468 = 1173456; if ($t467 < 0 || $t467 + 4 > $__astroPHP_N) __oob($t467);
$__astroPHP_M[$t467] = chr($t468 & 255); $__astroPHP_M[$t467 + 1] = chr(($t468 >> 8) & 255); $__astroPHP_M[$t467 + 2] = chr(($t468 >> 16) & 255); $__astroPHP_M[$t467 + 3] = chr(($t468 >> 24) & 255);
$t469 = 0 + 1173484; $t470 = 1173472; if ($t469 < 0 || $t469 + 4 > $__astroPHP_N) __oob($t469);
$__astroPHP_M[$t469] = chr($t470 & 255); $__astroPHP_M[$t469 + 1] = chr(($t470 >> 8) & 255); $__astroPHP_M[$t469 + 2] = chr(($t470 >> 16) & 255); $__astroPHP_M[$t469 + 3] = chr(($t470 >> 24) & 255);
$t471 = 0 + 1173472; $t472 = 1173464; if ($t471 < 0 || $t471 + 4 > $__astroPHP_N) __oob($t471);
$__astroPHP_M[$t471] = chr($t472 & 255); $__astroPHP_M[$t471 + 1] = chr(($t472 >> 8) & 255); $__astroPHP_M[$t471 + 2] = chr(($t472 >> 16) & 255); $__astroPHP_M[$t471 + 3] = chr(($t472 >> 24) & 255);
$t473 = 0 + 1173492; $t474 = 1173480; if ($t473 < 0 || $t473 + 4 > $__astroPHP_N) __oob($t473);
$__astroPHP_M[$t473] = chr($t474 & 255); $__astroPHP_M[$t473 + 1] = chr(($t474 >> 8) & 255); $__astroPHP_M[$t473 + 2] = chr(($t474 >> 16) & 255); $__astroPHP_M[$t473 + 3] = chr(($t474 >> 24) & 255);
$t475 = 0 + 1173480; $t476 = 1173472; if ($t475 < 0 || $t475 + 4 > $__astroPHP_N) __oob($t475);
$__astroPHP_M[$t475] = chr($t476 & 255); $__astroPHP_M[$t475 + 1] = chr(($t476 >> 8) & 255); $__astroPHP_M[$t475 + 2] = chr(($t476 >> 16) & 255); $__astroPHP_M[$t475 + 3] = chr(($t476 >> 24) & 255);
$t477 = 0 + 1173500; $t478 = 1173488; if ($t477 < 0 || $t477 + 4 > $__astroPHP_N) __oob($t477);
$__astroPHP_M[$t477] = chr($t478 & 255); $__astroPHP_M[$t477 + 1] = chr(($t478 >> 8) & 255); $__astroPHP_M[$t477 + 2] = chr(($t478 >> 16) & 255); $__astroPHP_M[$t477 + 3] = chr(($t478 >> 24) & 255);
$t479 = 0 + 1173488; $t480 = 1173480; if ($t479 < 0 || $t479 + 4 > $__astroPHP_N) __oob($t479);
$__astroPHP_M[$t479] = chr($t480 & 255); $__astroPHP_M[$t479 + 1] = chr(($t480 >> 8) & 255); $__astroPHP_M[$t479 + 2] = chr(($t480 >> 16) & 255); $__astroPHP_M[$t479 + 3] = chr(($t480 >> 24) & 255);
$t481 = 0 + 1173744; if ($t481 < 0 || $t481 + 4 > $__astroPHP_N) __oob($t481);
$l0 = unpack('V', $__astroPHP_M, $t481)[1];
$t482 = 0 + 1173736; $t483 = ($l0) ? $l0 : 4294967295; if ($t482 < 0 || $t482 + 4 > $__astroPHP_N) __oob($t482);
$__astroPHP_M[$t482] = chr($t483 & 255); $__astroPHP_M[$t482 + 1] = chr(($t483 >> 8) & 255); $__astroPHP_M[$t482 + 2] = chr(($t483 >> 16) & 255); $__astroPHP_M[$t482 + 3] = chr(($t483 >> 24) & 255);
$t484 = 0 + 1173508; $t485 = 1173496; if ($t484 < 0 || $t484 + 4 > $__astroPHP_N) __oob($t484);
$__astroPHP_M[$t484] = chr($t485 & 255); $__astroPHP_M[$t484 + 1] = chr(($t485 >> 8) & 255); $__astroPHP_M[$t484 + 2] = chr(($t485 >> 16) & 255); $__astroPHP_M[$t484 + 3] = chr(($t485 >> 24) & 255);
$t486 = 0 + 1173496; $t487 = 1173488; if ($t486 < 0 || $t486 + 4 > $__astroPHP_N) __oob($t486);
$__astroPHP_M[$t486] = chr($t487 & 255); $__astroPHP_M[$t486 + 1] = chr(($t487 >> 8) & 255); $__astroPHP_M[$t486 + 2] = chr(($t487 >> 16) & 255); $__astroPHP_M[$t486 + 3] = chr(($t487 >> 24) & 255);
$t488 = 0 + 1173504; $t489 = 1173496; if ($t488 < 0 || $t488 + 4 > $__astroPHP_N) __oob($t488);
$__astroPHP_M[$t488] = chr($t489 & 255); $__astroPHP_M[$t488 + 1] = chr(($t489 >> 8) & 255); $__astroPHP_M[$t488 + 2] = chr(($t489 >> 16) & 255); $__astroPHP_M[$t488 + 3] = chr(($t489 >> 24) & 255);
$t490 = 0 + 1173516; $t491 = 1173504; if ($t490 < 0 || $t490 + 4 > $__astroPHP_N) __oob($t490);
$__astroPHP_M[$t490] = chr($t491 & 255); $__astroPHP_M[$t490 + 1] = chr(($t491 >> 8) & 255); $__astroPHP_M[$t490 + 2] = chr(($t491 >> 16) & 255); $__astroPHP_M[$t490 + 3] = chr(($t491 >> 24) & 255);
$t492 = 0 + 1173512; $t493 = 1173504; if ($t492 < 0 || $t492 + 4 > $__astroPHP_N) __oob($t492);
$__astroPHP_M[$t492] = chr($t493 & 255); $__astroPHP_M[$t492 + 1] = chr(($t493 >> 8) & 255); $__astroPHP_M[$t492 + 2] = chr(($t493 >> 16) & 255); $__astroPHP_M[$t492 + 3] = chr(($t493 >> 24) & 255);
$t494 = 0 + 1173524; $t495 = 1173512; if ($t494 < 0 || $t494 + 4 > $__astroPHP_N) __oob($t494);
$__astroPHP_M[$t494] = chr($t495 & 255); $__astroPHP_M[$t494 + 1] = chr(($t495 >> 8) & 255); $__astroPHP_M[$t494 + 2] = chr(($t495 >> 16) & 255); $__astroPHP_M[$t494 + 3] = chr(($t495 >> 24) & 255);
$t496 = 0 + 1173520; $t497 = 1173512; if ($t496 < 0 || $t496 + 4 > $__astroPHP_N) __oob($t496);
$__astroPHP_M[$t496] = chr($t497 & 255); $__astroPHP_M[$t496 + 1] = chr(($t497 >> 8) & 255); $__astroPHP_M[$t496 + 2] = chr(($t497 >> 16) & 255); $__astroPHP_M[$t496 + 3] = chr(($t497 >> 24) & 255);
$t498 = 0 + 1173532; $t499 = 1173520; if ($t498 < 0 || $t498 + 4 > $__astroPHP_N) __oob($t498);
$__astroPHP_M[$t498] = chr($t499 & 255); $__astroPHP_M[$t498 + 1] = chr(($t499 >> 8) & 255); $__astroPHP_M[$t498 + 2] = chr(($t499 >> 16) & 255); $__astroPHP_M[$t498 + 3] = chr(($t499 >> 24) & 255);
$t500 = 0 + 1173528; $t501 = 1173520; if ($t500 < 0 || $t500 + 4 > $__astroPHP_N) __oob($t500);
$__astroPHP_M[$t500] = chr($t501 & 255); $__astroPHP_M[$t500 + 1] = chr(($t501 >> 8) & 255); $__astroPHP_M[$t500 + 2] = chr(($t501 >> 16) & 255); $__astroPHP_M[$t500 + 3] = chr(($t501 >> 24) & 255);
$t502 = 0 + 1173540; $t503 = 1173528; if ($t502 < 0 || $t502 + 4 > $__astroPHP_N) __oob($t502);
$__astroPHP_M[$t502] = chr($t503 & 255); $__astroPHP_M[$t502 + 1] = chr(($t503 >> 8) & 255); $__astroPHP_M[$t502 + 2] = chr(($t503 >> 16) & 255); $__astroPHP_M[$t502 + 3] = chr(($t503 >> 24) & 255);
$t504 = 0 + 1173536; $t505 = 1173528; if ($t504 < 0 || $t504 + 4 > $__astroPHP_N) __oob($t504);
$__astroPHP_M[$t504] = chr($t505 & 255); $__astroPHP_M[$t504 + 1] = chr(($t505 >> 8) & 255); $__astroPHP_M[$t504 + 2] = chr(($t505 >> 16) & 255); $__astroPHP_M[$t504 + 3] = chr(($t505 >> 24) & 255);
$t506 = 0 + 1173548; $t507 = 1173536; if ($t506 < 0 || $t506 + 4 > $__astroPHP_N) __oob($t506);
$__astroPHP_M[$t506] = chr($t507 & 255); $__astroPHP_M[$t506 + 1] = chr(($t507 >> 8) & 255); $__astroPHP_M[$t506 + 2] = chr(($t507 >> 16) & 255); $__astroPHP_M[$t506 + 3] = chr(($t507 >> 24) & 255);
$t508 = 0 + 1173544; $t509 = 1173536; if ($t508 < 0 || $t508 + 4 > $__astroPHP_N) __oob($t508);
$__astroPHP_M[$t508] = chr($t509 & 255); $__astroPHP_M[$t508 + 1] = chr(($t509 >> 8) & 255); $__astroPHP_M[$t508 + 2] = chr(($t509 >> 16) & 255); $__astroPHP_M[$t508 + 3] = chr(($t509 >> 24) & 255);
$t510 = 0 + 1173556; $t511 = 1173544; if ($t510 < 0 || $t510 + 4 > $__astroPHP_N) __oob($t510);
$__astroPHP_M[$t510] = chr($t511 & 255); $__astroPHP_M[$t510 + 1] = chr(($t511 >> 8) & 255); $__astroPHP_M[$t510 + 2] = chr(($t511 >> 16) & 255); $__astroPHP_M[$t510 + 3] = chr(($t511 >> 24) & 255);
$t512 = 0 + 1173564; $t513 = 1173552; if ($t512 < 0 || $t512 + 4 > $__astroPHP_N) __oob($t512);
$__astroPHP_M[$t512] = chr($t513 & 255); $__astroPHP_M[$t512 + 1] = chr(($t513 >> 8) & 255); $__astroPHP_M[$t512 + 2] = chr(($t513 >> 16) & 255); $__astroPHP_M[$t512 + 3] = chr(($t513 >> 24) & 255);
$t514 = 0 + 1173552; $t515 = 1173544; if ($t514 < 0 || $t514 + 4 > $__astroPHP_N) __oob($t514);
$__astroPHP_M[$t514] = chr($t515 & 255); $__astroPHP_M[$t514 + 1] = chr(($t515 >> 8) & 255); $__astroPHP_M[$t514 + 2] = chr(($t515 >> 16) & 255); $__astroPHP_M[$t514 + 3] = chr(($t515 >> 24) & 255);
$t516 = 0 + 1173560; $t517 = 1173552; if ($t516 < 0 || $t516 + 4 > $__astroPHP_N) __oob($t516);
$__astroPHP_M[$t516] = chr($t517 & 255); $__astroPHP_M[$t516 + 1] = chr(($t517 >> 8) & 255); $__astroPHP_M[$t516 + 2] = chr(($t517 >> 16) & 255); $__astroPHP_M[$t516 + 3] = chr(($t517 >> 24) & 255);
$t518 = 0 + 1173572; $t519 = 1173560; if ($t518 < 0 || $t518 + 4 > $__astroPHP_N) __oob($t518);
$__astroPHP_M[$t518] = chr($t519 & 255); $__astroPHP_M[$t518 + 1] = chr(($t519 >> 8) & 255); $__astroPHP_M[$t518 + 2] = chr(($t519 >> 16) & 255); $__astroPHP_M[$t518 + 3] = chr(($t519 >> 24) & 255);
$t520 = 0 + 1173580; $t521 = 1173568; if ($t520 < 0 || $t520 + 4 > $__astroPHP_N) __oob($t520);
$__astroPHP_M[$t520] = chr($t521 & 255); $__astroPHP_M[$t520 + 1] = chr(($t521 >> 8) & 255); $__astroPHP_M[$t520 + 2] = chr(($t521 >> 16) & 255); $__astroPHP_M[$t520 + 3] = chr(($t521 >> 24) & 255);
$t522 = 0 + 1173568; $t523 = 1173560; if ($t522 < 0 || $t522 + 4 > $__astroPHP_N) __oob($t522);
$__astroPHP_M[$t522] = chr($t523 & 255); $__astroPHP_M[$t522 + 1] = chr(($t523 >> 8) & 255); $__astroPHP_M[$t522 + 2] = chr(($t523 >> 16) & 255); $__astroPHP_M[$t522 + 3] = chr(($t523 >> 24) & 255);
$t524 = 0 + 1173576; $t525 = 1173568; if ($t524 < 0 || $t524 + 4 > $__astroPHP_N) __oob($t524);
$__astroPHP_M[$t524] = chr($t525 & 255); $__astroPHP_M[$t524 + 1] = chr(($t525 >> 8) & 255); $__astroPHP_M[$t524 + 2] = chr(($t525 >> 16) & 255); $__astroPHP_M[$t524 + 3] = chr(($t525 >> 24) & 255);
$t526 = 0 + 1173588; $t527 = 1173576; if ($t526 < 0 || $t526 + 4 > $__astroPHP_N) __oob($t526);
$__astroPHP_M[$t526] = chr($t527 & 255); $__astroPHP_M[$t526 + 1] = chr(($t527 >> 8) & 255); $__astroPHP_M[$t526 + 2] = chr(($t527 >> 16) & 255); $__astroPHP_M[$t526 + 3] = chr(($t527 >> 24) & 255);
$t528 = 0 + 1173584; $t529 = 1173576; if ($t528 < 0 || $t528 + 4 > $__astroPHP_N) __oob($t528);
$__astroPHP_M[$t528] = chr($t529 & 255); $__astroPHP_M[$t528 + 1] = chr(($t529 >> 8) & 255); $__astroPHP_M[$t528 + 2] = chr(($t529 >> 16) & 255); $__astroPHP_M[$t528 + 3] = chr(($t529 >> 24) & 255);
$t530 = 0 + 1173596; $t531 = 1173584; if ($t530 < 0 || $t530 + 4 > $__astroPHP_N) __oob($t530);
$__astroPHP_M[$t530] = chr($t531 & 255); $__astroPHP_M[$t530 + 1] = chr(($t531 >> 8) & 255); $__astroPHP_M[$t530 + 2] = chr(($t531 >> 16) & 255); $__astroPHP_M[$t530 + 3] = chr(($t531 >> 24) & 255);
$t532 = 0 + 1173592; $t533 = 1173584; if ($t532 < 0 || $t532 + 4 > $__astroPHP_N) __oob($t532);
$__astroPHP_M[$t532] = chr($t533 & 255); $__astroPHP_M[$t532 + 1] = chr(($t533 >> 8) & 255); $__astroPHP_M[$t532 + 2] = chr(($t533 >> 16) & 255); $__astroPHP_M[$t532 + 3] = chr(($t533 >> 24) & 255);
$t534 = 0 + 1173604; $t535 = 1173592; if ($t534 < 0 || $t534 + 4 > $__astroPHP_N) __oob($t534);
$__astroPHP_M[$t534] = chr($t535 & 255); $__astroPHP_M[$t534 + 1] = chr(($t535 >> 8) & 255); $__astroPHP_M[$t534 + 2] = chr(($t535 >> 16) & 255); $__astroPHP_M[$t534 + 3] = chr(($t535 >> 24) & 255);
$t536 = 0 + 1173600; $t537 = 1173592; if ($t536 < 0 || $t536 + 4 > $__astroPHP_N) __oob($t536);
$__astroPHP_M[$t536] = chr($t537 & 255); $__astroPHP_M[$t536 + 1] = chr(($t537 >> 8) & 255); $__astroPHP_M[$t536 + 2] = chr(($t537 >> 16) & 255); $__astroPHP_M[$t536 + 3] = chr(($t537 >> 24) & 255);
$t538 = 0 + 1173612; $t539 = 1173600; if ($t538 < 0 || $t538 + 4 > $__astroPHP_N) __oob($t538);
$__astroPHP_M[$t538] = chr($t539 & 255); $__astroPHP_M[$t538 + 1] = chr(($t539 >> 8) & 255); $__astroPHP_M[$t538 + 2] = chr(($t539 >> 16) & 255); $__astroPHP_M[$t538 + 3] = chr(($t539 >> 24) & 255);
$t540 = 0 + 1173608; $t541 = 1173600; if ($t540 < 0 || $t540 + 4 > $__astroPHP_N) __oob($t540);
$__astroPHP_M[$t540] = chr($t541 & 255); $__astroPHP_M[$t540 + 1] = chr(($t541 >> 8) & 255); $__astroPHP_M[$t540 + 2] = chr(($t541 >> 16) & 255); $__astroPHP_M[$t540 + 3] = chr(($t541 >> 24) & 255);
$t542 = 0 + 1173620; $t543 = 1173608; if ($t542 < 0 || $t542 + 4 > $__astroPHP_N) __oob($t542);
$__astroPHP_M[$t542] = chr($t543 & 255); $__astroPHP_M[$t542 + 1] = chr(($t543 >> 8) & 255); $__astroPHP_M[$t542 + 2] = chr(($t543 >> 16) & 255); $__astroPHP_M[$t542 + 3] = chr(($t543 >> 24) & 255);
$t544 = 0 + 1173616; $t545 = 1173608; if ($t544 < 0 || $t544 + 4 > $__astroPHP_N) __oob($t544);
$__astroPHP_M[$t544] = chr($t545 & 255); $__astroPHP_M[$t544 + 1] = chr(($t545 >> 8) & 255); $__astroPHP_M[$t544 + 2] = chr(($t545 >> 16) & 255); $__astroPHP_M[$t544 + 3] = chr(($t545 >> 24) & 255);
$t546 = 0 + 1173628; $t547 = 1173616; if ($t546 < 0 || $t546 + 4 > $__astroPHP_N) __oob($t546);
$__astroPHP_M[$t546] = chr($t547 & 255); $__astroPHP_M[$t546 + 1] = chr(($t547 >> 8) & 255); $__astroPHP_M[$t546 + 2] = chr(($t547 >> 16) & 255); $__astroPHP_M[$t546 + 3] = chr(($t547 >> 24) & 255);
$t548 = 0 + 1173624; $t549 = 1173616; if ($t548 < 0 || $t548 + 4 > $__astroPHP_N) __oob($t548);
$__astroPHP_M[$t548] = chr($t549 & 255); $__astroPHP_M[$t548 + 1] = chr(($t549 >> 8) & 255); $__astroPHP_M[$t548 + 2] = chr(($t549 >> 16) & 255); $__astroPHP_M[$t548 + 3] = chr(($t549 >> 24) & 255);
$t550 = 0 + 1173636; $t551 = 1173624; if ($t550 < 0 || $t550 + 4 > $__astroPHP_N) __oob($t550);
$__astroPHP_M[$t550] = chr($t551 & 255); $__astroPHP_M[$t550 + 1] = chr(($t551 >> 8) & 255); $__astroPHP_M[$t550 + 2] = chr(($t551 >> 16) & 255); $__astroPHP_M[$t550 + 3] = chr(($t551 >> 24) & 255);
$t552 = 0 + 1173632; $t553 = 1173624; if ($t552 < 0 || $t552 + 4 > $__astroPHP_N) __oob($t552);
$__astroPHP_M[$t552] = chr($t553 & 255); $__astroPHP_M[$t552 + 1] = chr(($t553 >> 8) & 255); $__astroPHP_M[$t552 + 2] = chr(($t553 >> 16) & 255); $__astroPHP_M[$t552 + 3] = chr(($t553 >> 24) & 255);
$t554 = 0 + 1173644; $t555 = 1173632; if ($t554 < 0 || $t554 + 4 > $__astroPHP_N) __oob($t554);
$__astroPHP_M[$t554] = chr($t555 & 255); $__astroPHP_M[$t554 + 1] = chr(($t555 >> 8) & 255); $__astroPHP_M[$t554 + 2] = chr(($t555 >> 16) & 255); $__astroPHP_M[$t554 + 3] = chr(($t555 >> 24) & 255);
$t556 = 0 + 1173652; $t557 = 1173640; if ($t556 < 0 || $t556 + 4 > $__astroPHP_N) __oob($t556);
$__astroPHP_M[$t556] = chr($t557 & 255); $__astroPHP_M[$t556 + 1] = chr(($t557 >> 8) & 255); $__astroPHP_M[$t556 + 2] = chr(($t557 >> 16) & 255); $__astroPHP_M[$t556 + 3] = chr(($t557 >> 24) & 255);
$t558 = 0 + 1173640; $t559 = 1173632; if ($t558 < 0 || $t558 + 4 > $__astroPHP_N) __oob($t558);
$__astroPHP_M[$t558] = chr($t559 & 255); $__astroPHP_M[$t558 + 1] = chr(($t559 >> 8) & 255); $__astroPHP_M[$t558 + 2] = chr(($t559 >> 16) & 255); $__astroPHP_M[$t558 + 3] = chr(($t559 >> 24) & 255);
$t560 = 0 + 1173660; $t561 = 1173648; if ($t560 < 0 || $t560 + 4 > $__astroPHP_N) __oob($t560);
$__astroPHP_M[$t560] = chr($t561 & 255); $__astroPHP_M[$t560 + 1] = chr(($t561 >> 8) & 255); $__astroPHP_M[$t560 + 2] = chr(($t561 >> 16) & 255); $__astroPHP_M[$t560 + 3] = chr(($t561 >> 24) & 255);
$t562 = 0 + 1173648; $t563 = 1173640; if ($t562 < 0 || $t562 + 4 > $__astroPHP_N) __oob($t562);
$__astroPHP_M[$t562] = chr($t563 & 255); $__astroPHP_M[$t562 + 1] = chr(($t563 >> 8) & 255); $__astroPHP_M[$t562 + 2] = chr(($t563 >> 16) & 255); $__astroPHP_M[$t562 + 3] = chr(($t563 >> 24) & 255);
$t564 = 0 + 1173668; $t565 = 1173656; if ($t564 < 0 || $t564 + 4 > $__astroPHP_N) __oob($t564);
$__astroPHP_M[$t564] = chr($t565 & 255); $__astroPHP_M[$t564 + 1] = chr(($t565 >> 8) & 255); $__astroPHP_M[$t564 + 2] = chr(($t565 >> 16) & 255); $__astroPHP_M[$t564 + 3] = chr(($t565 >> 24) & 255);
$t566 = 0 + 1173656; $t567 = 1173648; if ($t566 < 0 || $t566 + 4 > $__astroPHP_N) __oob($t566);
$__astroPHP_M[$t566] = chr($t567 & 255); $__astroPHP_M[$t566 + 1] = chr(($t567 >> 8) & 255); $__astroPHP_M[$t566 + 2] = chr(($t567 >> 16) & 255); $__astroPHP_M[$t566 + 3] = chr(($t567 >> 24) & 255);
$t568 = 0 + 1173676; $t569 = 1173664; if ($t568 < 0 || $t568 + 4 > $__astroPHP_N) __oob($t568);
$__astroPHP_M[$t568] = chr($t569 & 255); $__astroPHP_M[$t568 + 1] = chr(($t569 >> 8) & 255); $__astroPHP_M[$t568 + 2] = chr(($t569 >> 16) & 255); $__astroPHP_M[$t568 + 3] = chr(($t569 >> 24) & 255);
$t570 = 0 + 1173664; $t571 = 1173656; if ($t570 < 0 || $t570 + 4 > $__astroPHP_N) __oob($t570);
$__astroPHP_M[$t570] = chr($t571 & 255); $__astroPHP_M[$t570 + 1] = chr(($t571 >> 8) & 255); $__astroPHP_M[$t570 + 2] = chr(($t571 >> 16) & 255); $__astroPHP_M[$t570 + 3] = chr(($t571 >> 24) & 255);
$t572 = 0 + 1173684; $t573 = 1173672; if ($t572 < 0 || $t572 + 4 > $__astroPHP_N) __oob($t572);
$__astroPHP_M[$t572] = chr($t573 & 255); $__astroPHP_M[$t572 + 1] = chr(($t573 >> 8) & 255); $__astroPHP_M[$t572 + 2] = chr(($t573 >> 16) & 255); $__astroPHP_M[$t572 + 3] = chr(($t573 >> 24) & 255);
$t574 = 0 + 1173672; $t575 = 1173664; if ($t574 < 0 || $t574 + 4 > $__astroPHP_N) __oob($t574);
$__astroPHP_M[$t574] = chr($t575 & 255); $__astroPHP_M[$t574 + 1] = chr(($t575 >> 8) & 255); $__astroPHP_M[$t574 + 2] = chr(($t575 >> 16) & 255); $__astroPHP_M[$t574 + 3] = chr(($t575 >> 24) & 255);
$t576 = 0 + 1173692; $t577 = 1173680; if ($t576 < 0 || $t576 + 4 > $__astroPHP_N) __oob($t576);
$__astroPHP_M[$t576] = chr($t577 & 255); $__astroPHP_M[$t576 + 1] = chr(($t577 >> 8) & 255); $__astroPHP_M[$t576 + 2] = chr(($t577 >> 16) & 255); $__astroPHP_M[$t576 + 3] = chr(($t577 >> 24) & 255);
$t578 = 0 + 1173680; $t579 = 1173672; if ($t578 < 0 || $t578 + 4 > $__astroPHP_N) __oob($t578);
$__astroPHP_M[$t578] = chr($t579 & 255); $__astroPHP_M[$t578 + 1] = chr(($t579 >> 8) & 255); $__astroPHP_M[$t578 + 2] = chr(($t579 >> 16) & 255); $__astroPHP_M[$t578 + 3] = chr(($t579 >> 24) & 255);
$l0 = (($l6 + 15) & 0xFFFFFFFF) & 4294967288;
$l2 = ($l0 + 4294967288) & 0xFFFFFFFF;
$t580 = 0 + 1173716; $t581 = $l2; if ($t580 < 0 || $t580 + 4 > $__astroPHP_N) __oob($t580);
$__astroPHP_M[$t580] = chr($t581 & 255); $__astroPHP_M[$t580 + 1] = chr(($t581 >> 8) & 255); $__astroPHP_M[$t580 + 2] = chr(($t581 >> 16) & 255); $__astroPHP_M[$t580 + 3] = chr(($t581 >> 24) & 255);
$t582 = 0 + 1173688; $t583 = 1173680; if ($t582 < 0 || $t582 + 4 > $__astroPHP_N) __oob($t582);
$__astroPHP_M[$t582] = chr($t583 & 255); $__astroPHP_M[$t582 + 1] = chr(($t583 >> 8) & 255); $__astroPHP_M[$t582 + 2] = chr(($t583 >> 16) & 255); $__astroPHP_M[$t582 + 3] = chr(($t583 >> 24) & 255);
$t584 = ($l6 - $l0) & 0xFFFFFFFF;
$l0 = ($l9 + 4294967256) & 0xFFFFFFFF;
$l8 = ((($t584 + $l0) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$t585 = 0 + 1173708; $t586 = $l8; if ($t585 < 0 || $t585 + 4 > $__astroPHP_N) __oob($t585);
$__astroPHP_M[$t585] = chr($t586 & 255); $__astroPHP_M[$t585 + 1] = chr(($t586 >> 8) & 255); $__astroPHP_M[$t585 + 2] = chr(($t586 >> 16) & 255); $__astroPHP_M[$t585 + 3] = chr(($t586 >> 24) & 255);
$t587 = $l2 + 4; $t588 = $l8 | 1; if ($t587 < 0 || $t587 + 4 > $__astroPHP_N) __oob($t587);
$__astroPHP_M[$t587] = chr($t588 & 255); $__astroPHP_M[$t587 + 1] = chr(($t588 >> 8) & 255); $__astroPHP_M[$t587 + 2] = chr(($t588 >> 16) & 255); $__astroPHP_M[$t587 + 3] = chr(($t588 >> 24) & 255);
$t589 = (($l6 + $l0) & 0xFFFFFFFF) + 4; $t590 = 40; if ($t589 < 0 || $t589 + 4 > $__astroPHP_N) __oob($t589);
$__astroPHP_M[$t589] = chr($t590 & 255); $__astroPHP_M[$t589 + 1] = chr(($t590 >> 8) & 255); $__astroPHP_M[$t589 + 2] = chr(($t590 >> 16) & 255); $__astroPHP_M[$t589 + 3] = chr(($t590 >> 24) & 255);
$t591 = 0 + 1173728; $t592 = 2097152; if ($t591 < 0 || $t591 + 4 > $__astroPHP_N) __oob($t591);
$__astroPHP_M[$t591] = chr($t592 & 255); $__astroPHP_M[$t591 + 1] = chr(($t592 >> 8) & 255); $__astroPHP_M[$t591 + 2] = chr(($t592 >> 16) & 255); $__astroPHP_M[$t591 + 3] = chr(($t592 >> 24) & 255);
} while (false);
$l2 = 0;
$t593 = 0 + 1173708; if ($t593 < 0 || $t593 + 4 > $__astroPHP_N) __oob($t593);
$l0 = unpack('V', $__astroPHP_M, $t593)[1];
$t594 = ($l0 <= $l3);
if ($t594) { break 1; }
$l2 = ($l0 - $l3) & 0xFFFFFFFF;
$t595 = 0 + 1173708; $t596 = $l2; if ($t595 < 0 || $t595 + 4 > $__astroPHP_N) __oob($t595);
$__astroPHP_M[$t595] = chr($t596 & 255); $__astroPHP_M[$t595 + 1] = chr(($t596 >> 8) & 255); $__astroPHP_M[$t595 + 2] = chr(($t596 >> 16) & 255); $__astroPHP_M[$t595 + 3] = chr(($t596 >> 24) & 255);
$t597 = 0 + 1173716; if ($t597 < 0 || $t597 + 4 > $__astroPHP_N) __oob($t597);
$l0 = unpack('V', $__astroPHP_M, $t597)[1];
$l8 = ($l0 + $l3) & 0xFFFFFFFF;
$t598 = 0 + 1173716; $t599 = $l8; if ($t598 < 0 || $t598 + 4 > $__astroPHP_N) __oob($t598);
$__astroPHP_M[$t598] = chr($t599 & 255); $__astroPHP_M[$t598 + 1] = chr(($t599 >> 8) & 255); $__astroPHP_M[$t598 + 2] = chr(($t599 >> 16) & 255); $__astroPHP_M[$t598 + 3] = chr(($t599 >> 24) & 255);
$t600 = $l8 + 4; $t601 = $l2 | 1; if ($t600 < 0 || $t600 + 4 > $__astroPHP_N) __oob($t600);
$__astroPHP_M[$t600] = chr($t601 & 255); $__astroPHP_M[$t600 + 1] = chr(($t601 >> 8) & 255); $__astroPHP_M[$t600 + 2] = chr(($t601 >> 16) & 255); $__astroPHP_M[$t600 + 3] = chr(($t601 >> 24) & 255);
$t602 = $l0 + 4; $t603 = $l3 | 3; if ($t602 < 0 || $t602 + 4 > $__astroPHP_N) __oob($t602);
$__astroPHP_M[$t602] = chr($t603 & 255); $__astroPHP_M[$t602 + 1] = chr(($t603 >> 8) & 255); $__astroPHP_M[$t602 + 2] = chr(($t603 >> 16) & 255); $__astroPHP_M[$t602 + 3] = chr(($t603 >> 24) & 255);
$l2 = ($l0 + 8) & 0xFFFFFFFF;
} while (false);
$__astroPHP_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l2;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
