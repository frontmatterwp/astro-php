<?php
namespace AstroPHP\Internal\Generated;
final class C1051 {
public static function f1051($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ord($__astroPHP_M[$t1]);
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 4; } elseif ($t2 === 4) { break 5; } elseif ($t2 === 5) { break 6; } elseif ($t2 === 6) { break 7; } elseif ($t2 === 7) { break 8; } else { break 1; }
} while (false);
do {
$t3 = $l2; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l1 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l1 === 0);
if ($t4) { break 1; }
do {
$t5 = $l0 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t5)[1])) & 0xFFFFFFFF;
$t6 = $l0 + 12; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ($l1 < (unpack('V', $__astroPHP_M, $t6)[1]));
if ($t7) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t8 = $l0 + 16; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l2; $t10 = ((unpack('V', $__astroPHP_M, $t8)[1]) + $l1) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
} while (false);
$t11 = $l2 + 4; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l1 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = ($l1 === 0);
if ($t12) { break 8; }
do {
$t13 = $l0 + 8; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t13)[1])) & 0xFFFFFFFF;
$t14 = $l0 + 12; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = ($l1 < (unpack('V', $__astroPHP_M, $t14)[1]));
if ($t15) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t16 = $l0 + 16; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = $l2 + 4; $t18 = ((unpack('V', $__astroPHP_M, $t16)[1]) + $l1) & 0xFFFFFFFF; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
return;
} while (false);
C1052::f1052($l0, $l2);
return;
} while (false);
C1053::f1053($l0, $l2);
return;
} while (false);
do {
$t19 = $l2; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l1 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = ($l1 === 0);
if ($t20) { break 1; }
do {
$t21 = $l0 + 8; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t21)[1])) & 0xFFFFFFFF;
$t22 = $l0 + 12; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = ($l1 < (unpack('V', $__astroPHP_M, $t22)[1]));
if ($t23) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t24 = $l0 + 16; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = $l2; $t26 = ((unpack('V', $__astroPHP_M, $t24)[1]) + $l1) & 0xFFFFFFFF; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
} while (false);
do {
do {
$t27 = $l2 + 8; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$t28 = ((ord($__astroPHP_M[$t27])) !== 64);
if ($t28) { break 1; }
do {
$t29 = $l2 + 12; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l1 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = ($l1 === 0);
if ($t30) { break 1; }
do {
$t31 = $l0 + 8; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t31)[1])) & 0xFFFFFFFF;
$t32 = $l0 + 12; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = ($l1 < (unpack('V', $__astroPHP_M, $t32)[1]));
if ($t33) { break 1; }
C1028::f1028($l0, ($l2 + 12) & 0xFFFFFFFF);
break 2;
} while (false);
$t34 = $l0 + 16; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$t35 = $l2 + 12; $t36 = ((unpack('V', $__astroPHP_M, $t34)[1]) + $l1) & 0xFFFFFFFF; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
} while (false);
$t37 = $l2 + 16; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l1 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = ($l1 === 0);
if ($t38) { break 2; }
do {
$t39 = $l0 + 8; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t39)[1])) & 0xFFFFFFFF;
$t40 = $l0 + 12; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = ($l1 < (unpack('V', $__astroPHP_M, $t40)[1]));
if ($t41) { break 1; }
C1028::f1028($l0, ($l2 + 16) & 0xFFFFFFFF);
break 3;
} while (false);
$t42 = $l0 + 16; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = $l2 + 16; $t44 = ((unpack('V', $__astroPHP_M, $t42)[1]) + $l1) & 0xFFFFFFFF; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
break 2;
} while (false);
C1029::f1029($l0, ($l2 + 8) & 0xFFFFFFFF);
} while (false);
$t45 = $l2 + 4; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l1 = unpack('V', $__astroPHP_M, $t45)[1];
$t46 = ($l1 === 0);
if ($t46) { break 5; }
do {
$t47 = $l0 + 8; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t47)[1])) & 0xFFFFFFFF;
$t48 = $l0 + 12; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$t49 = ($l1 < (unpack('V', $__astroPHP_M, $t48)[1]));
if ($t49) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t50 = $l0 + 16; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$t51 = $l2 + 4; $t52 = ((unpack('V', $__astroPHP_M, $t50)[1]) + $l1) & 0xFFFFFFFF; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroPHP_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroPHP_M[$t51 + 3] = chr(($t52 >> 24) & 255);
return;
} while (false);
do {
$t53 = $l2; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$l1 = unpack('V', $__astroPHP_M, $t53)[1];
$t54 = ($l1 === 0);
if ($t54) { break 1; }
do {
$t55 = $l0 + 8; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t55)[1])) & 0xFFFFFFFF;
$t56 = $l0 + 12; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$t57 = ($l1 < (unpack('V', $__astroPHP_M, $t56)[1]));
if ($t57) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t58 = $l0 + 16; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$t59 = $l2; $t60 = ((unpack('V', $__astroPHP_M, $t58)[1]) + $l1) & 0xFFFFFFFF; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255); $__astroPHP_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroPHP_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroPHP_M[$t59 + 3] = chr(($t60 >> 24) & 255);
} while (false);
C1029::f1029($l0, ($l2 + 8) & 0xFFFFFFFF);
$t61 = $l2 + 4; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$l1 = unpack('V', $__astroPHP_M, $t61)[1];
$t62 = ($l1 === 0);
if ($t62) { break 4; }
do {
$t63 = $l0 + 8; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t63)[1])) & 0xFFFFFFFF;
$t64 = $l0 + 12; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$t65 = ($l1 < (unpack('V', $__astroPHP_M, $t64)[1]));
if ($t65) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t66 = $l0 + 16; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$t67 = $l2 + 4; $t68 = ((unpack('V', $__astroPHP_M, $t66)[1]) + $l1) & 0xFFFFFFFF; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroPHP_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroPHP_M[$t67 + 3] = chr(($t68 >> 24) & 255);
return;
} while (false);
do {
$t69 = $l2; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$l1 = unpack('V', $__astroPHP_M, $t69)[1];
$t70 = ($l1 === 0);
if ($t70) { break 1; }
do {
$t71 = $l0 + 8; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t71)[1])) & 0xFFFFFFFF;
$t72 = $l0 + 12; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$t73 = ($l1 < (unpack('V', $__astroPHP_M, $t72)[1]));
if ($t73) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t74 = $l0 + 16; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$t75 = $l2; $t76 = ((unpack('V', $__astroPHP_M, $t74)[1]) + $l1) & 0xFFFFFFFF; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255); $__astroPHP_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroPHP_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroPHP_M[$t75 + 3] = chr(($t76 >> 24) & 255);
} while (false);
$l1 = ($l2 + 8) & 0xFFFFFFFF;
do {
$t77 = $l2 + 8; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$l3 = unpack('V', $__astroPHP_M, $t77)[1];
$t78 = ($l3 === 0);
if ($t78) { break 1; }
do {
$t79 = $l0 + 8; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t79)[1])) & 0xFFFFFFFF;
$t80 = $l0 + 12; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$t81 = ($l3 < (unpack('V', $__astroPHP_M, $t80)[1]));
if ($t81) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t82 = $l0 + 16; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$t83 = $l1; $t84 = ((unpack('V', $__astroPHP_M, $t82)[1]) + $l3) & 0xFFFFFFFF; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$__astroPHP_M[$t83] = chr($t84 & 255); $__astroPHP_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroPHP_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroPHP_M[$t83 + 3] = chr(($t84 >> 24) & 255);
} while (false);
C1034::f1034($l0, $l1);
do {
$t85 = $l2 + 12; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$l1 = unpack('V', $__astroPHP_M, $t85)[1];
$t86 = ($l1 === 0);
if ($t86) { break 1; }
do {
$t87 = $l0 + 8; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t87)[1])) & 0xFFFFFFFF;
$t88 = $l0 + 12; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$t89 = ($l1 < (unpack('V', $__astroPHP_M, $t88)[1]));
if ($t89) { break 1; }
C1028::f1028($l0, ($l2 + 12) & 0xFFFFFFFF);
break 2;
} while (false);
$t90 = $l0 + 16; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$t91 = $l2 + 12; $t92 = ((unpack('V', $__astroPHP_M, $t90)[1]) + $l1) & 0xFFFFFFFF; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255); $__astroPHP_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroPHP_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroPHP_M[$t91 + 3] = chr(($t92 >> 24) & 255);
} while (false);
$t93 = $l2 + 4; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$l1 = unpack('V', $__astroPHP_M, $t93)[1];
$t94 = ($l1 === 0);
if ($t94) { break 3; }
do {
$t95 = $l0 + 8; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t95)[1])) & 0xFFFFFFFF;
$t96 = $l0 + 12; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$t97 = ($l1 < (unpack('V', $__astroPHP_M, $t96)[1]));
if ($t97) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t98 = $l0 + 16; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$t99 = $l2 + 4; $t100 = ((unpack('V', $__astroPHP_M, $t98)[1]) + $l1) & 0xFFFFFFFF; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$__astroPHP_M[$t99] = chr($t100 & 255); $__astroPHP_M[$t99 + 1] = chr(($t100 >> 8) & 255); $__astroPHP_M[$t99 + 2] = chr(($t100 >> 16) & 255); $__astroPHP_M[$t99 + 3] = chr(($t100 >> 24) & 255);
return;
} while (false);
do {
$t101 = $l2; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$l1 = unpack('V', $__astroPHP_M, $t101)[1];
$t102 = ($l1 === 0);
if ($t102) { break 1; }
do {
$t103 = $l0 + 8; if ($t103 < 0 || $t103 + 4 > $__astroPHP_N) __oob($t103);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t103)[1])) & 0xFFFFFFFF;
$t104 = $l0 + 12; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$t105 = ($l1 < (unpack('V', $__astroPHP_M, $t104)[1]));
if ($t105) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t106 = $l0 + 16; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$t107 = $l2; $t108 = ((unpack('V', $__astroPHP_M, $t106)[1]) + $l1) & 0xFFFFFFFF; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$__astroPHP_M[$t107] = chr($t108 & 255); $__astroPHP_M[$t107 + 1] = chr(($t108 >> 8) & 255); $__astroPHP_M[$t107 + 2] = chr(($t108 >> 16) & 255); $__astroPHP_M[$t107 + 3] = chr(($t108 >> 24) & 255);
} while (false);
$t109 = $l2 + 4; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$l1 = unpack('V', $__astroPHP_M, $t109)[1];
$t110 = ($l1 === 0);
if ($t110) { break 2; }
do {
$t111 = $l0 + 8; if ($t111 < 0 || $t111 + 4 > $__astroPHP_N) __oob($t111);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t111)[1])) & 0xFFFFFFFF;
$t112 = $l0 + 12; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$t113 = ($l1 < (unpack('V', $__astroPHP_M, $t112)[1]));
if ($t113) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t114 = $l0 + 16; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$t115 = $l2 + 4; $t116 = ((unpack('V', $__astroPHP_M, $t114)[1]) + $l1) & 0xFFFFFFFF; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$__astroPHP_M[$t115] = chr($t116 & 255); $__astroPHP_M[$t115 + 1] = chr(($t116 >> 8) & 255); $__astroPHP_M[$t115 + 2] = chr(($t116 >> 16) & 255); $__astroPHP_M[$t115 + 3] = chr(($t116 >> 24) & 255);
return;
} while (false);
do {
$t117 = $l2; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$l1 = unpack('V', $__astroPHP_M, $t117)[1];
$t118 = ($l1 === 0);
if ($t118) { break 1; }
do {
$t119 = $l0 + 8; if ($t119 < 0 || $t119 + 4 > $__astroPHP_N) __oob($t119);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t119)[1])) & 0xFFFFFFFF;
$t120 = $l0 + 12; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$t121 = ($l1 < (unpack('V', $__astroPHP_M, $t120)[1]));
if ($t121) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t122 = $l0 + 16; if ($t122 < 0 || $t122 + 4 > $__astroPHP_N) __oob($t122);
$t123 = $l2; $t124 = ((unpack('V', $__astroPHP_M, $t122)[1]) + $l1) & 0xFFFFFFFF; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$__astroPHP_M[$t123] = chr($t124 & 255); $__astroPHP_M[$t123 + 1] = chr(($t124 >> 8) & 255); $__astroPHP_M[$t123 + 2] = chr(($t124 >> 16) & 255); $__astroPHP_M[$t123 + 3] = chr(($t124 >> 24) & 255);
} while (false);
$t125 = $l2 + 4; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$l1 = unpack('V', $__astroPHP_M, $t125)[1];
$t126 = ($l1 === 0);
if ($t126) { break 1; }
do {
$t127 = $l0 + 8; if ($t127 < 0 || $t127 + 4 > $__astroPHP_N) __oob($t127);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t127)[1])) & 0xFFFFFFFF;
$t128 = $l0 + 12; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$t129 = ($l1 < (unpack('V', $__astroPHP_M, $t128)[1]));
if ($t129) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t130 = $l0 + 16; if ($t130 < 0 || $t130 + 4 > $__astroPHP_N) __oob($t130);
$t131 = $l2 + 4; $t132 = ((unpack('V', $__astroPHP_M, $t130)[1]) + $l1) & 0xFFFFFFFF; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
$__astroPHP_M[$t131] = chr($t132 & 255); $__astroPHP_M[$t131 + 1] = chr(($t132 >> 8) & 255); $__astroPHP_M[$t131 + 2] = chr(($t132 >> 16) & 255); $__astroPHP_M[$t131 + 3] = chr(($t132 >> 24) & 255);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
