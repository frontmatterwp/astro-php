<?php
namespace AstroPHP\Internal\Generated;
final class C819 {
public static function f819($l0, $l1, $l2) {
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
$l3 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 48; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$l5 = ($l4 - (unpack('V', $__astroPHP_M, $t1)[1])) & 0xFFFFFFFF;
do {
do {
do {
$t2 = $l0 + 52; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l6 = (int)(($l4 === (unpack('V', $__astroPHP_M, $t2)[1])));
$t3 = $l6;
if ($t3) { break 1; }
$t4 = $l4; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = ((ord($__astroPHP_M[$t4])) === 117);
if ($t5) { break 2; }
} while (false);
do {
$t6 = $l6;
if ($t6) { break 1; }
do {
$t7 = $l4; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$t8 = (__s32((__s8_32(ord($__astroPHP_M[$t7])))) > __s32(4294967295));
if ($t8) { break 1; }
$t9 = C297::f297(($l0 + 48) & 0xFFFFFFFF);
break 2;
} while (false);
$t10 = $l0 + 56; $t11 = ($l4 + 1) & 0xFFFFFFFF; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
} while (false);
$t12 = $l0 + 56; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$t13 = $l0 + 48; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = C843::f843($l5, ((unpack('V', $__astroPHP_M, $t12)[1]) - (unpack('V', $__astroPHP_M, $t13)[1])) & 0xFFFFFFFF);
$l1 = $t14;
do {
$t15 = $l0 + 160; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l4 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = $l0 + 152; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = ($l4 !== (unpack('V', $__astroPHP_M, $t16)[1]));
if ($t17) { break 1; }
C201::f201(($l0 + 152) & 0xFFFFFFFF);
} while (false);
$t18 = $l0 + 156; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = (((unpack('V', $__astroPHP_M, $t18)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t20 = $l1; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0 + 160; $t22 = ($l4 + 1) & 0xFFFFFFFF; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
break 2;
} while (false);
do {
do {
$t23 = $l4; if ($t23 < 0 || $t23 + 1 > $__astroPHP_N) __oob($t23);
$t24 = (__s32((__s8_32(ord($__astroPHP_M[$t23])))) > __s32(4294967295));
if ($t24) { break 1; }
$t25 = C297::f297(($l0 + 48) & 0xFFFFFFFF);
break 2;
} while (false);
$t26 = $l0 + 56; $t27 = ($l4 + 1) & 0xFFFFFFFF; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
} while (false);
do {
do {
do {
do {
$t28 = $l0 + 56; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l4 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = $l0 + 52; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = ($l4 === (unpack('V', $__astroPHP_M, $t29)[1]));
if ($t30) { break 1; }
$t31 = $l4; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$t32 = ((ord($__astroPHP_M[$t31])) === 123);
if ($t32) { break 2; }
} while (false);
C844::f844(($l3 + 16) & 0xFFFFFFFF, $l0);
do {
$t33 = $l3 + 16; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = (unpack('V', $__astroPHP_M, $t33)[1]) & 1;
if ($t34) { break 1; }
$l6 = 4294967295;
break 4;
} while (false);
do {
$t35 = $l3 + 20; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l4 = unpack('V', $__astroPHP_M, $t35)[1];
$l7 = ((((($l4 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232)) ? 4294967295 : $l4;
$t36 = ($l7 === 4294967295);
if ($t36) { break 1; }
$l6 = 0;
$l4 = $l7;
break 4;
} while (false);
$l7 = $l4;
do {
$t37 = ($l4 <= 56319);
if ($t37) { break 1; }
$l6 = 2;
$l4 = $l7;
break 4;
} while (false);
$t38 = $l0 + 52; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = $l0 + 56; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l6 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = ((((unpack('V', $__astroPHP_M, $t38)[1]) - $l6) & 0xFFFFFFFF) < 2);
if ($t40) { break 2; }
$t41 = $l6; if ($t41 < 0 || $t41 + 2 > $__astroPHP_N) __oob($t41);
$t42 = (((ord($__astroPHP_M[$t41]) | (ord($__astroPHP_M[$t41 + 1]) << 8))) !== 30044);
if ($t42) { break 2; }
$t43 = $l0 + 56; $t44 = ($l6 + 2) & 0xFFFFFFFF; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
C844::f844(($l3 + 8) & 0xFFFFFFFF, $l0);
do {
do {
$t45 = $l3 + 8; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = ((unpack('V', $__astroPHP_M, $t45)[1]) !== 1);
if ($t46) { break 1; }
$t47 = $l3 + 12; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l8 = unpack('V', $__astroPHP_M, $t47)[1];
$t48 = (($l8 & 4294966272) === 56320);
if ($t48) { break 2; }
} while (false);
$t49 = $l0 + 56; $t50 = $l6; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$l6 = 2;
$l4 = $l7;
break 4;
} while (false);
$l6 = 1;
$l4 = ((((($l4 << (10 & 31)) & 0xFFFFFFFF) + $l8) & 0xFFFFFFFF) + 4238353408) & 0xFFFFFFFF;
break 3;
} while (false);
do {
do {
$t51 = $l4; if ($t51 < 0 || $t51 + 1 > $__astroPHP_N) __oob($t51);
$t52 = (__s32((__s8_32(ord($__astroPHP_M[$t51])))) > __s32(4294967295));
if ($t52) { break 1; }
$t53 = C297::f297(($l0 + 48) & 0xFFFFFFFF);
break 2;
} while (false);
$t54 = $l0 + 56; $t55 = ($l4 + 1) & 0xFFFFFFFF; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
} while (false);
do {
do {
$t56 = $l0 + 56; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l7 = unpack('V', $__astroPHP_M, $t56)[1];
$t57 = $l0 + 52; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l9 = unpack('V', $__astroPHP_M, $t57)[1];
$t58 = ($l7 === $l9);
if ($t58) { break 1; }
$t59 = $l7; if ($t59 < 0 || $t59 + 1 > $__astroPHP_N) __oob($t59);
$l8 = ord($__astroPHP_M[$t59]);
$l4 = ($l8 + 4294967248) & 0xFFFFFFFF;
$l6 = $l4;
do {
$t60 = (($l4 & 255) < 10);
if ($t60) { break 1; }
$l6 = 4294967295;
$l8 = $l8 | 32;
$t61 = (((($l8 + 4294967199) & 0xFFFFFFFF) & 255) > 5);
if ($t61) { break 3; }
$l6 = ($l8 + 4294967209) & 0xFFFFFFFF;
} while (false);
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t62 = $l0 + 56; $t63 = $l7; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$l4 = $l6 & 255;
do {
do {
$t64 = ($l7 !== $l9);
if ($t64) { break 1; }
$l8 = $l4;
break 2;
} while (false);
$l4 = $l4;
$l7 = $l7;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
$l8 = $l7;
$t65 = $l8; if ($t65 < 0 || $t65 + 1 > $__astroPHP_N) __oob($t65);
$l10 = ord($__astroPHP_M[$t65]);
$l7 = ($l10 + 4294967248) & 0xFFFFFFFF;
$l6 = $l7;
do {
$t66 = (($l7 & 255) < 10);
if ($t66) { break 1; }
do {
$l6 = $l10 | 32;
$t67 = (((($l6 + 4294967199) & 0xFFFFFFFF) & 255) <= 5);
if ($t67) { break 1; }
$l8 = $l4;
break 4;
} while (false);
$l6 = ($l6 + 4294967209) & 0xFFFFFFFF;
} while (false);
$l7 = $l6;
$l6 = ($l8 + 1) & 0xFFFFFFFF;
$t68 = $l0 + 56; $t69 = $l6; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
$t70 = ($l4 > 69631);
if ($t70) { break 3; }
$l8 = (($l4 << (4 & 31)) & 0xFFFFFFFF) | ($l7 & 255);
$l4 = $l8;
$l7 = $l6;
$l8 = $l8;
$t71 = ($l6 !== $l9);
if ($t71) { continue 1; }
break;
}
} while (false);
$l6 = $l8;
$l4 = $l6;
$l6 = ((((($l6 ^ 55296) + 4293853184) & 0xFFFFFFFF) < 4293855232)) ? 2 : 0;
break 2;
} while (false);
$l6 = 4294967295;
} while (false);
$l8 = $l4;
do {
$l10 = $l6;
$t72 = ($l10 === 4294967295);
if ($t72) { break 1; }
$t73 = $l0 + 56; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$l7 = unpack('V', $__astroPHP_M, $t73)[1];
$t74 = ($l7 === $l9);
if ($t74) { break 1; }
$l6 = 4294967295;
$t75 = $l7; if ($t75 < 0 || $t75 + 1 > $__astroPHP_N) __oob($t75);
$t76 = ((ord($__astroPHP_M[$t75])) !== 125);
if ($t76) { break 3; }
$t77 = $l0 + 56; $t78 = ($l7 + 1) & 0xFFFFFFFF; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$__astroPHP_M[$t77] = chr($t78 & 255); $__astroPHP_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroPHP_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroPHP_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$l6 = $l10;
$l4 = $l8;
break 3;
} while (false);
$l6 = 4294967295;
break 2;
} while (false);
$l6 = 2;
$l4 = $l7;
} while (false);
$l4 = $l4;
do {
$l6 = $l6;
$t79 = ($l6 === 0);
if ($t79) { break 1; }
do {
do {
do {
$t80 = ($l6 + 1) & 0xFFFFFFFF;
if ($t80 === 0) { break 1; } elseif ($t80 === 1) { break 2; } elseif ($t80 === 2) { break 3; } elseif ($t80 === 3) { break 3; } else { break 1; }
} while (false);
$t81 = $l0 + 56; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$t82 = $l0 + 48; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$t83 = C843::f843($l5, ((unpack('V', $__astroPHP_M, $t81)[1]) - (unpack('V', $__astroPHP_M, $t82)[1])) & 0xFFFFFFFF);
$l1 = $t83;
do {
$t84 = $l0 + 160; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$l4 = unpack('V', $__astroPHP_M, $t84)[1];
$t85 = $l0 + 152; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$t86 = ($l4 !== (unpack('V', $__astroPHP_M, $t85)[1]));
if ($t86) { break 1; }
C201::f201(($l0 + 152) & 0xFFFFFFFF);
} while (false);
$t87 = $l0 + 156; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$t88 = (((unpack('V', $__astroPHP_M, $t87)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t89 = $l1; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$__astroPHP_M[$t88] = chr($t89 & 255); $__astroPHP_M[$t88 + 1] = chr(($t89 >> 8) & 255); $__astroPHP_M[$t88 + 2] = chr(($t89 >> 16) & 255); $__astroPHP_M[$t88 + 3] = chr(($t89 >> 24) & 255);
$t90 = $l0 + 160; $t91 = ($l4 + 1) & 0xFFFFFFFF; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$__astroPHP_M[$t90] = chr($t91 & 255); $__astroPHP_M[$t90 + 1] = chr(($t91 >> 8) & 255); $__astroPHP_M[$t90 + 2] = chr(($t91 >> 16) & 255); $__astroPHP_M[$t90 + 3] = chr(($t91 >> 24) & 255);
break 4;
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t92 = $l0 + 56; if ($t92 < 0 || $t92 + 4 > $__astroPHP_N) __oob($t92);
$t93 = $l0 + 48; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$t94 = C843::f843($l5, ((unpack('V', $__astroPHP_M, $t92)[1]) - (unpack('V', $__astroPHP_M, $t93)[1])) & 0xFFFFFFFF);
$l1 = $t94;
do {
$t95 = $l0 + 160; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$l4 = unpack('V', $__astroPHP_M, $t95)[1];
$t96 = $l0 + 152; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$t97 = ($l4 !== (unpack('V', $__astroPHP_M, $t96)[1]));
if ($t97) { break 1; }
C201::f201(($l0 + 152) & 0xFFFFFFFF);
} while (false);
$t98 = $l0 + 156; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$t99 = (((unpack('V', $__astroPHP_M, $t98)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t100 = $l1; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255); $__astroPHP_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroPHP_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroPHP_M[$t99 + 3] = chr(($t100 >> 24) & 255);
$t101 = $l0 + 160; $t102 = ($l4 + 1) & 0xFFFFFFFF; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$__astroPHP_M[$t101] = chr($t102 & 255); $__astroPHP_M[$t101 + 1] = chr(($t102 >> 8) & 255); $__astroPHP_M[$t101 + 2] = chr(($t102 >> 16) & 255); $__astroPHP_M[$t101 + 3] = chr(($t102 >> 24) & 255);
break 2;
} while (false);
do {
do {
$t103 = $l2;
if ($t103) { break 1; }
do {
$t104 = ($l4 < 128);
if ($t104) { break 1; }
$t105 = ((($l4 > 918015)) ? 1059993 : ((($l4 >> (9 & 31)) + 1129408) & 0xFFFFFFFF)); if ($t105 < 0 || $t105 + 1 > $__astroPHP_N) __oob($t105);
$t106 = (((((ord($__astroPHP_M[$t105])) << (5 & 31)) & 0xFFFFFFFF) + (($l4 >> (3 & 31)) & 63)) & 0xFFFFFFFF) + 1131392; if ($t106 < 0 || $t106 + 1 > $__astroPHP_N) __oob($t106);
$l6 = ((int)((($l4 & 2097150) === 8204))) | ((ord($__astroPHP_M[$t106])) >> (($l4 & 7) & 31));
break 3;
} while (false);
$t107 = $l4 + 1128640; if ($t107 < 0 || $t107 + 1 > $__astroPHP_N) __oob($t107);
$l6 = ((ord($__astroPHP_M[$t107])) & 2) >> (1 & 31);
break 2;
} while (false);
do {
$t108 = ($l4 < 128);
if ($t108) { break 1; }
$t109 = ((($l4 > 261631)) ? 1059993 : ((($l4 >> (9 & 31)) + 1128768) & 0xFFFFFFFF)); if ($t109 < 0 || $t109 + 1 > $__astroPHP_N) __oob($t109);
$t110 = (((((ord($__astroPHP_M[$t109])) << (5 & 31)) & 0xFFFFFFFF) + (($l4 >> (3 & 31)) & 63)) & 0xFFFFFFFF) + 1131392; if ($t110 < 0 || $t110 + 1 > $__astroPHP_N) __oob($t110);
$l6 = (ord($__astroPHP_M[$t110])) >> (($l4 & 7) & 31);
break 2;
} while (false);
$t111 = $l4 + 1128640; if ($t111 < 0 || $t111 + 1 > $__astroPHP_N) __oob($t111);
$l6 = ord($__astroPHP_M[$t111]);
} while (false);
do {
$t112 = $l6 & 1;
if ($t112) { break 1; }
$t113 = $l0 + 56; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$t114 = $l0 + 48; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
C1743::f1743($l3, ((unpack('V', $__astroPHP_M, $t113)[1]) - (unpack('V', $__astroPHP_M, $t114)[1])) & 0xFFFFFFFF);
$t115 = $l3; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$t116 = $l3 + 4; if ($t116 < 0 || $t116 + 4 > $__astroPHP_N) __oob($t116);
$t117 = C324::f324($l4, unpack('V', $__astroPHP_M, $t115)[1], unpack('V', $__astroPHP_M, $t116)[1]);
$l1 = $t117;
do {
$t118 = $l0 + 160; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$l4 = unpack('V', $__astroPHP_M, $t118)[1];
$t119 = $l0 + 152; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$t120 = ($l4 !== (unpack('V', $__astroPHP_M, $t119)[1]));
if ($t120) { break 1; }
C201::f201(($l0 + 152) & 0xFFFFFFFF);
} while (false);
$t121 = $l0 + 156; if ($t121 < 0 || $t121 + 4 > $__astroPHP_N) __oob($t121);
$t122 = (((unpack('V', $__astroPHP_M, $t121)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t123 = $l1; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$__astroPHP_M[$t122] = chr($t123 & 255); $__astroPHP_M[$t122 + 1] = chr(($t123 >> 8) & 255); $__astroPHP_M[$t122 + 2] = chr(($t123 >> 16) & 255); $__astroPHP_M[$t122 + 3] = chr(($t123 >> 24) & 255);
$t124 = $l0 + 160; $t125 = ($l4 + 1) & 0xFFFFFFFF; if ($t124 < 0 || $t124 + 4 > $__astroPHP_N) __oob($t124);
$__astroPHP_M[$t124] = chr($t125 & 255); $__astroPHP_M[$t124 + 1] = chr(($t125 >> 8) & 255); $__astroPHP_M[$t124 + 2] = chr(($t125 >> 16) & 255); $__astroPHP_M[$t124 + 3] = chr(($t125 >> 24) & 255);
break 2;
} while (false);
do {
$t126 = ($l4 < 128);
if ($t126) { break 1; }
$t127 = $l3 + 28; $t128 = 0; if ($t127 < 0 || $t127 + 4 > $__astroPHP_N) __oob($t127);
$__astroPHP_M[$t127] = chr($t128 & 255); $__astroPHP_M[$t127 + 1] = chr(($t128 >> 8) & 255); $__astroPHP_M[$t127 + 2] = chr(($t128 >> 16) & 255); $__astroPHP_M[$t127 + 3] = chr(($t128 >> 24) & 255);
$l0 = (($l4 < 2048)) ? 2 : ((($l4 < 65536)) ? 3 : 4);
$l6 = ($l4 & 63) | 4294967168;
$l7 = $l4 >> (6 & 31);
do {
do {
$t129 = ($l4 > 2047);
if ($t129) { break 1; }
$t130 = $l3 + 29; $t131 = $l6; if ($t130 < 0 || $t130 + 1 > $__astroPHP_N) __oob($t130);
$__astroPHP_M[$t130] = chr($t131 & 255);
$t132 = $l3 + 28; $t133 = $l7 | 192; if ($t132 < 0 || $t132 + 1 > $__astroPHP_N) __oob($t132);
$__astroPHP_M[$t132] = chr($t133 & 255);
break 2;
} while (false);
$l8 = $l4 >> (12 & 31);
$l7 = ($l7 & 63) | 4294967168;
do {
$t134 = ($l4 > 65535);
if ($t134) { break 1; }
$t135 = $l3 + 30; $t136 = $l6; if ($t135 < 0 || $t135 + 1 > $__astroPHP_N) __oob($t135);
$__astroPHP_M[$t135] = chr($t136 & 255);
$t137 = $l3 + 29; $t138 = $l7; if ($t137 < 0 || $t137 + 1 > $__astroPHP_N) __oob($t137);
$__astroPHP_M[$t137] = chr($t138 & 255);
$t139 = $l3 + 28; $t140 = $l8 | 224; if ($t139 < 0 || $t139 + 1 > $__astroPHP_N) __oob($t139);
$__astroPHP_M[$t139] = chr($t140 & 255);
break 2;
} while (false);
$t141 = $l3 + 31; $t142 = $l6; if ($t141 < 0 || $t141 + 1 > $__astroPHP_N) __oob($t141);
$__astroPHP_M[$t141] = chr($t142 & 255);
$t143 = $l3 + 30; $t144 = $l7; if ($t143 < 0 || $t143 + 1 > $__astroPHP_N) __oob($t143);
$__astroPHP_M[$t143] = chr($t144 & 255);
$t145 = $l3 + 29; $t146 = ($l8 & 63) | 4294967168; if ($t145 < 0 || $t145 + 1 > $__astroPHP_N) __oob($t145);
$__astroPHP_M[$t145] = chr($t146 & 255);
$t147 = $l3 + 28; $t148 = ($l4 >> (18 & 31)) | 4294967280; if ($t147 < 0 || $t147 + 1 > $__astroPHP_N) __oob($t147);
$__astroPHP_M[$t147] = chr($t148 & 255);
} while (false);
do {
$t149 = $l1 + 8; if ($t149 < 0 || $t149 + 4 > $__astroPHP_N) __oob($t149);
$t150 = $l1 + 4; if ($t150 < 0 || $t150 + 4 > $__astroPHP_N) __oob($t150);
$t151 = ((((unpack('V', $__astroPHP_M, $t149)[1]) - (unpack('V', $__astroPHP_M, $t150)[1])) & 0xFFFFFFFF) >= $l0);
if ($t151) { break 1; }
C1785::f1785($l1, $l0);
} while (false);
do {
$t152 = ($l0 === 0);
if ($t152) { break 1; }
$t153 = $l1 + 4; if ($t153 < 0 || $t153 + 4 > $__astroPHP_N) __oob($t153);
__copy($__astroPHP_M, unpack('V', $__astroPHP_M, $t153)[1], ($l3 + 28) & 0xFFFFFFFF, $l0);
} while (false);
$t154 = $l1 + 4; if ($t154 < 0 || $t154 + 4 > $__astroPHP_N) __oob($t154);
$t155 = $l1 + 4; $t156 = ((unpack('V', $__astroPHP_M, $t154)[1]) + $l0) & 0xFFFFFFFF; if ($t155 < 0 || $t155 + 4 > $__astroPHP_N) __oob($t155);
$__astroPHP_M[$t155] = chr($t156 & 255); $__astroPHP_M[$t155 + 1] = chr(($t156 >> 8) & 255); $__astroPHP_M[$t155 + 2] = chr(($t156 >> 16) & 255); $__astroPHP_M[$t155 + 3] = chr(($t156 >> 24) & 255);
break 2;
} while (false);
do {
$t157 = $l1 + 4; if ($t157 < 0 || $t157 + 4 > $__astroPHP_N) __oob($t157);
$t158 = $l1 + 8; if ($t158 < 0 || $t158 + 4 > $__astroPHP_N) __oob($t158);
$t159 = ((unpack('V', $__astroPHP_M, $t157)[1]) !== (unpack('V', $__astroPHP_M, $t158)[1]));
if ($t159) { break 1; }
C1788::f1788($l1);
} while (false);
$t160 = $l1 + 4; if ($t160 < 0 || $t160 + 4 > $__astroPHP_N) __oob($t160);
$t161 = (unpack('V', $__astroPHP_M, $t160)[1]); $t162 = $l4; if ($t161 < 0 || $t161 + 1 > $__astroPHP_N) __oob($t161);
$__astroPHP_M[$t161] = chr($t162 & 255);
$t163 = $l1 + 4; if ($t163 < 0 || $t163 + 4 > $__astroPHP_N) __oob($t163);
$t164 = $l1 + 4; $t165 = ((unpack('V', $__astroPHP_M, $t163)[1]) + 1) & 0xFFFFFFFF; if ($t164 < 0 || $t164 + 4 > $__astroPHP_N) __oob($t164);
$__astroPHP_M[$t164] = chr($t165 & 255); $__astroPHP_M[$t164 + 1] = chr(($t165 >> 8) & 255); $__astroPHP_M[$t164 + 2] = chr(($t165 >> 16) & 255); $__astroPHP_M[$t164 + 3] = chr(($t165 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l3 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
