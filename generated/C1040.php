<?php
namespace AstroPHP\Internal\Generated;
final class C1040 {
public static function f1040($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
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
$t16 = $l1 + 40; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$l3 = unpack('V', $__astroPHP_M, $t16)[1];
$t17 = ($l3 === 0);
if ($t17) { break 1; }
do {
$t18 = $l3; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l2 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = ($l2 === 0);
if ($t19) { break 1; }
do {
$t20 = $l0 + 8; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t20)[1])) & 0xFFFFFFFF;
$t21 = $l0 + 12; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = ($l2 < (unpack('V', $__astroPHP_M, $t21)[1]));
if ($t22) { break 1; }
C1028::f1028($l0, $l3);
break 2;
} while (false);
$t23 = $l0 + 16; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = $l3; $t25 = ((unpack('V', $__astroPHP_M, $t23)[1]) + $l2) & 0xFFFFFFFF; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$__astroPHP_M[$t24] = chr($t25 & 255); $__astroPHP_M[$t24 + 1] = chr(($t25 >> 8) & 255); $__astroPHP_M[$t24 + 2] = chr(($t25 >> 16) & 255); $__astroPHP_M[$t24 + 3] = chr(($t25 >> 24) & 255);
} while (false);
do {
$t26 = $l3 + 12; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l2 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = ($l2 === 0);
if ($t27) { break 1; }
$l2 = ($l2 << (3 & 31)) & 0xFFFFFFFF;
$t28 = $l3 + 8; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l4 = unpack('V', $__astroPHP_M, $t28)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l2;
$l4 = $l4;
$t29 = (($l4 + 4) & 0xFFFFFFFF); if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l2 = unpack('V', $__astroPHP_M, $t29)[1];
do {
do {
$t30 = $l4; if ($t30 < 0 || $t30 + 1 > $__astroPHP_N) __oob($t30);
$t31 = ((ord($__astroPHP_M[$t30])) !== 1);
if ($t31) { break 1; }
do {
$t32 = $l2; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l6 = unpack('V', $__astroPHP_M, $t32)[1];
$t33 = ($l6 === 0);
if ($t33) { break 1; }
do {
$t34 = $l0 + 8; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l6 = ($l6 - (unpack('V', $__astroPHP_M, $t34)[1])) & 0xFFFFFFFF;
$t35 = $l0 + 12; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = ($l6 < (unpack('V', $__astroPHP_M, $t35)[1]));
if ($t36) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t37 = $l0 + 16; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = $l2; $t39 = ((unpack('V', $__astroPHP_M, $t37)[1]) + $l6) & 0xFFFFFFFF; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
} while (false);
C1029::f1029($l0, ($l2 + 8) & 0xFFFFFFFF);
$t40 = $l2 + 4; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$l6 = unpack('V', $__astroPHP_M, $t40)[1];
$t41 = ($l6 === 0);
if ($t41) { break 2; }
do {
$t42 = $l0 + 8; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l6 = ($l6 - (unpack('V', $__astroPHP_M, $t42)[1])) & 0xFFFFFFFF;
$t43 = $l0 + 12; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = ($l6 < (unpack('V', $__astroPHP_M, $t43)[1]));
if ($t44) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
break 3;
} while (false);
$t45 = $l0 + 16; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = $l2 + 4; $t47 = ((unpack('V', $__astroPHP_M, $t45)[1]) + $l6) & 0xFFFFFFFF; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$__astroPHP_M[$t46] = chr($t47 & 255); $__astroPHP_M[$t46 + 1] = chr(($t47 >> 8) & 255); $__astroPHP_M[$t46 + 2] = chr(($t47 >> 16) & 255); $__astroPHP_M[$t46 + 3] = chr(($t47 >> 24) & 255);
break 2;
} while (false);
C1068::f1068($l0, $l2);
} while (false);
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
$l2 = $l5;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$t48 = $l5;
if ($t48) { continue 1; }
break;
}
} while (false);
$t49 = $l3 + 4; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l2 = unpack('V', $__astroPHP_M, $t49)[1];
$t50 = ($l2 === 0);
if ($t50) { break 1; }
do {
$t51 = $l0 + 8; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t51)[1])) & 0xFFFFFFFF;
$t52 = $l0 + 12; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$t53 = ($l2 < (unpack('V', $__astroPHP_M, $t52)[1]));
if ($t53) { break 1; }
C1028::f1028($l0, ($l3 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t54 = $l0 + 16; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = $l3 + 4; $t56 = ((unpack('V', $__astroPHP_M, $t54)[1]) + $l2) & 0xFFFFFFFF; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
} while (false);
do {
$t57 = $l1 + 44; if ($t57 < 0 || $t57 + 1 > $__astroPHP_N) __oob($t57);
$l4 = ord($__astroPHP_M[$t57]);
$t58 = ($l4 === 2);
if ($t58) { break 1; }
$t59 = $l1 + 48; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l2 = unpack('V', $__astroPHP_M, $t59)[1];
do {
$t60 = (($l4 & 1) === 0);
if ($t60) { break 1; }
C1092::f1092($l0, $l2);
break 2;
} while (false);
do {
$t61 = $l2; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$l4 = unpack('V', $__astroPHP_M, $t61)[1];
$t62 = ($l4 === 0);
if ($t62) { break 1; }
do {
$t63 = $l0 + 8; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t63)[1])) & 0xFFFFFFFF;
$t64 = $l0 + 12; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$t65 = ($l4 < (unpack('V', $__astroPHP_M, $t64)[1]));
if ($t65) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t66 = $l0 + 16; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$t67 = $l2; $t68 = ((unpack('V', $__astroPHP_M, $t66)[1]) + $l4) & 0xFFFFFFFF; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroPHP_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroPHP_M[$t67 + 3] = chr(($t68 >> 24) & 255);
} while (false);
$t69 = $l2 + 4; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$l4 = unpack('V', $__astroPHP_M, $t69)[1];
$t70 = ($l4 === 0);
if ($t70) { break 1; }
do {
$t71 = $l0 + 8; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$l4 = ($l4 - (unpack('V', $__astroPHP_M, $t71)[1])) & 0xFFFFFFFF;
$t72 = $l0 + 12; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$t73 = ($l4 < (unpack('V', $__astroPHP_M, $t72)[1]));
if ($t73) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t74 = $l0 + 16; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$t75 = $l2 + 4; $t76 = ((unpack('V', $__astroPHP_M, $t74)[1]) + $l4) & 0xFFFFFFFF; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255); $__astroPHP_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroPHP_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroPHP_M[$t75 + 3] = chr(($t76 >> 24) & 255);
} while (false);
do {
$t77 = $l1 + 52; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$l6 = unpack('V', $__astroPHP_M, $t77)[1];
$t78 = ($l6 === 0);
if ($t78) { break 1; }
do {
$t79 = $l6; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$l2 = unpack('V', $__astroPHP_M, $t79)[1];
$t80 = ($l2 === 0);
if ($t80) { break 1; }
do {
$t81 = $l0 + 8; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t81)[1])) & 0xFFFFFFFF;
$t82 = $l0 + 12; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$t83 = ($l2 < (unpack('V', $__astroPHP_M, $t82)[1]));
if ($t83) { break 1; }
C1028::f1028($l0, $l6);
break 2;
} while (false);
$t84 = $l0 + 16; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$t85 = $l6; $t86 = ((unpack('V', $__astroPHP_M, $t84)[1]) + $l2) & 0xFFFFFFFF; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$__astroPHP_M[$t85] = chr($t86 & 255); $__astroPHP_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroPHP_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroPHP_M[$t85 + 3] = chr(($t86 >> 24) & 255);
} while (false);
do {
$t87 = $l6 + 12; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$l2 = unpack('V', $__astroPHP_M, $t87)[1];
$t88 = ($l2 === 0);
if ($t88) { break 1; }
$l2 = ($l2 << (3 & 31)) & 0xFFFFFFFF;
$t89 = $l6 + 8; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$l4 = unpack('V', $__astroPHP_M, $t89)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l4;
C1031::f1031($l0, $l4);
$l5 = ($l2 + 4294967288) & 0xFFFFFFFF;
$l2 = $l5;
$l4 = ($l4 + 8) & 0xFFFFFFFF;
$t90 = $l5;
if ($t90) { continue 1; }
break;
}
} while (false);
$t91 = $l6 + 4; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$l2 = unpack('V', $__astroPHP_M, $t91)[1];
$t92 = ($l2 === 0);
if ($t92) { break 1; }
do {
$t93 = $l0 + 8; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t93)[1])) & 0xFFFFFFFF;
$t94 = $l0 + 12; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$t95 = ($l2 < (unpack('V', $__astroPHP_M, $t94)[1]));
if ($t95) { break 1; }
C1028::f1028($l0, ($l6 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t96 = $l0 + 16; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$t97 = $l6 + 4; $t98 = ((unpack('V', $__astroPHP_M, $t96)[1]) + $l2) & 0xFFFFFFFF; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$__astroPHP_M[$t97] = chr($t98 & 255); $__astroPHP_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroPHP_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroPHP_M[$t97 + 3] = chr(($t98 >> 24) & 255);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
