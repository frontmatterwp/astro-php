<?php
namespace AstroPHP\Internal\Generated;
final class C1059 {
public static function f1059($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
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
do {
$t1 = $l1; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ((ord($__astroPHP_M[$t1])) + 4294967264) & 0xFFFFFFFF;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 4; } elseif ($t2 === 4) { break 5; } elseif ($t2 === 5) { break 6; } elseif ($t2 === 6) { break 7; } elseif ($t2 === 7) { break 8; } elseif ($t2 === 8) { break 9; } else { break 1; }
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
C1073::f1073($l0, ($l2 + 8) & 0xFFFFFFFF);
$t11 = $l2 + 4; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l1 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = ($l1 === 0);
if ($t12) { break 9; }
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
C1047::f1047($l0, $l2, $l0);
$t27 = $l2 + 4; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l1 = unpack('V', $__astroPHP_M, $t27)[1];
$t28 = ($l1 === 0);
if ($t28) { break 8; }
do {
$t29 = $l0 + 8; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t29)[1])) & 0xFFFFFFFF;
$t30 = $l0 + 12; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = ($l1 < (unpack('V', $__astroPHP_M, $t30)[1]));
if ($t31) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t32 = $l0 + 16; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = $l2 + 4; $t34 = ((unpack('V', $__astroPHP_M, $t32)[1]) + $l1) & 0xFFFFFFFF; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
return;
} while (false);
do {
$t35 = $l2; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l1 = unpack('V', $__astroPHP_M, $t35)[1];
$t36 = ($l1 === 0);
if ($t36) { break 1; }
do {
$t37 = $l0 + 8; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t37)[1])) & 0xFFFFFFFF;
$t38 = $l0 + 12; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$t39 = ($l1 < (unpack('V', $__astroPHP_M, $t38)[1]));
if ($t39) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t40 = $l0 + 16; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = $l2; $t42 = ((unpack('V', $__astroPHP_M, $t40)[1]) + $l1) & 0xFFFFFFFF; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
} while (false);
C1027::f1027($l0, $l2);
$t43 = $l2 + 4; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l1 = unpack('V', $__astroPHP_M, $t43)[1];
$t44 = ($l1 === 0);
if ($t44) { break 7; }
do {
$t45 = $l0 + 8; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t45)[1])) & 0xFFFFFFFF;
$t46 = $l0 + 12; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$t47 = ($l1 < (unpack('V', $__astroPHP_M, $t46)[1]));
if ($t47) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t48 = $l0 + 16; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$t49 = $l2 + 4; $t50 = ((unpack('V', $__astroPHP_M, $t48)[1]) + $l1) & 0xFFFFFFFF; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
return;
} while (false);
do {
$t51 = $l2; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l1 = unpack('V', $__astroPHP_M, $t51)[1];
$t52 = ($l1 === 0);
if ($t52) { break 1; }
do {
$t53 = $l0 + 8; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t53)[1])) & 0xFFFFFFFF;
$t54 = $l0 + 12; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = ($l1 < (unpack('V', $__astroPHP_M, $t54)[1]));
if ($t55) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t56 = $l0 + 16; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$t57 = $l2; $t58 = ((unpack('V', $__astroPHP_M, $t56)[1]) + $l1) & 0xFFFFFFFF; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
} while (false);
C1074::f1074($l0, $l2);
$t59 = $l2 + 4; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l1 = unpack('V', $__astroPHP_M, $t59)[1];
$t60 = ($l1 === 0);
if ($t60) { break 6; }
do {
$t61 = $l0 + 8; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t61)[1])) & 0xFFFFFFFF;
$t62 = $l0 + 12; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$t63 = ($l1 < (unpack('V', $__astroPHP_M, $t62)[1]));
if ($t63) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t64 = $l0 + 16; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$t65 = $l2 + 4; $t66 = ((unpack('V', $__astroPHP_M, $t64)[1]) + $l1) & 0xFFFFFFFF; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
return;
} while (false);
do {
$t67 = $l2; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$l1 = unpack('V', $__astroPHP_M, $t67)[1];
$t68 = ($l1 === 0);
if ($t68) { break 1; }
do {
$t69 = $l0 + 8; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t69)[1])) & 0xFFFFFFFF;
$t70 = $l0 + 12; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$t71 = ($l1 < (unpack('V', $__astroPHP_M, $t70)[1]));
if ($t71) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t72 = $l0 + 16; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$t73 = $l2; $t74 = ((unpack('V', $__astroPHP_M, $t72)[1]) + $l1) & 0xFFFFFFFF; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$__astroPHP_M[$t73] = chr($t74 & 255); $__astroPHP_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroPHP_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroPHP_M[$t73 + 3] = chr(($t74 >> 24) & 255);
} while (false);
C1075::f1075($l0, $l2);
$t75 = $l2 + 4; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$l1 = unpack('V', $__astroPHP_M, $t75)[1];
$t76 = ($l1 === 0);
if ($t76) { break 5; }
do {
$t77 = $l0 + 8; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t77)[1])) & 0xFFFFFFFF;
$t78 = $l0 + 12; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$t79 = ($l1 < (unpack('V', $__astroPHP_M, $t78)[1]));
if ($t79) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t80 = $l0 + 16; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$t81 = $l2 + 4; $t82 = ((unpack('V', $__astroPHP_M, $t80)[1]) + $l1) & 0xFFFFFFFF; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$__astroPHP_M[$t81] = chr($t82 & 255); $__astroPHP_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroPHP_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroPHP_M[$t81 + 3] = chr(($t82 >> 24) & 255);
return;
} while (false);
do {
$t83 = $l2; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$l1 = unpack('V', $__astroPHP_M, $t83)[1];
$t84 = ($l1 === 0);
if ($t84) { break 1; }
do {
$t85 = $l0 + 8; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t85)[1])) & 0xFFFFFFFF;
$t86 = $l0 + 12; if ($t86 < 0 || $t86 + 4 > $__astroPHP_N) __oob($t86);
$t87 = ($l1 < (unpack('V', $__astroPHP_M, $t86)[1]));
if ($t87) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t88 = $l0 + 16; if ($t88 < 0 || $t88 + 4 > $__astroPHP_N) __oob($t88);
$t89 = $l2; $t90 = ((unpack('V', $__astroPHP_M, $t88)[1]) + $l1) & 0xFFFFFFFF; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255); $__astroPHP_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroPHP_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroPHP_M[$t89 + 3] = chr(($t90 >> 24) & 255);
} while (false);
C1076::f1076($l0, $l2);
$t91 = $l2 + 4; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$l1 = unpack('V', $__astroPHP_M, $t91)[1];
$t92 = ($l1 === 0);
if ($t92) { break 4; }
do {
$t93 = $l0 + 8; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t93)[1])) & 0xFFFFFFFF;
$t94 = $l0 + 12; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$t95 = ($l1 < (unpack('V', $__astroPHP_M, $t94)[1]));
if ($t95) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t96 = $l0 + 16; if ($t96 < 0 || $t96 + 4 > $__astroPHP_N) __oob($t96);
$t97 = $l2 + 4; $t98 = ((unpack('V', $__astroPHP_M, $t96)[1]) + $l1) & 0xFFFFFFFF; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$__astroPHP_M[$t97] = chr($t98 & 255); $__astroPHP_M[$t97 + 1] = chr(($t98 >> 8) & 255); $__astroPHP_M[$t97 + 2] = chr(($t98 >> 16) & 255); $__astroPHP_M[$t97 + 3] = chr(($t98 >> 24) & 255);
return;
} while (false);
do {
$t99 = $l2; if ($t99 < 0 || $t99 + 4 > $__astroPHP_N) __oob($t99);
$l1 = unpack('V', $__astroPHP_M, $t99)[1];
$t100 = ($l1 === 0);
if ($t100) { break 1; }
do {
$t101 = $l0 + 8; if ($t101 < 0 || $t101 + 4 > $__astroPHP_N) __oob($t101);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t101)[1])) & 0xFFFFFFFF;
$t102 = $l0 + 12; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$t103 = ($l1 < (unpack('V', $__astroPHP_M, $t102)[1]));
if ($t103) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t104 = $l0 + 16; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$t105 = $l2; $t106 = ((unpack('V', $__astroPHP_M, $t104)[1]) + $l1) & 0xFFFFFFFF; if ($t105 < 0 || $t105 + 4 > $__astroPHP_N) __oob($t105);
$__astroPHP_M[$t105] = chr($t106 & 255); $__astroPHP_M[$t105 + 1] = chr(($t106 >> 8) & 255); $__astroPHP_M[$t105 + 2] = chr(($t106 >> 16) & 255); $__astroPHP_M[$t105 + 3] = chr(($t106 >> 24) & 255);
} while (false);
C1077::f1077($l0, $l2);
$t107 = $l2 + 4; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$l1 = unpack('V', $__astroPHP_M, $t107)[1];
$t108 = ($l1 === 0);
if ($t108) { break 3; }
do {
$t109 = $l0 + 8; if ($t109 < 0 || $t109 + 4 > $__astroPHP_N) __oob($t109);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t109)[1])) & 0xFFFFFFFF;
$t110 = $l0 + 12; if ($t110 < 0 || $t110 + 4 > $__astroPHP_N) __oob($t110);
$t111 = ($l1 < (unpack('V', $__astroPHP_M, $t110)[1]));
if ($t111) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t112 = $l0 + 16; if ($t112 < 0 || $t112 + 4 > $__astroPHP_N) __oob($t112);
$t113 = $l2 + 4; $t114 = ((unpack('V', $__astroPHP_M, $t112)[1]) + $l1) & 0xFFFFFFFF; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$__astroPHP_M[$t113] = chr($t114 & 255); $__astroPHP_M[$t113 + 1] = chr(($t114 >> 8) & 255); $__astroPHP_M[$t113 + 2] = chr(($t114 >> 16) & 255); $__astroPHP_M[$t113 + 3] = chr(($t114 >> 24) & 255);
return;
} while (false);
C1078::f1078($l0, $l2);
return;
} while (false);
C1079::f1079($l0, $l2);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
