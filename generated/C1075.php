<?php
namespace AstroPHP\Internal\Generated;
final class C1075 {
public static function f1075($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
$t0 = $l1 + 8; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$t4 = ($l2 < (unpack('V', $__astroPHP_M, $t3)[1]));
if ($t4) { break 1; }
C1028::f1028($l0, ($l1 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$t6 = $l1 + 8; $t7 = ((unpack('V', $__astroPHP_M, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
do {
$t8 = $l1 + 12; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l2 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
do {
$t10 = $l0 + 8; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = ($l2 < (unpack('V', $__astroPHP_M, $t11)[1]));
if ($t12) { break 1; }
C1028::f1028($l0, ($l1 + 12) & 0xFFFFFFFF);
break 2;
} while (false);
$t13 = $l0 + 16; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = $l1 + 12; $t15 = ((unpack('V', $__astroPHP_M, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
do {
$t16 = $l1 + 36; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l2 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = ($l2 === 0);
if ($t17) { break 1; }
do {
$t18 = $l2; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l3 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = ($l3 === 0);
if ($t19) { break 1; }
do {
$t20 = $l0 + 8; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t20)[1])) & 0xFFFFFFFF;
$t21 = $l0 + 12; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = ($l3 < (unpack('V', $__astroPHP_M, $t21)[1]));
if ($t22) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t23 = $l0 + 16; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = $l2; $t25 = ((unpack('V', $__astroPHP_M, $t23)[1]) + $l3) & 0xFFFFFFFF; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
} while (false);
C1030::f1030($l0, ($l2 + 8) & 0xFFFFFFFF);
$t26 = $l2 + 4; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l3 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = ($l3 === 0);
if ($t27) { break 1; }
do {
$t28 = $l0 + 8; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t28)[1])) & 0xFFFFFFFF;
$t29 = $l0 + 12; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = ($l3 < (unpack('V', $__astroPHP_M, $t29)[1]));
if ($t30) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t31 = $l0 + 16; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = $l2 + 4; $t33 = ((unpack('V', $__astroPHP_M, $t31)[1]) + $l3) & 0xFFFFFFFF; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
} while (false);
do {
$t34 = $l1 + 44; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l2 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = ($l2 === 0);
if ($t35) { break 1; }
$t36 = $l1 + 40; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l3 = unpack('V', $__astroPHP_M, $t36)[1];
$l4 = ($l3 + (__mul32($l2, 24))) & 0xFFFFFFFF;
$l2 = ($l3 + 24) & 0xFFFFFFFF;
$l3 = $l3;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l2;
do {
$l6 = $l3;
$t37 = $l6; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l2 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = ($l2 === 0);
if ($t38) { break 1; }
do {
$t39 = $l0 + 8; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t39)[1])) & 0xFFFFFFFF;
$t40 = $l0 + 12; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = ($l2 < (unpack('V', $__astroPHP_M, $t40)[1]));
if ($t41) { break 1; }
C1028::f1028($l0, $l6);
break 2;
} while (false);
$t42 = $l0 + 16; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = $l6; $t44 = ((unpack('V', $__astroPHP_M, $t42)[1]) + $l2) & 0xFFFFFFFF; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
} while (false);
C1029::f1029($l0, ($l6 + 8) & 0xFFFFFFFF);
do {
$t45 = $l6 + 16; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l7 = unpack('V', $__astroPHP_M, $t45)[1];
$t46 = ($l7 === 0);
if ($t46) { break 1; }
do {
$t47 = $l7; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l2 = unpack('V', $__astroPHP_M, $t47)[1];
$t48 = ($l2 === 0);
if ($t48) { break 1; }
do {
$t49 = $l0 + 8; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t49)[1])) & 0xFFFFFFFF;
$t50 = $l0 + 12; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$t51 = ($l2 < (unpack('V', $__astroPHP_M, $t50)[1]));
if ($t51) { break 1; }
C1028::f1028($l0, $l7);
break 2;
} while (false);
$t52 = $l0 + 16; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$t53 = $l7; $t54 = ((unpack('V', $__astroPHP_M, $t52)[1]) + $l2) & 0xFFFFFFFF; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
} while (false);
do {
$t55 = $l7 + 12; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l2 = unpack('V', $__astroPHP_M, $t55)[1];
$t56 = ($l2 === 0);
if ($t56) { break 1; }
$l2 = ($l2 << (3 & 31)) & 0xFFFFFFFF;
$t57 = $l7 + 8; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l3 = unpack('V', $__astroPHP_M, $t57)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C1031::f1031($l0, $l3);
$l8 = ($l2 + 4294967288) & 0xFFFFFFFF;
$l2 = $l8;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$t58 = $l8;
if ($t58) { continue 1; }
break;
}
} while (false);
$t59 = $l7 + 4; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l2 = unpack('V', $__astroPHP_M, $t59)[1];
$t60 = ($l2 === 0);
if ($t60) { break 1; }
do {
$t61 = $l0 + 8; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t61)[1])) & 0xFFFFFFFF;
$t62 = $l0 + 12; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$t63 = ($l2 < (unpack('V', $__astroPHP_M, $t62)[1]));
if ($t63) { break 1; }
C1028::f1028($l0, ($l7 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t64 = $l0 + 16; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$t65 = $l7 + 4; $t66 = ((unpack('V', $__astroPHP_M, $t64)[1]) + $l2) & 0xFFFFFFFF; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
} while (false);
do {
$t67 = $l6 + 4; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$l2 = unpack('V', $__astroPHP_M, $t67)[1];
$t68 = ($l2 === 0);
if ($t68) { break 1; }
do {
$t69 = $l0 + 8; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t69)[1])) & 0xFFFFFFFF;
$t70 = $l0 + 12; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$t71 = ($l2 < (unpack('V', $__astroPHP_M, $t70)[1]));
if ($t71) { break 1; }
C1028::f1028($l0, ($l6 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t72 = $l0 + 16; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$t73 = $l6 + 4; $t74 = ((unpack('V', $__astroPHP_M, $t72)[1]) + $l2) & 0xFFFFFFFF; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$__astroPHP_M[$t73] = chr($t74 & 255); $__astroPHP_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroPHP_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroPHP_M[$t73 + 3] = chr(($t74 >> 24) & 255);
} while (false);
$l2 = ($l5 + ((($l5 === $l4)) ? 0 : 24)) & 0xFFFFFFFF;
$l3 = $l5;
$t75 = ($l5 !== $l4);
if ($t75) { continue 1; }
break;
}
} while (false);
do {
$t76 = $l1 + 56; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$l2 = unpack('V', $__astroPHP_M, $t76)[1];
$t77 = $l2; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$l3 = unpack('V', $__astroPHP_M, $t77)[1];
$t78 = ($l3 === 0);
if ($t78) { break 1; }
do {
$t79 = $l0 + 8; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t79)[1])) & 0xFFFFFFFF;
$t80 = $l0 + 12; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$t81 = ($l3 < (unpack('V', $__astroPHP_M, $t80)[1]));
if ($t81) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t82 = $l0 + 16; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$t83 = $l2; $t84 = ((unpack('V', $__astroPHP_M, $t82)[1]) + $l3) & 0xFFFFFFFF; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$__astroPHP_M[$t83] = chr($t84 & 255); $__astroPHP_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroPHP_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroPHP_M[$t83 + 3] = chr(($t84 >> 24) & 255);
} while (false);
C1045::f1045($l0, ($l2 + 8) & 0xFFFFFFFF);
do {
$t85 = $l2 + 4; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$l3 = unpack('V', $__astroPHP_M, $t85)[1];
$t86 = ($l3 === 0);
if ($t86) { break 1; }
do {
$t87 = $l0 + 8; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t87)[1])) & 0xFFFFFFFF;
$t88 = $l0 + 12; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$t89 = ($l3 < (unpack('V', $__astroPHP_M, $t88)[1]));
if ($t89) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t90 = $l0 + 16; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$t91 = $l2 + 4; $t92 = ((unpack('V', $__astroPHP_M, $t90)[1]) + $l3) & 0xFFFFFFFF; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255); $__astroPHP_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroPHP_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroPHP_M[$t91 + 3] = chr(($t92 >> 24) & 255);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
