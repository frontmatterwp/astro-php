<?php
namespace AstroPHP\Internal\Generated;
final class C1089 {
public static function f1089($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
C1082::f1082($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t0 = $l1 + 16; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
C1037::f1037($l0, $l2);
} while (false);
do {
$t2 = $l1 + 20; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l2 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = ($l2 === 0);
if ($t3) { break 1; }
do {
$t4 = $l2; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$l3 = unpack('V', $__astroPHP_M, $t4)[1];
$t5 = ($l3 === 0);
if ($t5) { break 1; }
do {
$t6 = $l0 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t6)[1])) & 0xFFFFFFFF;
$t7 = $l0 + 12; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$t8 = ($l3 < (unpack('V', $__astroPHP_M, $t7)[1]));
if ($t8) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t9 = $l0 + 16; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = $l2; $t11 = ((unpack('V', $__astroPHP_M, $t9)[1]) + $l3) & 0xFFFFFFFF; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
} while (false);
do {
$t12 = $l2 + 16; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l3 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = ($l3 === 0);
if ($t13) { break 1; }
do {
$t14 = $l3; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l4 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = ($l4 === 0);
if ($t15) { break 1; }
do {
$t16 = $l0 + 8; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t16)[1])) & 0xFFFFFFFF;
$t17 = $l0 + 12; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = ($l4 < (unpack('V', $__astroPHP_M, $t17)[1]));
if ($t18) { break 1; }
C1028::f1028($l0, $l3);
break 2;
} while (false);
$t19 = $l0 + 16; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = $l3; $t21 = ((unpack('V', $__astroPHP_M, $t19)[1]) + $l4) & 0xFFFFFFFF; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
} while (false);
C1031::f1031($l0, ($l3 + 8) & 0xFFFFFFFF);
$t22 = $l3 + 4; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l4 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = ($l4 === 0);
if ($t23) { break 1; }
do {
$t24 = $l0 + 8; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t24)[1])) & 0xFFFFFFFF;
$t25 = $l0 + 12; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = ($l4 < (unpack('V', $__astroPHP_M, $t25)[1]));
if ($t26) { break 1; }
C1028::f1028($l0, ($l3 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t27 = $l0 + 16; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = $l3 + 4; $t29 = ((unpack('V', $__astroPHP_M, $t27)[1]) + $l4) & 0xFFFFFFFF; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
} while (false);
$t30 = $l2 + 4; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l3 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = ($l3 === 0);
if ($t31) { break 1; }
do {
$t32 = $l0 + 8; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t32)[1])) & 0xFFFFFFFF;
$t33 = $l0 + 12; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = ($l3 < (unpack('V', $__astroPHP_M, $t33)[1]));
if ($t34) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t35 = $l0 + 16; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = $l2 + 4; $t37 = ((unpack('V', $__astroPHP_M, $t35)[1]) + $l3) & 0xFFFFFFFF; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
} while (false);
do {
$t38 = $l1 + 24; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l5 = unpack('V', $__astroPHP_M, $t38)[1];
$t39 = $l5 + 12; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l2 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = ($l2 === 0);
if ($t40) { break 1; }
$l2 = __mul32($l2, 48);
$t41 = $l5 + 8; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$l3 = unpack('V', $__astroPHP_M, $t41)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C1048::f1048($l0, $l3);
$l4 = ($l2 + 4294967248) & 0xFFFFFFFF;
$l2 = $l4;
$l3 = ($l3 + 48) & 0xFFFFFFFF;
$t42 = $l4;
if ($t42) { continue 1; }
break;
}
} while (false);
do {
$t43 = $l5 + 24; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l6 = unpack('V', $__astroPHP_M, $t43)[1];
$t44 = ($l6 === 0);
if ($t44) { break 1; }
do {
$t45 = $l6 + 12; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l2 = unpack('V', $__astroPHP_M, $t45)[1];
$t46 = ($l2 === 0);
if ($t46) { break 1; }
$l5 = __mul32($l2, 20);
$t47 = $l6 + 8; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l7 = unpack('V', $__astroPHP_M, $t47)[1];
$l2 = 0;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
$l3 = $l2;
$l2 = ($l7 + $l3) & 0xFFFFFFFF;
$t48 = $l2; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l4 = unpack('V', $__astroPHP_M, $t48)[1];
$t49 = ($l4 === 0);
if ($t49) { break 1; }
do {
$t50 = $l0 + 8; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t50)[1])) & 0xFFFFFFFF;
$t51 = $l0 + 12; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$t52 = ($l4 < (unpack('V', $__astroPHP_M, $t51)[1]));
if ($t52) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t53 = $l0 + 16; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$t54 = $l2; $t55 = ((unpack('V', $__astroPHP_M, $t53)[1]) + $l4) & 0xFFFFFFFF; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
} while (false);
C1029::f1029($l0, ($l2 + 8) & 0xFFFFFFFF);
do {
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$t56 = $l2; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l4 = unpack('V', $__astroPHP_M, $t56)[1];
$t57 = ($l4 === 0);
if ($t57) { break 1; }
do {
$t58 = $l0 + 8; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t58)[1])) & 0xFFFFFFFF;
$t59 = $l0 + 12; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$t60 = ($l4 < (unpack('V', $__astroPHP_M, $t59)[1]));
if ($t60) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t61 = $l0 + 16; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$t62 = $l2; $t63 = ((unpack('V', $__astroPHP_M, $t61)[1]) + $l4) & 0xFFFFFFFF; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
} while (false);
$l3 = ($l3 + 20) & 0xFFFFFFFF;
$l2 = $l3;
$t64 = ($l5 !== $l3);
if ($t64) { continue 1; }
break;
}
} while (false);
C1049::f1049($l0, ($l6 + 24) & 0xFFFFFFFF);
$t65 = $l6 + 44; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$l2 = unpack('V', $__astroPHP_M, $t65)[1];
$t66 = ($l2 === 0);
if ($t66) { break 1; }
do {
$t67 = $l2; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$l3 = unpack('V', $__astroPHP_M, $t67)[1];
$t68 = ($l3 === 0);
if ($t68) { break 1; }
do {
$t69 = $l0 + 8; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t69)[1])) & 0xFFFFFFFF;
$t70 = $l0 + 12; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$t71 = ($l3 < (unpack('V', $__astroPHP_M, $t70)[1]));
if ($t71) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t72 = $l0 + 16; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$t73 = $l2; $t74 = ((unpack('V', $__astroPHP_M, $t72)[1]) + $l3) & 0xFFFFFFFF; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$__astroPHP_M[$t73] = chr($t74 & 255); $__astroPHP_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroPHP_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroPHP_M[$t73 + 3] = chr(($t74 >> 24) & 255);
} while (false);
C1031::f1031($l0, ($l2 + 8) & 0xFFFFFFFF);
$t75 = $l2 + 4; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$l3 = unpack('V', $__astroPHP_M, $t75)[1];
$t76 = ($l3 === 0);
if ($t76) { break 1; }
do {
$t77 = $l0 + 8; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t77)[1])) & 0xFFFFFFFF;
$t78 = $l0 + 12; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$t79 = ($l3 < (unpack('V', $__astroPHP_M, $t78)[1]));
if ($t79) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t80 = $l0 + 16; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$t81 = $l2 + 4; $t82 = ((unpack('V', $__astroPHP_M, $t80)[1]) + $l3) & 0xFFFFFFFF; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$__astroPHP_M[$t81] = chr($t82 & 255); $__astroPHP_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroPHP_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroPHP_M[$t81 + 3] = chr(($t82 >> 24) & 255);
} while (false);
do {
$t83 = $l1 + 28; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$l2 = unpack('V', $__astroPHP_M, $t83)[1];
$t84 = ($l2 === 0);
if ($t84) { break 1; }
do {
$t85 = $l2; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$l3 = unpack('V', $__astroPHP_M, $t85)[1];
$t86 = ($l3 === 0);
if ($t86) { break 1; }
do {
$t87 = $l0 + 8; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t87)[1])) & 0xFFFFFFFF;
$t88 = $l0 + 12; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$t89 = ($l3 < (unpack('V', $__astroPHP_M, $t88)[1]));
if ($t89) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t90 = $l0 + 16; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$t91 = $l2; $t92 = ((unpack('V', $__astroPHP_M, $t90)[1]) + $l3) & 0xFFFFFFFF; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255); $__astroPHP_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroPHP_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroPHP_M[$t91 + 3] = chr(($t92 >> 24) & 255);
} while (false);
C1031::f1031($l0, ($l2 + 8) & 0xFFFFFFFF);
$t93 = $l2 + 4; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$l3 = unpack('V', $__astroPHP_M, $t93)[1];
$t94 = ($l3 === 0);
if ($t94) { break 1; }
do {
$t95 = $l0 + 8; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t95)[1])) & 0xFFFFFFFF;
$t96 = $l0 + 12; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$t97 = ($l3 < (unpack('V', $__astroPHP_M, $t96)[1]));
if ($t97) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t98 = $l0 + 16; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$t99 = $l2 + 4; $t100 = ((unpack('V', $__astroPHP_M, $t98)[1]) + $l3) & 0xFFFFFFFF; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255); $__astroPHP_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroPHP_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroPHP_M[$t99 + 3] = chr(($t100 >> 24) & 255);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
