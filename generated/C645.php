<?php
namespace AstroPHP\Internal\Generated;
final class C645 {
public static function f645($l0, $l1, $l2) {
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
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l0 + 288; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l11 = unpack('P', $__astroPHP_M, $t0)[1];
$l4 = ((__shru64($l11, 32)) & 0xFFFFFFFF);
$l5 = ($l11 & 0xFFFFFFFF);
do {
$t1 = $l0 + 296; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ((ord($__astroPHP_M[$t1])) === 108);
if ($t2) { break 1; }
C149::f149($l0, 108);
} while (false);
$t3 = $l0 + 292; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = $l0 + 548; $t5 = unpack('V', $__astroPHP_M, $t3)[1]; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255); $__astroPHP_M[$t4 + 1] = chr(($t5 >> 8) & 255); $__astroPHP_M[$t4 + 2] = chr(($t5 >> 16) & 255); $__astroPHP_M[$t4 + 3] = chr(($t5 >> 24) & 255);
C151::f151($l3, $l0);
$t6 = $l3; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$l11 = unpack('P', $__astroPHP_M, $t6)[1];
$t7 = $l3 + 8; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$t8 = $l0 + 296; $t9 = unpack('P', $__astroPHP_M, $t7)[1]; if ($t8 < 0 || $t8 + 8 > $__astroPHP_N) __oob($t8);
__st64($__astroPHP_M, $t8, $t9);
$t10 = $l0 + 288; $t11 = $l11; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
C188::f188($l3, $l0, 131, 100, $l5, $l4);
$t12 = $l3 + 8; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$l12 = unpack('P', $__astroPHP_M, $t12)[1];
$t13 = $l3 + 4; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l4 = unpack('V', $__astroPHP_M, $t13)[1];
$t14 = $l3; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l6 = unpack('V', $__astroPHP_M, $t14)[1];
do {
$t15 = $l3 + 16; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = ((unpack('V', $__astroPHP_M, $t15)[1]) !== 1);
if ($t16) { break 1; }
$t17 = $l3 + 20; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = $l0 + 548; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = C200::f200(1080553, 28, unpack('V', $__astroPHP_M, $t17)[1], unpack('V', $__astroPHP_M, $t18)[1]);
$l7 = $t19;
do {
$t20 = $l0 + 328; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l5 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = $l0 + 320; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = ($l5 !== (unpack('V', $__astroPHP_M, $t21)[1]));
if ($t22) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t23 = $l0 + 324; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = (((unpack('V', $__astroPHP_M, $t23)[1]) + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t25 = $l7; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l0 + 328; $t27 = ($l5 + 1) & 0xFFFFFFFF; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
} while (false);
do {
$t28 = $l0 + 296; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$t29 = ((ord($__astroPHP_M[$t28])) === 131);
if ($t29) { break 1; }
C149::f149($l0, 131);
} while (false);
$t30 = $l0 + 292; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = $l0 + 548; $t32 = unpack('V', $__astroPHP_M, $t30)[1]; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
C151::f151($l3, $l0);
$t33 = $l3; if ($t33 < 0 || $t33 + 8 > $__astroPHP_N) __oob($t33);
$l11 = unpack('P', $__astroPHP_M, $t33)[1];
$t34 = $l3 + 8; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
$t35 = $l0 + 296; $t36 = unpack('P', $__astroPHP_M, $t34)[1]; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
__st64($__astroPHP_M, $t35, $t36);
$t37 = $l0 + 288; $t38 = $l11; if ($t37 < 0 || $t37 + 8 > $__astroPHP_N) __oob($t37);
__st64($__astroPHP_M, $t37, $t38);
do {
$t39 = ($l4 === 1);
if ($t39) { break 1; }
$t40 = $l0 + 548; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = C799::f799($l1, unpack('V', $__astroPHP_M, $t40)[1]);
$l7 = $t41;
do {
$t42 = $l0 + 328; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l5 = unpack('V', $__astroPHP_M, $t42)[1];
$t43 = $l0 + 320; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = ($l5 !== (unpack('V', $__astroPHP_M, $t43)[1]));
if ($t44) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t45 = $l0 + 324; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = (((unpack('V', $__astroPHP_M, $t45)[1]) + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t47 = $l7; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
$t48 = $l0 + 328; $t49 = ($l5 + 1) & 0xFFFFFFFF; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
} while (false);
do {
do {
do {
$t50 = C602::f602($l0);
$l7 = $t50;
$t51 = ($l7 === 0);
if ($t51) { break 1; }
$t52 = $l0 + 288; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
$l11 = unpack('P', $__astroPHP_M, $t52)[1];
do {
do {
do {
$t53 = $l0 + 296; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
$l5 = (((unpack('P', $__astroPHP_M, $t53)[1]) & 0xFFFFFFFF)) & 255;
$t54 = ($l5 !== 100);
if ($t54) { break 1; }
$t55 = $l0 + 548; $t56 = __shru64($l11, 32); if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
C151::f151($l3, $l0);
$t57 = $l3; if ($t57 < 0 || $t57 + 8 > $__astroPHP_N) __oob($t57);
$l11 = unpack('P', $__astroPHP_M, $t57)[1];
$t58 = $l3 + 8; if ($t58 < 0 || $t58 + 8 > $__astroPHP_N) __oob($t58);
$l13 = unpack('P', $__astroPHP_M, $t58)[1];
break 2;
} while (false);
$t59 = ($l5 !== 134);
if ($t59) { break 2; }
$t60 = $l0 + 548; $t61 = __shru64($l11, 32); if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
C151::f151($l3, $l0);
$t62 = $l3; if ($t62 < 0 || $t62 + 8 > $__astroPHP_N) __oob($t62);
$l11 = unpack('P', $__astroPHP_M, $t62)[1];
$t63 = $l3 + 8; if ($t63 < 0 || $t63 + 8 > $__astroPHP_N) __oob($t63);
$l13 = unpack('P', $__astroPHP_M, $t63)[1];
} while (false);
$t64 = $l0 + 288; $t65 = $l11; if ($t64 < 0 || $t64 + 8 > $__astroPHP_N) __oob($t64);
__st64($__astroPHP_M, $t64, $t65);
$t66 = $l0 + 296; $t67 = $l13; if ($t66 < 0 || $t66 + 8 > $__astroPHP_N) __oob($t66);
__st64($__astroPHP_M, $t66, $t67);
} while (false);
$t68 = $l0 + 548; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$l8 = unpack('V', $__astroPHP_M, $t68)[1];
do {
do {
$t69 = $l0 + 544; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$l9 = unpack('V', $__astroPHP_M, $t69)[1];
$t70 = $l9 + 8; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$l5 = unpack('V', $__astroPHP_M, $t70)[1];
$t71 = $l5 + 16; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$l10 = unpack('V', $__astroPHP_M, $t71)[1];
$t72 = ($l10 >= 36);
if ($t72) { break 1; }
$l0 = 0;
break 2;
} while (false);
$l0 = 0;
$l10 = (($l10 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t73 = $l5; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$t74 = ($l10 < (unpack('V', $__astroPHP_M, $t73)[1]));
if ($t74) { break 1; }
$t75 = $l5 + 16; $t76 = $l10; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255); $__astroPHP_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroPHP_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroPHP_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$l0 = $l10;
} while (false);
$t77 = $l2 + 16; if ($t77 < 0 || $t77 + 2 > $__astroPHP_N) __oob($t77);
$l5 = (ord($__astroPHP_M[$t77]) | (ord($__astroPHP_M[$t77 + 1]) << 8));
$l2 = $l0;
$l0 = $l2;
do {
$t78 = $l2;
if ($t78) { break 1; }
$t79 = C1786::f1786($l9, 4, 36);
$l0 = $t79;
} while (false);
$l0 = $l0;
$t80 = ($l0 === 0);
if ($t80) { break 3; }
$t81 = $l0 + 28; $t82 = 4294967295; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$__astroPHP_M[$t81] = chr($t82 & 255); $__astroPHP_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroPHP_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroPHP_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l0 + 24; $t84 = $l7; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$__astroPHP_M[$t83] = chr($t84 & 255); $__astroPHP_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroPHP_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroPHP_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l0 + 16; $t86 = $l12; if ($t85 < 0 || $t85 + 8 > $__astroPHP_N) __oob($t85);
__st64($__astroPHP_M, $t85, $t86);
$t87 = $l0 + 12; $t88 = $l4; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$__astroPHP_M[$t87] = chr($t88 & 255); $__astroPHP_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroPHP_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroPHP_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = $l0 + 8; $t90 = $l6; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255); $__astroPHP_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroPHP_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroPHP_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l0 + 4; $t92 = $l8; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255); $__astroPHP_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroPHP_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroPHP_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l0; $t94 = $l1; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$__astroPHP_M[$t93] = chr($t94 & 255); $__astroPHP_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroPHP_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroPHP_M[$t93 + 3] = chr(($t94 >> 24) & 255);
$t95 = $l0 + 33; $t96 = ($l5 >> (4 & 31)) & 1; if ($t95 < 0 || $t95 + 1 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255);
$t97 = $l0 + 32; $t98 = ($l5 >> (5 & 31)) & 1; if ($t97 < 0 || $t97 + 1 > $__astroPHP_N) __oob($t97);
$__astroPHP_M[$t97] = chr($t98 & 255);
$l0 = $l0;
break 2;
} while (false);
$t99 = $l0 + 548; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$t100 = C800::f800($l1, unpack('V', $__astroPHP_M, $t99)[1]);
$t101 = C145::f145($l0, $t100);
$l0 = $t101;
} while (false);
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
$s0 = $l0;
return $s0;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
