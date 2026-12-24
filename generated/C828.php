<?php
namespace AstroPHP\Internal\Generated;
final class C828 {
public static function f828($l0, $l1) {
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
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
$l3 = ($l1 + 48) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l4 ^ 1;
$l6 = 0;
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l6;
do {
do {
$t0 = $l1 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l1 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l4 !== (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 1; }
$l4 = 4294967295;
break 2;
} while (false);
do {
$t3 = $l4; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l6 = __s8_32(ord($__astroPHP_M[$t3]));
$t4 = (__s32($l6) > __s32(4294967295));
if ($t4) { break 1; }
$t5 = C297::f297($l3);
$l4 = $t5;
break 2;
} while (false);
$t6 = $l1 + 56; $t7 = ($l4 + 1) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$l4 = $l6;
} while (false);
do {
do {
do {
do {
$l4 = $l4;
$t8 = ($l4 === 4294967295);
if ($t8) { break 1; }
$t9 = C1733::f1733($l4);
$t10 = $t9;
if ($t10) { break 2; }
$l6 = 0;
$t11 = $l7 & 1;
if ($t11) { continue 5; }
$t12 = ((int)(($l4 === 47))) & $l5;
if ($t12) { break 6; }
$l6 = 0;
$t13 = ($l4 + 4294967205) & 0xFFFFFFFF;
if ($t13 === 0) { break 4; } elseif ($t13 === 1) { break 3; } elseif ($t13 === 2) { continue 8; } else { continue 5; }
} while (false);
$t14 = $l1 + 64; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = $l1 + 56; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = $l1 + 48; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = C829::f829(unpack('V', $__astroPHP_M, $t14)[1], ((unpack('V', $__astroPHP_M, $t15)[1]) - (unpack('V', $__astroPHP_M, $t16)[1])) & 0xFFFFFFFF);
$l6 = $t17;
do {
$t18 = $l1 + 160; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l4 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = $l1 + 152; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = ($l4 !== (unpack('V', $__astroPHP_M, $t19)[1]));
if ($t20) { break 1; }
C201::f201(($l1 + 152) & 0xFFFFFFFF);
} while (false);
$t21 = $l1 + 156; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = (((unpack('V', $__astroPHP_M, $t21)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t23 = $l6; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255); $__astroPHP_M[$t22 + 2] = chr(($t23 >> 16) & 255); $__astroPHP_M[$t22 + 3] = chr(($t23 >> 24) & 255);
$t24 = $l1 + 160; $t25 = ($l4 + 1) & 0xFFFFFFFF; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
$t26 = $l1 + 52; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$t27 = $l1 + 56; $t28 = unpack('V', $__astroPHP_M, $t26)[1]; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
break 5;
} while (false);
$t29 = $l1 + 64; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = $l1 + 56; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = $l1 + 48; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = C829::f829(unpack('V', $__astroPHP_M, $t29)[1], ((unpack('V', $__astroPHP_M, $t30)[1]) - (unpack('V', $__astroPHP_M, $t31)[1])) & 0xFFFFFFFF);
$l6 = $t32;
do {
$t33 = $l1 + 160; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$l4 = unpack('V', $__astroPHP_M, $t33)[1];
$t34 = $l1 + 152; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = ($l4 !== (unpack('V', $__astroPHP_M, $t34)[1]));
if ($t35) { break 1; }
C201::f201(($l1 + 152) & 0xFFFFFFFF);
} while (false);
$t36 = $l1 + 156; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = (((unpack('V', $__astroPHP_M, $t36)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t38 = $l6; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l1 + 160; $t40 = ($l4 + 1) & 0xFFFFFFFF; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l1 + 52; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$t42 = $l1 + 56; $t43 = unpack('V', $__astroPHP_M, $t41)[1]; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$__astroPHP_M[$t42] = chr($t43 & 255); $__astroPHP_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroPHP_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroPHP_M[$t42 + 3] = chr(($t43 >> 24) & 255);
break 4;
} while (false);
$l6 = 1;
continue 2;
} while (false);
break;
}
$l4 = 1;
continue 2;
} while (false);
break;
}
break;
}
$t44 = $l1 + 48; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l8 = unpack('V', $__astroPHP_M, $t44)[1];
do {
do {
$t45 = $l1 + 56; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l9 = unpack('V', $__astroPHP_M, $t45)[1];
$t46 = $l1 + 52; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$t47 = ($l9 !== (unpack('V', $__astroPHP_M, $t46)[1]));
if ($t47) { break 1; }
$l10 = 0;
$l11 = 0;
break 2;
} while (false);
$l12 = ($l1 + 152) & 0xFFFFFFFF;
$l13 = $l12;
$l14 = ($l1 + 48) & 0xFFFFFFFF;
$l4 = $l9;
$l6 = 0;
$l7 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l7;
$l4 = $l4;
$l6 = $l6;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l6;
do {
$l6 = $l4;
$t48 = $l6; if ($t48 < 0 || $t48 + 1 > $__astroPHP_N) __oob($t48);
$l4 = ord($__astroPHP_M[$t48]);
$t49 = ($l4 === 36);
if ($t49) { break 1; }
$t50 = ($l4 === 95);
if ($t50) { break 1; }
$t51 = (((($l4 + 4294967248) & 0xFFFFFFFF) & 255) < 10);
if ($t51) { break 1; }
$t52 = ((((($l4 & 223) + 4294967231) & 0xFFFFFFFF) & 255) <= 25);
if ($t52) { break 1; }
$l10 = $l5;
$l11 = $l7;
break 4;
} while (false);
do {
do {
$t53 = $l6; if ($t53 < 0 || $t53 + 1 > $__astroPHP_N) __oob($t53);
$t54 = (__s32((__s8_32(ord($__astroPHP_M[$t53])))) > __s32(4294967295));
if ($t54) { break 1; }
$t55 = C297::f297($l14);
break 2;
} while (false);
$t56 = $l1 + 56; $t57 = ($l6 + 1) & 0xFFFFFFFF; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
} while (false);
do {
do {
do {
$l6 = (($l4 + 4294967196) & 0xFFFFFFFF) & 255;
$t58 = ($l6 > 21);
if ($t58) { break 1; }
$t59 = (((2523689 >> ($l6 & 31)) & 1) === 0);
if ($t59) { break 1; }
$t60 = $l6 + 1103184; if ($t60 < 0 || $t60 + 1 > $__astroPHP_N) __oob($t60);
$l6 = ord($__astroPHP_M[$t60]);
$t61 = ($l6 & $l5) & 255;
if ($t61) { break 2; }
$l5 = $l6 | $l5;
$l10 = $l5;
$l11 = $l7;
$t62 = $l1 + 56; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$l3 = unpack('V', $__astroPHP_M, $t62)[1];
$l4 = $l3;
$l6 = $l7;
$l7 = $l5;
$t63 = $l1 + 52; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$t64 = ($l3 === (unpack('V', $__astroPHP_M, $t63)[1]));
if ($t64) { break 6; }
continue 5;
} while (false);
$t65 = $l1 + 56; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$t66 = $l1 + 48; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
C1743::f1743(($l2 + 24) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t65)[1]) - (unpack('V', $__astroPHP_M, $t66)[1])) & 0xFFFFFFFF);
$t67 = $l2 + 24; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$t68 = $l2 + 28; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
C1740::f1740(($l2 + 16) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t67)[1], unpack('V', $__astroPHP_M, $t68)[1], 1);
$t69 = $l2 + 16; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$t70 = $l2 + 20; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$t71 = C830::f830($l4, unpack('V', $__astroPHP_M, $t69)[1], unpack('V', $__astroPHP_M, $t70)[1]);
$l6 = $t71;
do {
$t72 = $l1 + 160; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l4 = unpack('V', $__astroPHP_M, $t72)[1];
$t73 = $l1 + 152; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$t74 = ($l4 !== (unpack('V', $__astroPHP_M, $t73)[1]));
if ($t74) { break 1; }
C201::f201($l12);
} while (false);
$t75 = $l1 + 156; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$t76 = (((unpack('V', $__astroPHP_M, $t75)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t77 = $l6; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255); $__astroPHP_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroPHP_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroPHP_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l1 + 160; $t79 = ($l4 + 1) & 0xFFFFFFFF; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255); $__astroPHP_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroPHP_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroPHP_M[$t78 + 3] = chr(($t79 >> 24) & 255);
break 2;
} while (false);
$t80 = $l1 + 56; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$t81 = $l1 + 48; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
C1743::f1743(($l2 + 8) & 0xFFFFFFFF, ((unpack('V', $__astroPHP_M, $t80)[1]) - (unpack('V', $__astroPHP_M, $t81)[1])) & 0xFFFFFFFF);
$t82 = $l2 + 8; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$t83 = $l2 + 12; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
C1740::f1740($l2, unpack('V', $__astroPHP_M, $t82)[1], unpack('V', $__astroPHP_M, $t83)[1], 1);
$t84 = $l2; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$t85 = $l2 + 4; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$t86 = C831::f831($l4, unpack('V', $__astroPHP_M, $t84)[1], unpack('V', $__astroPHP_M, $t85)[1]);
$l6 = $t86;
do {
$t87 = $l1 + 160; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$l4 = unpack('V', $__astroPHP_M, $t87)[1];
$t88 = $l1 + 152; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$t89 = ($l4 !== (unpack('V', $__astroPHP_M, $t88)[1]));
if ($t89) { break 1; }
C201::f201($l13);
} while (false);
$t90 = $l1 + 156; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$t91 = (((unpack('V', $__astroPHP_M, $t90)[1]) + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t92 = $l6; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255); $__astroPHP_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroPHP_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroPHP_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l1 + 160; $t94 = ($l4 + 1) & 0xFFFFFFFF; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$__astroPHP_M[$t93] = chr($t94 & 255); $__astroPHP_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroPHP_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroPHP_M[$t93 + 3] = chr(($t94 >> 24) & 255);
} while (false);
$t95 = $l1 + 56; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$l7 = unpack('V', $__astroPHP_M, $t95)[1];
$l4 = $l7;
$l6 = 1;
$t96 = $l1 + 52; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$t97 = ($l7 !== (unpack('V', $__astroPHP_M, $t96)[1]));
if ($t97) { continue 1; }
break;
}
break;
}
$l10 = $l5;
$l11 = 1;
} while (false);
$t98 = $l0 + 5; $t99 = $l11; if ($t98 < 0 || $t98 + 1 > $__astroPHP_N) __oob($t98);
$__astroPHP_M[$t98] = chr($t99 & 255);
$t100 = $l0 + 4; $t101 = $l10; if ($t100 < 0 || $t100 + 1 > $__astroPHP_N) __oob($t100);
$__astroPHP_M[$t100] = chr($t101 & 255);
$t102 = $l0; $t103 = (($l8 ^ 4294967295) + $l9) & 0xFFFFFFFF; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$__astroPHP_M[$t102] = chr($t103 & 255); $__astroPHP_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroPHP_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroPHP_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
