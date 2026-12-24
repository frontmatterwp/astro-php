<?php
namespace AstroPHP\Internal\Generated;
final class C1031 {
public static function f1031($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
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
if ($t2 === 0) { break 2; } elseif ($t2 === 1) { break 3; } elseif ($t2 === 2) { break 4; } elseif ($t2 === 3) { break 5; } elseif ($t2 === 4) { break 6; } elseif ($t2 === 5) { break 7; } elseif ($t2 === 6) { break 8; } elseif ($t2 === 7) { break 9; } elseif ($t2 === 8) { break 10; } elseif ($t2 === 9) { break 11; } elseif ($t2 === 10) { break 27; } elseif ($t2 === 11) { break 12; } elseif ($t2 === 12) { break 13; } elseif ($t2 === 13) { break 14; } elseif ($t2 === 14) { break 15; } elseif ($t2 === 15) { break 16; } elseif ($t2 === 16) { break 17; } elseif ($t2 === 17) { break 18; } elseif ($t2 === 18) { break 19; } elseif ($t2 === 19) { break 20; } elseif ($t2 === 20) { break 21; } elseif ($t2 === 21) { break 22; } elseif ($t2 === 22) { break 23; } elseif ($t2 === 23) { break 24; } elseif ($t2 === 24) { break 25; } elseif ($t2 === 25) { break 1; } elseif ($t2 === 26) { break 26; } elseif ($t2 === 27) { break 28; } elseif ($t2 === 28) { break 29; } elseif ($t2 === 29) { break 30; } elseif ($t2 === 30) { break 31; } elseif ($t2 === 31) { break 32; } elseif ($t2 === 32) { break 33; } elseif ($t2 === 33) { break 34; } elseif ($t2 === 34) { break 35; } elseif ($t2 === 35) { break 36; } elseif ($t2 === 36) { break 37; } elseif ($t2 === 37) { break 38; } else { break 2; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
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
if ($t12) { break 37; }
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
$t27 = $l2 + 4; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l1 = unpack('V', $__astroPHP_M, $t27)[1];
$t28 = ($l1 === 0);
if ($t28) { break 36; }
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
$t43 = $l2 + 4; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l1 = unpack('V', $__astroPHP_M, $t43)[1];
$t44 = ($l1 === 0);
if ($t44) { break 35; }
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
$t59 = $l2 + 4; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l1 = unpack('V', $__astroPHP_M, $t59)[1];
$t60 = ($l1 === 0);
if ($t60) { break 34; }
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
$t75 = $l2 + 4; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$l1 = unpack('V', $__astroPHP_M, $t75)[1];
$t76 = ($l1 === 0);
if ($t76) { break 33; }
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
$t91 = $l2 + 4; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$l1 = unpack('V', $__astroPHP_M, $t91)[1];
$t92 = ($l1 === 0);
if ($t92) { break 32; }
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
$t107 = $l2 + 4; if ($t107 < 0 || $t107 + 4 > $__astroPHP_N) __oob($t107);
$l1 = unpack('V', $__astroPHP_M, $t107)[1];
$t108 = ($l1 === 0);
if ($t108) { break 31; }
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
do {
$t115 = $l2; if ($t115 < 0 || $t115 + 4 > $__astroPHP_N) __oob($t115);
$l1 = unpack('V', $__astroPHP_M, $t115)[1];
$t116 = ($l1 === 0);
if ($t116) { break 1; }
do {
$t117 = $l0 + 8; if ($t117 < 0 || $t117 + 4 > $__astroPHP_N) __oob($t117);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t117)[1])) & 0xFFFFFFFF;
$t118 = $l0 + 12; if ($t118 < 0 || $t118 + 4 > $__astroPHP_N) __oob($t118);
$t119 = ($l1 < (unpack('V', $__astroPHP_M, $t118)[1]));
if ($t119) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t120 = $l0 + 16; if ($t120 < 0 || $t120 + 4 > $__astroPHP_N) __oob($t120);
$t121 = $l2; $t122 = ((unpack('V', $__astroPHP_M, $t120)[1]) + $l1) & 0xFFFFFFFF; if ($t121 < 0 || $t121 + 4 > $__astroPHP_N) __oob($t121);
$__astroPHP_M[$t121] = chr($t122 & 255); $__astroPHP_M[$t121 + 1] = chr(($t122 >> 8) & 255); $__astroPHP_M[$t121 + 2] = chr(($t122 >> 16) & 255); $__astroPHP_M[$t121 + 3] = chr(($t122 >> 24) & 255);
} while (false);
$t123 = $l2 + 4; if ($t123 < 0 || $t123 + 4 > $__astroPHP_N) __oob($t123);
$l1 = unpack('V', $__astroPHP_M, $t123)[1];
$t124 = ($l1 === 0);
if ($t124) { break 30; }
do {
$t125 = $l0 + 8; if ($t125 < 0 || $t125 + 4 > $__astroPHP_N) __oob($t125);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t125)[1])) & 0xFFFFFFFF;
$t126 = $l0 + 12; if ($t126 < 0 || $t126 + 4 > $__astroPHP_N) __oob($t126);
$t127 = ($l1 < (unpack('V', $__astroPHP_M, $t126)[1]));
if ($t127) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t128 = $l0 + 16; if ($t128 < 0 || $t128 + 4 > $__astroPHP_N) __oob($t128);
$t129 = $l2 + 4; $t130 = ((unpack('V', $__astroPHP_M, $t128)[1]) + $l1) & 0xFFFFFFFF; if ($t129 < 0 || $t129 + 4 > $__astroPHP_N) __oob($t129);
$__astroPHP_M[$t129] = chr($t130 & 255); $__astroPHP_M[$t129 + 1] = chr(($t130 >> 8) & 255); $__astroPHP_M[$t129 + 2] = chr(($t130 >> 16) & 255); $__astroPHP_M[$t129 + 3] = chr(($t130 >> 24) & 255);
return;
} while (false);
do {
$t131 = $l2; if ($t131 < 0 || $t131 + 4 > $__astroPHP_N) __oob($t131);
$l1 = unpack('V', $__astroPHP_M, $t131)[1];
$t132 = ($l1 === 0);
if ($t132) { break 1; }
do {
$t133 = $l0 + 8; if ($t133 < 0 || $t133 + 4 > $__astroPHP_N) __oob($t133);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t133)[1])) & 0xFFFFFFFF;
$t134 = $l0 + 12; if ($t134 < 0 || $t134 + 4 > $__astroPHP_N) __oob($t134);
$t135 = ($l1 < (unpack('V', $__astroPHP_M, $t134)[1]));
if ($t135) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t136 = $l0 + 16; if ($t136 < 0 || $t136 + 4 > $__astroPHP_N) __oob($t136);
$t137 = $l2; $t138 = ((unpack('V', $__astroPHP_M, $t136)[1]) + $l1) & 0xFFFFFFFF; if ($t137 < 0 || $t137 + 4 > $__astroPHP_N) __oob($t137);
$__astroPHP_M[$t137] = chr($t138 & 255); $__astroPHP_M[$t137 + 1] = chr(($t138 >> 8) & 255); $__astroPHP_M[$t137 + 2] = chr(($t138 >> 16) & 255); $__astroPHP_M[$t137 + 3] = chr(($t138 >> 24) & 255);
} while (false);
$t139 = $l2 + 4; if ($t139 < 0 || $t139 + 4 > $__astroPHP_N) __oob($t139);
$l1 = unpack('V', $__astroPHP_M, $t139)[1];
$t140 = ($l1 === 0);
if ($t140) { break 29; }
do {
$t141 = $l0 + 8; if ($t141 < 0 || $t141 + 4 > $__astroPHP_N) __oob($t141);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t141)[1])) & 0xFFFFFFFF;
$t142 = $l0 + 12; if ($t142 < 0 || $t142 + 4 > $__astroPHP_N) __oob($t142);
$t143 = ($l1 < (unpack('V', $__astroPHP_M, $t142)[1]));
if ($t143) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t144 = $l0 + 16; if ($t144 < 0 || $t144 + 4 > $__astroPHP_N) __oob($t144);
$t145 = $l2 + 4; $t146 = ((unpack('V', $__astroPHP_M, $t144)[1]) + $l1) & 0xFFFFFFFF; if ($t145 < 0 || $t145 + 4 > $__astroPHP_N) __oob($t145);
$__astroPHP_M[$t145] = chr($t146 & 255); $__astroPHP_M[$t145 + 1] = chr(($t146 >> 8) & 255); $__astroPHP_M[$t145 + 2] = chr(($t146 >> 16) & 255); $__astroPHP_M[$t145 + 3] = chr(($t146 >> 24) & 255);
return;
} while (false);
do {
$t147 = $l2; if ($t147 < 0 || $t147 + 4 > $__astroPHP_N) __oob($t147);
$l1 = unpack('V', $__astroPHP_M, $t147)[1];
$t148 = ($l1 === 0);
if ($t148) { break 1; }
do {
$t149 = $l0 + 8; if ($t149 < 0 || $t149 + 4 > $__astroPHP_N) __oob($t149);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t149)[1])) & 0xFFFFFFFF;
$t150 = $l0 + 12; if ($t150 < 0 || $t150 + 4 > $__astroPHP_N) __oob($t150);
$t151 = ($l1 < (unpack('V', $__astroPHP_M, $t150)[1]));
if ($t151) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t152 = $l0 + 16; if ($t152 < 0 || $t152 + 4 > $__astroPHP_N) __oob($t152);
$t153 = $l2; $t154 = ((unpack('V', $__astroPHP_M, $t152)[1]) + $l1) & 0xFFFFFFFF; if ($t153 < 0 || $t153 + 4 > $__astroPHP_N) __oob($t153);
$__astroPHP_M[$t153] = chr($t154 & 255); $__astroPHP_M[$t153 + 1] = chr(($t154 >> 8) & 255); $__astroPHP_M[$t153 + 2] = chr(($t154 >> 16) & 255); $__astroPHP_M[$t153 + 3] = chr(($t154 >> 24) & 255);
} while (false);
$t155 = $l2 + 4; if ($t155 < 0 || $t155 + 4 > $__astroPHP_N) __oob($t155);
$l1 = unpack('V', $__astroPHP_M, $t155)[1];
$t156 = ($l1 === 0);
if ($t156) { break 28; }
do {
$t157 = $l0 + 8; if ($t157 < 0 || $t157 + 4 > $__astroPHP_N) __oob($t157);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t157)[1])) & 0xFFFFFFFF;
$t158 = $l0 + 12; if ($t158 < 0 || $t158 + 4 > $__astroPHP_N) __oob($t158);
$t159 = ($l1 < (unpack('V', $__astroPHP_M, $t158)[1]));
if ($t159) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t160 = $l0 + 16; if ($t160 < 0 || $t160 + 4 > $__astroPHP_N) __oob($t160);
$t161 = $l2 + 4; $t162 = ((unpack('V', $__astroPHP_M, $t160)[1]) + $l1) & 0xFFFFFFFF; if ($t161 < 0 || $t161 + 4 > $__astroPHP_N) __oob($t161);
$__astroPHP_M[$t161] = chr($t162 & 255); $__astroPHP_M[$t161 + 1] = chr(($t162 >> 8) & 255); $__astroPHP_M[$t161 + 2] = chr(($t162 >> 16) & 255); $__astroPHP_M[$t161 + 3] = chr(($t162 >> 24) & 255);
return;
} while (false);
do {
$t163 = $l2; if ($t163 < 0 || $t163 + 4 > $__astroPHP_N) __oob($t163);
$l1 = unpack('V', $__astroPHP_M, $t163)[1];
$t164 = ($l1 === 0);
if ($t164) { break 1; }
do {
$t165 = $l0 + 8; if ($t165 < 0 || $t165 + 4 > $__astroPHP_N) __oob($t165);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t165)[1])) & 0xFFFFFFFF;
$t166 = $l0 + 12; if ($t166 < 0 || $t166 + 4 > $__astroPHP_N) __oob($t166);
$t167 = ($l1 < (unpack('V', $__astroPHP_M, $t166)[1]));
if ($t167) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t168 = $l0 + 16; if ($t168 < 0 || $t168 + 4 > $__astroPHP_N) __oob($t168);
$t169 = $l2; $t170 = ((unpack('V', $__astroPHP_M, $t168)[1]) + $l1) & 0xFFFFFFFF; if ($t169 < 0 || $t169 + 4 > $__astroPHP_N) __oob($t169);
$__astroPHP_M[$t169] = chr($t170 & 255); $__astroPHP_M[$t169 + 1] = chr(($t170 >> 8) & 255); $__astroPHP_M[$t169 + 2] = chr(($t170 >> 16) & 255); $__astroPHP_M[$t169 + 3] = chr(($t170 >> 24) & 255);
} while (false);
$t171 = $l2 + 4; if ($t171 < 0 || $t171 + 4 > $__astroPHP_N) __oob($t171);
$l1 = unpack('V', $__astroPHP_M, $t171)[1];
$t172 = ($l1 === 0);
if ($t172) { break 27; }
do {
$t173 = $l0 + 8; if ($t173 < 0 || $t173 + 4 > $__astroPHP_N) __oob($t173);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t173)[1])) & 0xFFFFFFFF;
$t174 = $l0 + 12; if ($t174 < 0 || $t174 + 4 > $__astroPHP_N) __oob($t174);
$t175 = ($l1 < (unpack('V', $__astroPHP_M, $t174)[1]));
if ($t175) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t176 = $l0 + 16; if ($t176 < 0 || $t176 + 4 > $__astroPHP_N) __oob($t176);
$t177 = $l2 + 4; $t178 = ((unpack('V', $__astroPHP_M, $t176)[1]) + $l1) & 0xFFFFFFFF; if ($t177 < 0 || $t177 + 4 > $__astroPHP_N) __oob($t177);
$__astroPHP_M[$t177] = chr($t178 & 255); $__astroPHP_M[$t177 + 1] = chr(($t178 >> 8) & 255); $__astroPHP_M[$t177 + 2] = chr(($t178 >> 16) & 255); $__astroPHP_M[$t177 + 3] = chr(($t178 >> 24) & 255);
return;
} while (false);
do {
$t179 = $l2; if ($t179 < 0 || $t179 + 4 > $__astroPHP_N) __oob($t179);
$l1 = unpack('V', $__astroPHP_M, $t179)[1];
$t180 = ($l1 === 0);
if ($t180) { break 1; }
do {
$t181 = $l0 + 8; if ($t181 < 0 || $t181 + 4 > $__astroPHP_N) __oob($t181);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t181)[1])) & 0xFFFFFFFF;
$t182 = $l0 + 12; if ($t182 < 0 || $t182 + 4 > $__astroPHP_N) __oob($t182);
$t183 = ($l1 < (unpack('V', $__astroPHP_M, $t182)[1]));
if ($t183) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t184 = $l0 + 16; if ($t184 < 0 || $t184 + 4 > $__astroPHP_N) __oob($t184);
$t185 = $l2; $t186 = ((unpack('V', $__astroPHP_M, $t184)[1]) + $l1) & 0xFFFFFFFF; if ($t185 < 0 || $t185 + 4 > $__astroPHP_N) __oob($t185);
$__astroPHP_M[$t185] = chr($t186 & 255); $__astroPHP_M[$t185 + 1] = chr(($t186 >> 8) & 255); $__astroPHP_M[$t185 + 2] = chr(($t186 >> 16) & 255); $__astroPHP_M[$t185 + 3] = chr(($t186 >> 24) & 255);
} while (false);
$t187 = $l2 + 4; if ($t187 < 0 || $t187 + 4 > $__astroPHP_N) __oob($t187);
$l1 = unpack('V', $__astroPHP_M, $t187)[1];
$t188 = ($l1 === 0);
if ($t188) { break 26; }
do {
$t189 = $l0 + 8; if ($t189 < 0 || $t189 + 4 > $__astroPHP_N) __oob($t189);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t189)[1])) & 0xFFFFFFFF;
$t190 = $l0 + 12; if ($t190 < 0 || $t190 + 4 > $__astroPHP_N) __oob($t190);
$t191 = ($l1 < (unpack('V', $__astroPHP_M, $t190)[1]));
if ($t191) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t192 = $l0 + 16; if ($t192 < 0 || $t192 + 4 > $__astroPHP_N) __oob($t192);
$t193 = $l2 + 4; $t194 = ((unpack('V', $__astroPHP_M, $t192)[1]) + $l1) & 0xFFFFFFFF; if ($t193 < 0 || $t193 + 4 > $__astroPHP_N) __oob($t193);
$__astroPHP_M[$t193] = chr($t194 & 255); $__astroPHP_M[$t193 + 1] = chr(($t194 >> 8) & 255); $__astroPHP_M[$t193 + 2] = chr(($t194 >> 16) & 255); $__astroPHP_M[$t193 + 3] = chr(($t194 >> 24) & 255);
return;
} while (false);
do {
$t195 = $l2; if ($t195 < 0 || $t195 + 4 > $__astroPHP_N) __oob($t195);
$l1 = unpack('V', $__astroPHP_M, $t195)[1];
$t196 = ($l1 === 0);
if ($t196) { break 1; }
do {
$t197 = $l0 + 8; if ($t197 < 0 || $t197 + 4 > $__astroPHP_N) __oob($t197);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t197)[1])) & 0xFFFFFFFF;
$t198 = $l0 + 12; if ($t198 < 0 || $t198 + 4 > $__astroPHP_N) __oob($t198);
$t199 = ($l1 < (unpack('V', $__astroPHP_M, $t198)[1]));
if ($t199) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t200 = $l0 + 16; if ($t200 < 0 || $t200 + 4 > $__astroPHP_N) __oob($t200);
$t201 = $l2; $t202 = ((unpack('V', $__astroPHP_M, $t200)[1]) + $l1) & 0xFFFFFFFF; if ($t201 < 0 || $t201 + 4 > $__astroPHP_N) __oob($t201);
$__astroPHP_M[$t201] = chr($t202 & 255); $__astroPHP_M[$t201 + 1] = chr(($t202 >> 8) & 255); $__astroPHP_M[$t201 + 2] = chr(($t202 >> 16) & 255); $__astroPHP_M[$t201 + 3] = chr(($t202 >> 24) & 255);
} while (false);
$t203 = $l2 + 4; if ($t203 < 0 || $t203 + 4 > $__astroPHP_N) __oob($t203);
$l1 = unpack('V', $__astroPHP_M, $t203)[1];
$t204 = ($l1 === 0);
if ($t204) { break 25; }
do {
$t205 = $l0 + 8; if ($t205 < 0 || $t205 + 4 > $__astroPHP_N) __oob($t205);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t205)[1])) & 0xFFFFFFFF;
$t206 = $l0 + 12; if ($t206 < 0 || $t206 + 4 > $__astroPHP_N) __oob($t206);
$t207 = ($l1 < (unpack('V', $__astroPHP_M, $t206)[1]));
if ($t207) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t208 = $l0 + 16; if ($t208 < 0 || $t208 + 4 > $__astroPHP_N) __oob($t208);
$t209 = $l2 + 4; $t210 = ((unpack('V', $__astroPHP_M, $t208)[1]) + $l1) & 0xFFFFFFFF; if ($t209 < 0 || $t209 + 4 > $__astroPHP_N) __oob($t209);
$__astroPHP_M[$t209] = chr($t210 & 255); $__astroPHP_M[$t209 + 1] = chr(($t210 >> 8) & 255); $__astroPHP_M[$t209 + 2] = chr(($t210 >> 16) & 255); $__astroPHP_M[$t209 + 3] = chr(($t210 >> 24) & 255);
return;
} while (false);
do {
$t211 = $l2; if ($t211 < 0 || $t211 + 4 > $__astroPHP_N) __oob($t211);
$l1 = unpack('V', $__astroPHP_M, $t211)[1];
$t212 = ($l1 === 0);
if ($t212) { break 1; }
do {
$t213 = $l0 + 8; if ($t213 < 0 || $t213 + 4 > $__astroPHP_N) __oob($t213);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t213)[1])) & 0xFFFFFFFF;
$t214 = $l0 + 12; if ($t214 < 0 || $t214 + 4 > $__astroPHP_N) __oob($t214);
$t215 = ($l1 < (unpack('V', $__astroPHP_M, $t214)[1]));
if ($t215) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t216 = $l0 + 16; if ($t216 < 0 || $t216 + 4 > $__astroPHP_N) __oob($t216);
$t217 = $l2; $t218 = ((unpack('V', $__astroPHP_M, $t216)[1]) + $l1) & 0xFFFFFFFF; if ($t217 < 0 || $t217 + 4 > $__astroPHP_N) __oob($t217);
$__astroPHP_M[$t217] = chr($t218 & 255); $__astroPHP_M[$t217 + 1] = chr(($t218 >> 8) & 255); $__astroPHP_M[$t217 + 2] = chr(($t218 >> 16) & 255); $__astroPHP_M[$t217 + 3] = chr(($t218 >> 24) & 255);
} while (false);
C1031::f1031($l0, ($l2 + 8) & 0xFFFFFFFF);
$t219 = $l2 + 4; if ($t219 < 0 || $t219 + 4 > $__astroPHP_N) __oob($t219);
$l1 = unpack('V', $__astroPHP_M, $t219)[1];
$t220 = ($l1 === 0);
if ($t220) { break 24; }
do {
$t221 = $l0 + 8; if ($t221 < 0 || $t221 + 4 > $__astroPHP_N) __oob($t221);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t221)[1])) & 0xFFFFFFFF;
$t222 = $l0 + 12; if ($t222 < 0 || $t222 + 4 > $__astroPHP_N) __oob($t222);
$t223 = ($l1 < (unpack('V', $__astroPHP_M, $t222)[1]));
if ($t223) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t224 = $l0 + 16; if ($t224 < 0 || $t224 + 4 > $__astroPHP_N) __oob($t224);
$t225 = $l2 + 4; $t226 = ((unpack('V', $__astroPHP_M, $t224)[1]) + $l1) & 0xFFFFFFFF; if ($t225 < 0 || $t225 + 4 > $__astroPHP_N) __oob($t225);
$__astroPHP_M[$t225] = chr($t226 & 255); $__astroPHP_M[$t225 + 1] = chr(($t226 >> 8) & 255); $__astroPHP_M[$t225 + 2] = chr(($t226 >> 16) & 255); $__astroPHP_M[$t225 + 3] = chr(($t226 >> 24) & 255);
return;
} while (false);
do {
$t227 = $l2; if ($t227 < 0 || $t227 + 4 > $__astroPHP_N) __oob($t227);
$l1 = unpack('V', $__astroPHP_M, $t227)[1];
$t228 = ($l1 === 0);
if ($t228) { break 1; }
do {
$t229 = $l0 + 8; if ($t229 < 0 || $t229 + 4 > $__astroPHP_N) __oob($t229);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t229)[1])) & 0xFFFFFFFF;
$t230 = $l0 + 12; if ($t230 < 0 || $t230 + 4 > $__astroPHP_N) __oob($t230);
$t231 = ($l1 < (unpack('V', $__astroPHP_M, $t230)[1]));
if ($t231) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t232 = $l0 + 16; if ($t232 < 0 || $t232 + 4 > $__astroPHP_N) __oob($t232);
$t233 = $l2; $t234 = ((unpack('V', $__astroPHP_M, $t232)[1]) + $l1) & 0xFFFFFFFF; if ($t233 < 0 || $t233 + 4 > $__astroPHP_N) __oob($t233);
$__astroPHP_M[$t233] = chr($t234 & 255); $__astroPHP_M[$t233 + 1] = chr(($t234 >> 8) & 255); $__astroPHP_M[$t233 + 2] = chr(($t234 >> 16) & 255); $__astroPHP_M[$t233 + 3] = chr(($t234 >> 24) & 255);
} while (false);
C1031::f1031($l0, ($l2 + 8) & 0xFFFFFFFF);
C1031::f1031($l0, ($l2 + 16) & 0xFFFFFFFF);
C1031::f1031($l0, ($l2 + 24) & 0xFFFFFFFF);
C1031::f1031($l0, ($l2 + 32) & 0xFFFFFFFF);
$t235 = $l2 + 4; if ($t235 < 0 || $t235 + 4 > $__astroPHP_N) __oob($t235);
$l1 = unpack('V', $__astroPHP_M, $t235)[1];
$t236 = ($l1 === 0);
if ($t236) { break 23; }
do {
$t237 = $l0 + 8; if ($t237 < 0 || $t237 + 4 > $__astroPHP_N) __oob($t237);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t237)[1])) & 0xFFFFFFFF;
$t238 = $l0 + 12; if ($t238 < 0 || $t238 + 4 > $__astroPHP_N) __oob($t238);
$t239 = ($l1 < (unpack('V', $__astroPHP_M, $t238)[1]));
if ($t239) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t240 = $l0 + 16; if ($t240 < 0 || $t240 + 4 > $__astroPHP_N) __oob($t240);
$t241 = $l2 + 4; $t242 = ((unpack('V', $__astroPHP_M, $t240)[1]) + $l1) & 0xFFFFFFFF; if ($t241 < 0 || $t241 + 4 > $__astroPHP_N) __oob($t241);
$__astroPHP_M[$t241] = chr($t242 & 255); $__astroPHP_M[$t241 + 1] = chr(($t242 >> 8) & 255); $__astroPHP_M[$t241 + 2] = chr(($t242 >> 16) & 255); $__astroPHP_M[$t241 + 3] = chr(($t242 >> 24) & 255);
return;
} while (false);
do {
$t243 = $l2; if ($t243 < 0 || $t243 + 4 > $__astroPHP_N) __oob($t243);
$l1 = unpack('V', $__astroPHP_M, $t243)[1];
$t244 = ($l1 === 0);
if ($t244) { break 1; }
do {
$t245 = $l0 + 8; if ($t245 < 0 || $t245 + 4 > $__astroPHP_N) __oob($t245);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t245)[1])) & 0xFFFFFFFF;
$t246 = $l0 + 12; if ($t246 < 0 || $t246 + 4 > $__astroPHP_N) __oob($t246);
$t247 = ($l1 < (unpack('V', $__astroPHP_M, $t246)[1]));
if ($t247) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t248 = $l0 + 16; if ($t248 < 0 || $t248 + 4 > $__astroPHP_N) __oob($t248);
$t249 = $l2; $t250 = ((unpack('V', $__astroPHP_M, $t248)[1]) + $l1) & 0xFFFFFFFF; if ($t249 < 0 || $t249 + 4 > $__astroPHP_N) __oob($t249);
$__astroPHP_M[$t249] = chr($t250 & 255); $__astroPHP_M[$t249 + 1] = chr(($t250 >> 8) & 255); $__astroPHP_M[$t249 + 2] = chr(($t250 >> 16) & 255); $__astroPHP_M[$t249 + 3] = chr(($t250 >> 24) & 255);
} while (false);
do {
$t251 = $l2 + 8; if ($t251 < 0 || $t251 + 4 > $__astroPHP_N) __oob($t251);
$l1 = unpack('V', $__astroPHP_M, $t251)[1];
$t252 = ($l1 === 0);
if ($t252) { break 1; }
C1037::f1037($l0, $l1);
} while (false);
$t253 = $l2 + 12; if ($t253 < 0 || $t253 + 4 > $__astroPHP_N) __oob($t253);
C1038::f1038($l0, unpack('V', $__astroPHP_M, $t253)[1]);
do {
$t254 = $l2 + 16; if ($t254 < 0 || $t254 + 4 > $__astroPHP_N) __oob($t254);
$l1 = unpack('V', $__astroPHP_M, $t254)[1];
$t255 = $l1; if ($t255 < 0 || $t255 + 4 > $__astroPHP_N) __oob($t255);
$l3 = unpack('V', $__astroPHP_M, $t255)[1];
$t256 = ($l3 === 0);
if ($t256) { break 1; }
do {
$t257 = $l0 + 8; if ($t257 < 0 || $t257 + 4 > $__astroPHP_N) __oob($t257);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t257)[1])) & 0xFFFFFFFF;
$t258 = $l0 + 12; if ($t258 < 0 || $t258 + 4 > $__astroPHP_N) __oob($t258);
$t259 = ($l3 < (unpack('V', $__astroPHP_M, $t258)[1]));
if ($t259) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t260 = $l0 + 16; if ($t260 < 0 || $t260 + 4 > $__astroPHP_N) __oob($t260);
$t261 = $l1; $t262 = ((unpack('V', $__astroPHP_M, $t260)[1]) + $l3) & 0xFFFFFFFF; if ($t261 < 0 || $t261 + 4 > $__astroPHP_N) __oob($t261);
$__astroPHP_M[$t261] = chr($t262 & 255); $__astroPHP_M[$t261 + 1] = chr(($t262 >> 8) & 255); $__astroPHP_M[$t261 + 2] = chr(($t262 >> 16) & 255); $__astroPHP_M[$t261 + 3] = chr(($t262 >> 24) & 255);
} while (false);
C1031::f1031($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t263 = $l1 + 4; if ($t263 < 0 || $t263 + 4 > $__astroPHP_N) __oob($t263);
$l3 = unpack('V', $__astroPHP_M, $t263)[1];
$t264 = ($l3 === 0);
if ($t264) { break 1; }
do {
$t265 = $l0 + 8; if ($t265 < 0 || $t265 + 4 > $__astroPHP_N) __oob($t265);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t265)[1])) & 0xFFFFFFFF;
$t266 = $l0 + 12; if ($t266 < 0 || $t266 + 4 > $__astroPHP_N) __oob($t266);
$t267 = ($l3 < (unpack('V', $__astroPHP_M, $t266)[1]));
if ($t267) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t268 = $l0 + 16; if ($t268 < 0 || $t268 + 4 > $__astroPHP_N) __oob($t268);
$t269 = $l1 + 4; $t270 = ((unpack('V', $__astroPHP_M, $t268)[1]) + $l3) & 0xFFFFFFFF; if ($t269 < 0 || $t269 + 4 > $__astroPHP_N) __oob($t269);
$__astroPHP_M[$t269] = chr($t270 & 255); $__astroPHP_M[$t269 + 1] = chr(($t270 >> 8) & 255); $__astroPHP_M[$t269 + 2] = chr(($t270 >> 16) & 255); $__astroPHP_M[$t269 + 3] = chr(($t270 >> 24) & 255);
} while (false);
$t271 = $l2 + 4; if ($t271 < 0 || $t271 + 4 > $__astroPHP_N) __oob($t271);
$l1 = unpack('V', $__astroPHP_M, $t271)[1];
$t272 = ($l1 === 0);
if ($t272) { break 22; }
do {
$t273 = $l0 + 8; if ($t273 < 0 || $t273 + 4 > $__astroPHP_N) __oob($t273);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t273)[1])) & 0xFFFFFFFF;
$t274 = $l0 + 12; if ($t274 < 0 || $t274 + 4 > $__astroPHP_N) __oob($t274);
$t275 = ($l1 < (unpack('V', $__astroPHP_M, $t274)[1]));
if ($t275) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t276 = $l0 + 16; if ($t276 < 0 || $t276 + 4 > $__astroPHP_N) __oob($t276);
$t277 = $l2 + 4; $t278 = ((unpack('V', $__astroPHP_M, $t276)[1]) + $l1) & 0xFFFFFFFF; if ($t277 < 0 || $t277 + 4 > $__astroPHP_N) __oob($t277);
$__astroPHP_M[$t277] = chr($t278 & 255); $__astroPHP_M[$t277 + 1] = chr(($t278 >> 8) & 255); $__astroPHP_M[$t277 + 2] = chr(($t278 >> 16) & 255); $__astroPHP_M[$t277 + 3] = chr(($t278 >> 24) & 255);
return;
} while (false);
do {
$t279 = $l2; if ($t279 < 0 || $t279 + 4 > $__astroPHP_N) __oob($t279);
$l1 = unpack('V', $__astroPHP_M, $t279)[1];
$t280 = ($l1 === 0);
if ($t280) { break 1; }
do {
$t281 = $l0 + 8; if ($t281 < 0 || $t281 + 4 > $__astroPHP_N) __oob($t281);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t281)[1])) & 0xFFFFFFFF;
$t282 = $l0 + 12; if ($t282 < 0 || $t282 + 4 > $__astroPHP_N) __oob($t282);
$t283 = ($l1 < (unpack('V', $__astroPHP_M, $t282)[1]));
if ($t283) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t284 = $l0 + 16; if ($t284 < 0 || $t284 + 4 > $__astroPHP_N) __oob($t284);
$t285 = $l2; $t286 = ((unpack('V', $__astroPHP_M, $t284)[1]) + $l1) & 0xFFFFFFFF; if ($t285 < 0 || $t285 + 4 > $__astroPHP_N) __oob($t285);
$__astroPHP_M[$t285] = chr($t286 & 255); $__astroPHP_M[$t285 + 1] = chr(($t286 >> 8) & 255); $__astroPHP_M[$t285 + 2] = chr(($t286 >> 16) & 255); $__astroPHP_M[$t285 + 3] = chr(($t286 >> 24) & 255);
} while (false);
C1039::f1039($l0, $l2);
$t287 = $l2 + 4; if ($t287 < 0 || $t287 + 4 > $__astroPHP_N) __oob($t287);
$l1 = unpack('V', $__astroPHP_M, $t287)[1];
$t288 = ($l1 === 0);
if ($t288) { break 21; }
do {
$t289 = $l0 + 8; if ($t289 < 0 || $t289 + 4 > $__astroPHP_N) __oob($t289);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t289)[1])) & 0xFFFFFFFF;
$t290 = $l0 + 12; if ($t290 < 0 || $t290 + 4 > $__astroPHP_N) __oob($t290);
$t291 = ($l1 < (unpack('V', $__astroPHP_M, $t290)[1]));
if ($t291) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t292 = $l0 + 16; if ($t292 < 0 || $t292 + 4 > $__astroPHP_N) __oob($t292);
$t293 = $l2 + 4; $t294 = ((unpack('V', $__astroPHP_M, $t292)[1]) + $l1) & 0xFFFFFFFF; if ($t293 < 0 || $t293 + 4 > $__astroPHP_N) __oob($t293);
$__astroPHP_M[$t293] = chr($t294 & 255); $__astroPHP_M[$t293 + 1] = chr(($t294 >> 8) & 255); $__astroPHP_M[$t293 + 2] = chr(($t294 >> 16) & 255); $__astroPHP_M[$t293 + 3] = chr(($t294 >> 24) & 255);
return;
} while (false);
do {
$t295 = $l2; if ($t295 < 0 || $t295 + 4 > $__astroPHP_N) __oob($t295);
$l1 = unpack('V', $__astroPHP_M, $t295)[1];
$t296 = ($l1 === 0);
if ($t296) { break 1; }
do {
$t297 = $l0 + 8; if ($t297 < 0 || $t297 + 4 > $__astroPHP_N) __oob($t297);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t297)[1])) & 0xFFFFFFFF;
$t298 = $l0 + 12; if ($t298 < 0 || $t298 + 4 > $__astroPHP_N) __oob($t298);
$t299 = ($l1 < (unpack('V', $__astroPHP_M, $t298)[1]));
if ($t299) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t300 = $l0 + 16; if ($t300 < 0 || $t300 + 4 > $__astroPHP_N) __oob($t300);
$t301 = $l2; $t302 = ((unpack('V', $__astroPHP_M, $t300)[1]) + $l1) & 0xFFFFFFFF; if ($t301 < 0 || $t301 + 4 > $__astroPHP_N) __oob($t301);
$__astroPHP_M[$t301] = chr($t302 & 255); $__astroPHP_M[$t301 + 1] = chr(($t302 >> 8) & 255); $__astroPHP_M[$t301 + 2] = chr(($t302 >> 16) & 255); $__astroPHP_M[$t301 + 3] = chr(($t302 >> 24) & 255);
} while (false);
C1040::f1040($l0, $l2);
$t303 = $l2 + 4; if ($t303 < 0 || $t303 + 4 > $__astroPHP_N) __oob($t303);
$l1 = unpack('V', $__astroPHP_M, $t303)[1];
$t304 = ($l1 === 0);
if ($t304) { break 20; }
do {
$t305 = $l0 + 8; if ($t305 < 0 || $t305 + 4 > $__astroPHP_N) __oob($t305);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t305)[1])) & 0xFFFFFFFF;
$t306 = $l0 + 12; if ($t306 < 0 || $t306 + 4 > $__astroPHP_N) __oob($t306);
$t307 = ($l1 < (unpack('V', $__astroPHP_M, $t306)[1]));
if ($t307) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t308 = $l0 + 16; if ($t308 < 0 || $t308 + 4 > $__astroPHP_N) __oob($t308);
$t309 = $l2 + 4; $t310 = ((unpack('V', $__astroPHP_M, $t308)[1]) + $l1) & 0xFFFFFFFF; if ($t309 < 0 || $t309 + 4 > $__astroPHP_N) __oob($t309);
$__astroPHP_M[$t309] = chr($t310 & 255); $__astroPHP_M[$t309 + 1] = chr(($t310 >> 8) & 255); $__astroPHP_M[$t309 + 2] = chr(($t310 >> 16) & 255); $__astroPHP_M[$t309 + 3] = chr(($t310 >> 24) & 255);
return;
} while (false);
do {
$t311 = $l2; if ($t311 < 0 || $t311 + 4 > $__astroPHP_N) __oob($t311);
$l1 = unpack('V', $__astroPHP_M, $t311)[1];
$t312 = ($l1 === 0);
if ($t312) { break 1; }
do {
$t313 = $l0 + 8; if ($t313 < 0 || $t313 + 4 > $__astroPHP_N) __oob($t313);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t313)[1])) & 0xFFFFFFFF;
$t314 = $l0 + 12; if ($t314 < 0 || $t314 + 4 > $__astroPHP_N) __oob($t314);
$t315 = ($l1 < (unpack('V', $__astroPHP_M, $t314)[1]));
if ($t315) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t316 = $l0 + 16; if ($t316 < 0 || $t316 + 4 > $__astroPHP_N) __oob($t316);
$t317 = $l2; $t318 = ((unpack('V', $__astroPHP_M, $t316)[1]) + $l1) & 0xFFFFFFFF; if ($t317 < 0 || $t317 + 4 > $__astroPHP_N) __oob($t317);
$__astroPHP_M[$t317] = chr($t318 & 255); $__astroPHP_M[$t317 + 1] = chr(($t318 >> 8) & 255); $__astroPHP_M[$t317 + 2] = chr(($t318 >> 16) & 255); $__astroPHP_M[$t317 + 3] = chr(($t318 >> 24) & 255);
} while (false);
C1031::f1031($l0, ($l2 + 8) & 0xFFFFFFFF);
C1031::f1031($l0, ($l2 + 16) & 0xFFFFFFFF);
$t319 = $l2 + 4; if ($t319 < 0 || $t319 + 4 > $__astroPHP_N) __oob($t319);
$l1 = unpack('V', $__astroPHP_M, $t319)[1];
$t320 = ($l1 === 0);
if ($t320) { break 19; }
do {
$t321 = $l0 + 8; if ($t321 < 0 || $t321 + 4 > $__astroPHP_N) __oob($t321);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t321)[1])) & 0xFFFFFFFF;
$t322 = $l0 + 12; if ($t322 < 0 || $t322 + 4 > $__astroPHP_N) __oob($t322);
$t323 = ($l1 < (unpack('V', $__astroPHP_M, $t322)[1]));
if ($t323) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t324 = $l0 + 16; if ($t324 < 0 || $t324 + 4 > $__astroPHP_N) __oob($t324);
$t325 = $l2 + 4; $t326 = ((unpack('V', $__astroPHP_M, $t324)[1]) + $l1) & 0xFFFFFFFF; if ($t325 < 0 || $t325 + 4 > $__astroPHP_N) __oob($t325);
$__astroPHP_M[$t325] = chr($t326 & 255); $__astroPHP_M[$t325 + 1] = chr(($t326 >> 8) & 255); $__astroPHP_M[$t325 + 2] = chr(($t326 >> 16) & 255); $__astroPHP_M[$t325 + 3] = chr(($t326 >> 24) & 255);
return;
} while (false);
do {
$t327 = $l2; if ($t327 < 0 || $t327 + 4 > $__astroPHP_N) __oob($t327);
$l1 = unpack('V', $__astroPHP_M, $t327)[1];
$t328 = ($l1 === 0);
if ($t328) { break 1; }
do {
$t329 = $l0 + 8; if ($t329 < 0 || $t329 + 4 > $__astroPHP_N) __oob($t329);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t329)[1])) & 0xFFFFFFFF;
$t330 = $l0 + 12; if ($t330 < 0 || $t330 + 4 > $__astroPHP_N) __oob($t330);
$t331 = ($l1 < (unpack('V', $__astroPHP_M, $t330)[1]));
if ($t331) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t332 = $l0 + 16; if ($t332 < 0 || $t332 + 4 > $__astroPHP_N) __oob($t332);
$t333 = $l2; $t334 = ((unpack('V', $__astroPHP_M, $t332)[1]) + $l1) & 0xFFFFFFFF; if ($t333 < 0 || $t333 + 4 > $__astroPHP_N) __oob($t333);
$__astroPHP_M[$t333] = chr($t334 & 255); $__astroPHP_M[$t333 + 1] = chr(($t334 >> 8) & 255); $__astroPHP_M[$t333 + 2] = chr(($t334 >> 16) & 255); $__astroPHP_M[$t333 + 3] = chr(($t334 >> 24) & 255);
} while (false);
$t335 = $l2 + 8; if ($t335 < 0 || $t335 + 4 > $__astroPHP_N) __oob($t335);
C1041::f1041($l0, unpack('V', $__astroPHP_M, $t335)[1]);
$t336 = $l2 + 4; if ($t336 < 0 || $t336 + 4 > $__astroPHP_N) __oob($t336);
$l1 = unpack('V', $__astroPHP_M, $t336)[1];
$t337 = ($l1 === 0);
if ($t337) { break 18; }
do {
$t338 = $l0 + 8; if ($t338 < 0 || $t338 + 4 > $__astroPHP_N) __oob($t338);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t338)[1])) & 0xFFFFFFFF;
$t339 = $l0 + 12; if ($t339 < 0 || $t339 + 4 > $__astroPHP_N) __oob($t339);
$t340 = ($l1 < (unpack('V', $__astroPHP_M, $t339)[1]));
if ($t340) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t341 = $l0 + 16; if ($t341 < 0 || $t341 + 4 > $__astroPHP_N) __oob($t341);
$t342 = $l2 + 4; $t343 = ((unpack('V', $__astroPHP_M, $t341)[1]) + $l1) & 0xFFFFFFFF; if ($t342 < 0 || $t342 + 4 > $__astroPHP_N) __oob($t342);
$__astroPHP_M[$t342] = chr($t343 & 255); $__astroPHP_M[$t342 + 1] = chr(($t343 >> 8) & 255); $__astroPHP_M[$t342 + 2] = chr(($t343 >> 16) & 255); $__astroPHP_M[$t342 + 3] = chr(($t343 >> 24) & 255);
return;
} while (false);
do {
$t344 = $l2; if ($t344 < 0 || $t344 + 4 > $__astroPHP_N) __oob($t344);
$l1 = unpack('V', $__astroPHP_M, $t344)[1];
$t345 = ($l1 === 0);
if ($t345) { break 1; }
do {
$t346 = $l0 + 8; if ($t346 < 0 || $t346 + 4 > $__astroPHP_N) __oob($t346);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t346)[1])) & 0xFFFFFFFF;
$t347 = $l0 + 12; if ($t347 < 0 || $t347 + 4 > $__astroPHP_N) __oob($t347);
$t348 = ($l1 < (unpack('V', $__astroPHP_M, $t347)[1]));
if ($t348) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t349 = $l0 + 16; if ($t349 < 0 || $t349 + 4 > $__astroPHP_N) __oob($t349);
$t350 = $l2; $t351 = ((unpack('V', $__astroPHP_M, $t349)[1]) + $l1) & 0xFFFFFFFF; if ($t350 < 0 || $t350 + 4 > $__astroPHP_N) __oob($t350);
$__astroPHP_M[$t350] = chr($t351 & 255); $__astroPHP_M[$t350 + 1] = chr(($t351 >> 8) & 255); $__astroPHP_M[$t350 + 2] = chr(($t351 >> 16) & 255); $__astroPHP_M[$t350 + 3] = chr(($t351 >> 24) & 255);
} while (false);
do {
$t352 = $l2 + 12; if ($t352 < 0 || $t352 + 4 > $__astroPHP_N) __oob($t352);
$l1 = unpack('V', $__astroPHP_M, $t352)[1];
$t353 = ($l1 === 0);
if ($t353) { break 1; }
$l1 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t354 = $l2 + 8; if ($t354 < 0 || $t354 + 4 > $__astroPHP_N) __oob($t354);
$l3 = unpack('V', $__astroPHP_M, $t354)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C1031::f1031($l0, $l3);
$l4 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l1 = $l4;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$t355 = $l4;
if ($t355) { continue 1; }
break;
}
} while (false);
$t356 = $l2 + 4; if ($t356 < 0 || $t356 + 4 > $__astroPHP_N) __oob($t356);
$l1 = unpack('V', $__astroPHP_M, $t356)[1];
$t357 = ($l1 === 0);
if ($t357) { break 17; }
do {
$t358 = $l0 + 8; if ($t358 < 0 || $t358 + 4 > $__astroPHP_N) __oob($t358);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t358)[1])) & 0xFFFFFFFF;
$t359 = $l0 + 12; if ($t359 < 0 || $t359 + 4 > $__astroPHP_N) __oob($t359);
$t360 = ($l1 < (unpack('V', $__astroPHP_M, $t359)[1]));
if ($t360) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t361 = $l0 + 16; if ($t361 < 0 || $t361 + 4 > $__astroPHP_N) __oob($t361);
$t362 = $l2 + 4; $t363 = ((unpack('V', $__astroPHP_M, $t361)[1]) + $l1) & 0xFFFFFFFF; if ($t362 < 0 || $t362 + 4 > $__astroPHP_N) __oob($t362);
$__astroPHP_M[$t362] = chr($t363 & 255); $__astroPHP_M[$t362 + 1] = chr(($t363 >> 8) & 255); $__astroPHP_M[$t362 + 2] = chr(($t363 >> 16) & 255); $__astroPHP_M[$t362 + 3] = chr(($t363 >> 24) & 255);
return;
} while (false);
do {
$t364 = $l2; if ($t364 < 0 || $t364 + 4 > $__astroPHP_N) __oob($t364);
$l1 = unpack('V', $__astroPHP_M, $t364)[1];
$t365 = ($l1 === 0);
if ($t365) { break 1; }
do {
$t366 = $l0 + 8; if ($t366 < 0 || $t366 + 4 > $__astroPHP_N) __oob($t366);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t366)[1])) & 0xFFFFFFFF;
$t367 = $l0 + 12; if ($t367 < 0 || $t367 + 4 > $__astroPHP_N) __oob($t367);
$t368 = ($l1 < (unpack('V', $__astroPHP_M, $t367)[1]));
if ($t368) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t369 = $l0 + 16; if ($t369 < 0 || $t369 + 4 > $__astroPHP_N) __oob($t369);
$t370 = $l2; $t371 = ((unpack('V', $__astroPHP_M, $t369)[1]) + $l1) & 0xFFFFFFFF; if ($t370 < 0 || $t370 + 4 > $__astroPHP_N) __oob($t370);
$__astroPHP_M[$t370] = chr($t371 & 255); $__astroPHP_M[$t370 + 1] = chr(($t371 >> 8) & 255); $__astroPHP_M[$t370 + 2] = chr(($t371 >> 16) & 255); $__astroPHP_M[$t370 + 3] = chr(($t371 >> 24) & 255);
} while (false);
C1042::f1042($l0, ($l2 + 8) & 0xFFFFFFFF);
$t372 = $l2 + 4; if ($t372 < 0 || $t372 + 4 > $__astroPHP_N) __oob($t372);
$l1 = unpack('V', $__astroPHP_M, $t372)[1];
$t373 = ($l1 === 0);
if ($t373) { break 16; }
do {
$t374 = $l0 + 8; if ($t374 < 0 || $t374 + 4 > $__astroPHP_N) __oob($t374);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t374)[1])) & 0xFFFFFFFF;
$t375 = $l0 + 12; if ($t375 < 0 || $t375 + 4 > $__astroPHP_N) __oob($t375);
$t376 = ($l1 < (unpack('V', $__astroPHP_M, $t375)[1]));
if ($t376) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t377 = $l0 + 16; if ($t377 < 0 || $t377 + 4 > $__astroPHP_N) __oob($t377);
$t378 = $l2 + 4; $t379 = ((unpack('V', $__astroPHP_M, $t377)[1]) + $l1) & 0xFFFFFFFF; if ($t378 < 0 || $t378 + 4 > $__astroPHP_N) __oob($t378);
$__astroPHP_M[$t378] = chr($t379 & 255); $__astroPHP_M[$t378 + 1] = chr(($t379 >> 8) & 255); $__astroPHP_M[$t378 + 2] = chr(($t379 >> 16) & 255); $__astroPHP_M[$t378 + 3] = chr(($t379 >> 24) & 255);
return;
} while (false);
do {
$t380 = $l2; if ($t380 < 0 || $t380 + 4 > $__astroPHP_N) __oob($t380);
$l1 = unpack('V', $__astroPHP_M, $t380)[1];
$t381 = ($l1 === 0);
if ($t381) { break 1; }
do {
$t382 = $l0 + 8; if ($t382 < 0 || $t382 + 4 > $__astroPHP_N) __oob($t382);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t382)[1])) & 0xFFFFFFFF;
$t383 = $l0 + 12; if ($t383 < 0 || $t383 + 4 > $__astroPHP_N) __oob($t383);
$t384 = ($l1 < (unpack('V', $__astroPHP_M, $t383)[1]));
if ($t384) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t385 = $l0 + 16; if ($t385 < 0 || $t385 + 4 > $__astroPHP_N) __oob($t385);
$t386 = $l2; $t387 = ((unpack('V', $__astroPHP_M, $t385)[1]) + $l1) & 0xFFFFFFFF; if ($t386 < 0 || $t386 + 4 > $__astroPHP_N) __oob($t386);
$__astroPHP_M[$t386] = chr($t387 & 255); $__astroPHP_M[$t386 + 1] = chr(($t387 >> 8) & 255); $__astroPHP_M[$t386 + 2] = chr(($t387 >> 16) & 255); $__astroPHP_M[$t386 + 3] = chr(($t387 >> 24) & 255);
} while (false);
do {
$t388 = $l2 + 8; if ($t388 < 0 || $t388 + 4 > $__astroPHP_N) __oob($t388);
$l1 = unpack('V', $__astroPHP_M, $t388)[1];
$t389 = ($l1 === 0);
if ($t389) { break 1; }
do {
$t390 = $l0 + 8; if ($t390 < 0 || $t390 + 4 > $__astroPHP_N) __oob($t390);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t390)[1])) & 0xFFFFFFFF;
$t391 = $l0 + 12; if ($t391 < 0 || $t391 + 4 > $__astroPHP_N) __oob($t391);
$t392 = ($l1 < (unpack('V', $__astroPHP_M, $t391)[1]));
if ($t392) { break 1; }
C1028::f1028($l0, ($l2 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$t393 = $l0 + 16; if ($t393 < 0 || $t393 + 4 > $__astroPHP_N) __oob($t393);
$t394 = $l2 + 8; $t395 = ((unpack('V', $__astroPHP_M, $t393)[1]) + $l1) & 0xFFFFFFFF; if ($t394 < 0 || $t394 + 4 > $__astroPHP_N) __oob($t394);
$__astroPHP_M[$t394] = chr($t395 & 255); $__astroPHP_M[$t394 + 1] = chr(($t395 >> 8) & 255); $__astroPHP_M[$t394 + 2] = chr(($t395 >> 16) & 255); $__astroPHP_M[$t394 + 3] = chr(($t395 >> 24) & 255);
} while (false);
do {
$t396 = $l2 + 12; if ($t396 < 0 || $t396 + 4 > $__astroPHP_N) __oob($t396);
$l1 = unpack('V', $__astroPHP_M, $t396)[1];
$t397 = ($l1 === 0);
if ($t397) { break 1; }
do {
$t398 = $l0 + 8; if ($t398 < 0 || $t398 + 4 > $__astroPHP_N) __oob($t398);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t398)[1])) & 0xFFFFFFFF;
$t399 = $l0 + 12; if ($t399 < 0 || $t399 + 4 > $__astroPHP_N) __oob($t399);
$t400 = ($l1 < (unpack('V', $__astroPHP_M, $t399)[1]));
if ($t400) { break 1; }
C1028::f1028($l0, ($l2 + 12) & 0xFFFFFFFF);
break 2;
} while (false);
$t401 = $l0 + 16; if ($t401 < 0 || $t401 + 4 > $__astroPHP_N) __oob($t401);
$t402 = $l2 + 12; $t403 = ((unpack('V', $__astroPHP_M, $t401)[1]) + $l1) & 0xFFFFFFFF; if ($t402 < 0 || $t402 + 4 > $__astroPHP_N) __oob($t402);
$__astroPHP_M[$t402] = chr($t403 & 255); $__astroPHP_M[$t402 + 1] = chr(($t403 >> 8) & 255); $__astroPHP_M[$t402 + 2] = chr(($t403 >> 16) & 255); $__astroPHP_M[$t402 + 3] = chr(($t403 >> 24) & 255);
} while (false);
C1031::f1031($l0, ($l2 + 36) & 0xFFFFFFFF);
do {
$t404 = $l2 + 44; if ($t404 < 0 || $t404 + 1 > $__astroPHP_N) __oob($t404);
$t405 = ((ord($__astroPHP_M[$t404])) === 255);
if ($t405) { break 1; }
C1031::f1031($l0, ($l2 + 44) & 0xFFFFFFFF);
} while (false);
do {
$t406 = $l2 + 52; if ($t406 < 0 || $t406 + 1 > $__astroPHP_N) __oob($t406);
$t407 = ((ord($__astroPHP_M[$t406])) === 255);
if ($t407) { break 1; }
C1031::f1031($l0, ($l2 + 52) & 0xFFFFFFFF);
} while (false);
$t408 = $l2 + 4; if ($t408 < 0 || $t408 + 4 > $__astroPHP_N) __oob($t408);
$l1 = unpack('V', $__astroPHP_M, $t408)[1];
$t409 = ($l1 === 0);
if ($t409) { break 15; }
do {
$t410 = $l0 + 8; if ($t410 < 0 || $t410 + 4 > $__astroPHP_N) __oob($t410);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t410)[1])) & 0xFFFFFFFF;
$t411 = $l0 + 12; if ($t411 < 0 || $t411 + 4 > $__astroPHP_N) __oob($t411);
$t412 = ($l1 < (unpack('V', $__astroPHP_M, $t411)[1]));
if ($t412) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t413 = $l0 + 16; if ($t413 < 0 || $t413 + 4 > $__astroPHP_N) __oob($t413);
$t414 = $l2 + 4; $t415 = ((unpack('V', $__astroPHP_M, $t413)[1]) + $l1) & 0xFFFFFFFF; if ($t414 < 0 || $t414 + 4 > $__astroPHP_N) __oob($t414);
$__astroPHP_M[$t414] = chr($t415 & 255); $__astroPHP_M[$t414 + 1] = chr(($t415 >> 8) & 255); $__astroPHP_M[$t414 + 2] = chr(($t415 >> 16) & 255); $__astroPHP_M[$t414 + 3] = chr(($t415 >> 24) & 255);
return;
} while (false);
do {
$t416 = $l2; if ($t416 < 0 || $t416 + 4 > $__astroPHP_N) __oob($t416);
$l1 = unpack('V', $__astroPHP_M, $t416)[1];
$t417 = ($l1 === 0);
if ($t417) { break 1; }
do {
$t418 = $l0 + 8; if ($t418 < 0 || $t418 + 4 > $__astroPHP_N) __oob($t418);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t418)[1])) & 0xFFFFFFFF;
$t419 = $l0 + 12; if ($t419 < 0 || $t419 + 4 > $__astroPHP_N) __oob($t419);
$t420 = ($l1 < (unpack('V', $__astroPHP_M, $t419)[1]));
if ($t420) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t421 = $l0 + 16; if ($t421 < 0 || $t421 + 4 > $__astroPHP_N) __oob($t421);
$t422 = $l2; $t423 = ((unpack('V', $__astroPHP_M, $t421)[1]) + $l1) & 0xFFFFFFFF; if ($t422 < 0 || $t422 + 4 > $__astroPHP_N) __oob($t422);
$__astroPHP_M[$t422] = chr($t423 & 255); $__astroPHP_M[$t422 + 1] = chr(($t423 >> 8) & 255); $__astroPHP_M[$t422 + 2] = chr(($t423 >> 16) & 255); $__astroPHP_M[$t422 + 3] = chr(($t423 >> 24) & 255);
} while (false);
do {
$t424 = $l2 + 8; if ($t424 < 0 || $t424 + 4 > $__astroPHP_N) __oob($t424);
$l1 = unpack('V', $__astroPHP_M, $t424)[1];
$t425 = ($l1 === 0);
if ($t425) { break 1; }
do {
$t426 = $l0 + 8; if ($t426 < 0 || $t426 + 4 > $__astroPHP_N) __oob($t426);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t426)[1])) & 0xFFFFFFFF;
$t427 = $l0 + 12; if ($t427 < 0 || $t427 + 4 > $__astroPHP_N) __oob($t427);
$t428 = ($l1 < (unpack('V', $__astroPHP_M, $t427)[1]));
if ($t428) { break 1; }
C1028::f1028($l0, ($l2 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
$t429 = $l0 + 16; if ($t429 < 0 || $t429 + 4 > $__astroPHP_N) __oob($t429);
$t430 = $l2 + 8; $t431 = ((unpack('V', $__astroPHP_M, $t429)[1]) + $l1) & 0xFFFFFFFF; if ($t430 < 0 || $t430 + 4 > $__astroPHP_N) __oob($t430);
$__astroPHP_M[$t430] = chr($t431 & 255); $__astroPHP_M[$t430 + 1] = chr(($t431 >> 8) & 255); $__astroPHP_M[$t430 + 2] = chr(($t431 >> 16) & 255); $__astroPHP_M[$t430 + 3] = chr(($t431 >> 24) & 255);
} while (false);
do {
$t432 = $l2 + 12; if ($t432 < 0 || $t432 + 4 > $__astroPHP_N) __oob($t432);
$l1 = unpack('V', $__astroPHP_M, $t432)[1];
$t433 = ($l1 === 0);
if ($t433) { break 1; }
do {
$t434 = $l0 + 8; if ($t434 < 0 || $t434 + 4 > $__astroPHP_N) __oob($t434);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t434)[1])) & 0xFFFFFFFF;
$t435 = $l0 + 12; if ($t435 < 0 || $t435 + 4 > $__astroPHP_N) __oob($t435);
$t436 = ($l1 < (unpack('V', $__astroPHP_M, $t435)[1]));
if ($t436) { break 1; }
C1028::f1028($l0, ($l2 + 12) & 0xFFFFFFFF);
break 2;
} while (false);
$t437 = $l0 + 16; if ($t437 < 0 || $t437 + 4 > $__astroPHP_N) __oob($t437);
$t438 = $l2 + 12; $t439 = ((unpack('V', $__astroPHP_M, $t437)[1]) + $l1) & 0xFFFFFFFF; if ($t438 < 0 || $t438 + 4 > $__astroPHP_N) __oob($t438);
$__astroPHP_M[$t438] = chr($t439 & 255); $__astroPHP_M[$t438 + 1] = chr(($t439 >> 8) & 255); $__astroPHP_M[$t438 + 2] = chr(($t439 >> 16) & 255); $__astroPHP_M[$t438 + 3] = chr(($t439 >> 24) & 255);
} while (false);
C1043::f1043($l0, ($l2 + 32) & 0xFFFFFFFF);
$t440 = $l2 + 4; if ($t440 < 0 || $t440 + 4 > $__astroPHP_N) __oob($t440);
$l1 = unpack('V', $__astroPHP_M, $t440)[1];
$t441 = ($l1 === 0);
if ($t441) { break 14; }
do {
$t442 = $l0 + 8; if ($t442 < 0 || $t442 + 4 > $__astroPHP_N) __oob($t442);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t442)[1])) & 0xFFFFFFFF;
$t443 = $l0 + 12; if ($t443 < 0 || $t443 + 4 > $__astroPHP_N) __oob($t443);
$t444 = ($l1 < (unpack('V', $__astroPHP_M, $t443)[1]));
if ($t444) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t445 = $l0 + 16; if ($t445 < 0 || $t445 + 4 > $__astroPHP_N) __oob($t445);
$t446 = $l2 + 4; $t447 = ((unpack('V', $__astroPHP_M, $t445)[1]) + $l1) & 0xFFFFFFFF; if ($t446 < 0 || $t446 + 4 > $__astroPHP_N) __oob($t446);
$__astroPHP_M[$t446] = chr($t447 & 255); $__astroPHP_M[$t446 + 1] = chr(($t447 >> 8) & 255); $__astroPHP_M[$t446 + 2] = chr(($t447 >> 16) & 255); $__astroPHP_M[$t446 + 3] = chr(($t447 >> 24) & 255);
return;
} while (false);
C1044::f1044($l0, $l2);
return;
} while (false);
do {
$t448 = $l2; if ($t448 < 0 || $t448 + 4 > $__astroPHP_N) __oob($t448);
$l1 = unpack('V', $__astroPHP_M, $t448)[1];
$t449 = ($l1 === 0);
if ($t449) { break 1; }
do {
$t450 = $l0 + 8; if ($t450 < 0 || $t450 + 4 > $__astroPHP_N) __oob($t450);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t450)[1])) & 0xFFFFFFFF;
$t451 = $l0 + 12; if ($t451 < 0 || $t451 + 4 > $__astroPHP_N) __oob($t451);
$t452 = ($l1 < (unpack('V', $__astroPHP_M, $t451)[1]));
if ($t452) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t453 = $l0 + 16; if ($t453 < 0 || $t453 + 4 > $__astroPHP_N) __oob($t453);
$t454 = $l2; $t455 = ((unpack('V', $__astroPHP_M, $t453)[1]) + $l1) & 0xFFFFFFFF; if ($t454 < 0 || $t454 + 4 > $__astroPHP_N) __oob($t454);
$__astroPHP_M[$t454] = chr($t455 & 255); $__astroPHP_M[$t454 + 1] = chr(($t455 >> 8) & 255); $__astroPHP_M[$t454 + 2] = chr(($t455 >> 16) & 255); $__astroPHP_M[$t454 + 3] = chr(($t455 >> 24) & 255);
} while (false);
$t456 = $l2 + 4; if ($t456 < 0 || $t456 + 4 > $__astroPHP_N) __oob($t456);
$l1 = unpack('V', $__astroPHP_M, $t456)[1];
$t457 = ($l1 === 0);
if ($t457) { break 12; }
do {
$t458 = $l0 + 8; if ($t458 < 0 || $t458 + 4 > $__astroPHP_N) __oob($t458);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t458)[1])) & 0xFFFFFFFF;
$t459 = $l0 + 12; if ($t459 < 0 || $t459 + 4 > $__astroPHP_N) __oob($t459);
$t460 = ($l1 < (unpack('V', $__astroPHP_M, $t459)[1]));
if ($t460) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t461 = $l0 + 16; if ($t461 < 0 || $t461 + 4 > $__astroPHP_N) __oob($t461);
$t462 = $l2 + 4; $t463 = ((unpack('V', $__astroPHP_M, $t461)[1]) + $l1) & 0xFFFFFFFF; if ($t462 < 0 || $t462 + 4 > $__astroPHP_N) __oob($t462);
$__astroPHP_M[$t462] = chr($t463 & 255); $__astroPHP_M[$t462 + 1] = chr(($t463 >> 8) & 255); $__astroPHP_M[$t462 + 2] = chr(($t463 >> 16) & 255); $__astroPHP_M[$t462 + 3] = chr(($t463 >> 24) & 255);
return;
} while (false);
do {
$t464 = $l2; if ($t464 < 0 || $t464 + 4 > $__astroPHP_N) __oob($t464);
$l1 = unpack('V', $__astroPHP_M, $t464)[1];
$t465 = ($l1 === 0);
if ($t465) { break 1; }
do {
$t466 = $l0 + 8; if ($t466 < 0 || $t466 + 4 > $__astroPHP_N) __oob($t466);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t466)[1])) & 0xFFFFFFFF;
$t467 = $l0 + 12; if ($t467 < 0 || $t467 + 4 > $__astroPHP_N) __oob($t467);
$t468 = ($l1 < (unpack('V', $__astroPHP_M, $t467)[1]));
if ($t468) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t469 = $l0 + 16; if ($t469 < 0 || $t469 + 4 > $__astroPHP_N) __oob($t469);
$t470 = $l2; $t471 = ((unpack('V', $__astroPHP_M, $t469)[1]) + $l1) & 0xFFFFFFFF; if ($t470 < 0 || $t470 + 4 > $__astroPHP_N) __oob($t470);
$__astroPHP_M[$t470] = chr($t471 & 255); $__astroPHP_M[$t470 + 1] = chr(($t471 >> 8) & 255); $__astroPHP_M[$t470 + 2] = chr(($t471 >> 16) & 255); $__astroPHP_M[$t470 + 3] = chr(($t471 >> 24) & 255);
} while (false);
do {
$t472 = $l2 + 12; if ($t472 < 0 || $t472 + 4 > $__astroPHP_N) __oob($t472);
$l1 = unpack('V', $__astroPHP_M, $t472)[1];
$t473 = ($l1 === 0);
if ($t473) { break 1; }
$l1 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t474 = $l2 + 8; if ($t474 < 0 || $t474 + 4 > $__astroPHP_N) __oob($t474);
$l3 = unpack('V', $__astroPHP_M, $t474)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C1043::f1043($l0, $l3);
$l4 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l1 = $l4;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$t475 = $l4;
if ($t475) { continue 1; }
break;
}
} while (false);
$t476 = $l2 + 4; if ($t476 < 0 || $t476 + 4 > $__astroPHP_N) __oob($t476);
$l1 = unpack('V', $__astroPHP_M, $t476)[1];
$t477 = ($l1 === 0);
if ($t477) { break 11; }
do {
$t478 = $l0 + 8; if ($t478 < 0 || $t478 + 4 > $__astroPHP_N) __oob($t478);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t478)[1])) & 0xFFFFFFFF;
$t479 = $l0 + 12; if ($t479 < 0 || $t479 + 4 > $__astroPHP_N) __oob($t479);
$t480 = ($l1 < (unpack('V', $__astroPHP_M, $t479)[1]));
if ($t480) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t481 = $l0 + 16; if ($t481 < 0 || $t481 + 4 > $__astroPHP_N) __oob($t481);
$t482 = $l2 + 4; $t483 = ((unpack('V', $__astroPHP_M, $t481)[1]) + $l1) & 0xFFFFFFFF; if ($t482 < 0 || $t482 + 4 > $__astroPHP_N) __oob($t482);
$__astroPHP_M[$t482] = chr($t483 & 255); $__astroPHP_M[$t482 + 1] = chr(($t483 >> 8) & 255); $__astroPHP_M[$t482 + 2] = chr(($t483 >> 16) & 255); $__astroPHP_M[$t482 + 3] = chr(($t483 >> 24) & 255);
return;
} while (false);
do {
$t484 = $l2; if ($t484 < 0 || $t484 + 4 > $__astroPHP_N) __oob($t484);
$l1 = unpack('V', $__astroPHP_M, $t484)[1];
$t485 = ($l1 === 0);
if ($t485) { break 1; }
do {
$t486 = $l0 + 8; if ($t486 < 0 || $t486 + 4 > $__astroPHP_N) __oob($t486);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t486)[1])) & 0xFFFFFFFF;
$t487 = $l0 + 12; if ($t487 < 0 || $t487 + 4 > $__astroPHP_N) __oob($t487);
$t488 = ($l1 < (unpack('V', $__astroPHP_M, $t487)[1]));
if ($t488) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t489 = $l0 + 16; if ($t489 < 0 || $t489 + 4 > $__astroPHP_N) __oob($t489);
$t490 = $l2; $t491 = ((unpack('V', $__astroPHP_M, $t489)[1]) + $l1) & 0xFFFFFFFF; if ($t490 < 0 || $t490 + 4 > $__astroPHP_N) __oob($t490);
$__astroPHP_M[$t490] = chr($t491 & 255); $__astroPHP_M[$t490 + 1] = chr(($t491 >> 8) & 255); $__astroPHP_M[$t490 + 2] = chr(($t491 >> 16) & 255); $__astroPHP_M[$t490 + 3] = chr(($t491 >> 24) & 255);
} while (false);
C1045::f1045($l0, ($l2 + 8) & 0xFFFFFFFF);
$t492 = $l2 + 4; if ($t492 < 0 || $t492 + 4 > $__astroPHP_N) __oob($t492);
$l1 = unpack('V', $__astroPHP_M, $t492)[1];
$t493 = ($l1 === 0);
if ($t493) { break 10; }
do {
$t494 = $l0 + 8; if ($t494 < 0 || $t494 + 4 > $__astroPHP_N) __oob($t494);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t494)[1])) & 0xFFFFFFFF;
$t495 = $l0 + 12; if ($t495 < 0 || $t495 + 4 > $__astroPHP_N) __oob($t495);
$t496 = ($l1 < (unpack('V', $__astroPHP_M, $t495)[1]));
if ($t496) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t497 = $l0 + 16; if ($t497 < 0 || $t497 + 4 > $__astroPHP_N) __oob($t497);
$t498 = $l2 + 4; $t499 = ((unpack('V', $__astroPHP_M, $t497)[1]) + $l1) & 0xFFFFFFFF; if ($t498 < 0 || $t498 + 4 > $__astroPHP_N) __oob($t498);
$__astroPHP_M[$t498] = chr($t499 & 255); $__astroPHP_M[$t498 + 1] = chr(($t499 >> 8) & 255); $__astroPHP_M[$t498 + 2] = chr(($t499 >> 16) & 255); $__astroPHP_M[$t498 + 3] = chr(($t499 >> 24) & 255);
return;
} while (false);
do {
$t500 = $l2; if ($t500 < 0 || $t500 + 4 > $__astroPHP_N) __oob($t500);
$l1 = unpack('V', $__astroPHP_M, $t500)[1];
$t501 = ($l1 === 0);
if ($t501) { break 1; }
do {
$t502 = $l0 + 8; if ($t502 < 0 || $t502 + 4 > $__astroPHP_N) __oob($t502);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t502)[1])) & 0xFFFFFFFF;
$t503 = $l0 + 12; if ($t503 < 0 || $t503 + 4 > $__astroPHP_N) __oob($t503);
$t504 = ($l1 < (unpack('V', $__astroPHP_M, $t503)[1]));
if ($t504) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t505 = $l0 + 16; if ($t505 < 0 || $t505 + 4 > $__astroPHP_N) __oob($t505);
$t506 = $l2; $t507 = ((unpack('V', $__astroPHP_M, $t505)[1]) + $l1) & 0xFFFFFFFF; if ($t506 < 0 || $t506 + 4 > $__astroPHP_N) __oob($t506);
$__astroPHP_M[$t506] = chr($t507 & 255); $__astroPHP_M[$t506 + 1] = chr(($t507 >> 8) & 255); $__astroPHP_M[$t506 + 2] = chr(($t507 >> 16) & 255); $__astroPHP_M[$t506 + 3] = chr(($t507 >> 24) & 255);
} while (false);
C1031::f1031($l0, ($l2 + 8) & 0xFFFFFFFF);
$t508 = $l2 + 4; if ($t508 < 0 || $t508 + 4 > $__astroPHP_N) __oob($t508);
$l1 = unpack('V', $__astroPHP_M, $t508)[1];
$t509 = ($l1 === 0);
if ($t509) { break 9; }
do {
$t510 = $l0 + 8; if ($t510 < 0 || $t510 + 4 > $__astroPHP_N) __oob($t510);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t510)[1])) & 0xFFFFFFFF;
$t511 = $l0 + 12; if ($t511 < 0 || $t511 + 4 > $__astroPHP_N) __oob($t511);
$t512 = ($l1 < (unpack('V', $__astroPHP_M, $t511)[1]));
if ($t512) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t513 = $l0 + 16; if ($t513 < 0 || $t513 + 4 > $__astroPHP_N) __oob($t513);
$t514 = $l2 + 4; $t515 = ((unpack('V', $__astroPHP_M, $t513)[1]) + $l1) & 0xFFFFFFFF; if ($t514 < 0 || $t514 + 4 > $__astroPHP_N) __oob($t514);
$__astroPHP_M[$t514] = chr($t515 & 255); $__astroPHP_M[$t514 + 1] = chr(($t515 >> 8) & 255); $__astroPHP_M[$t514 + 2] = chr(($t515 >> 16) & 255); $__astroPHP_M[$t514 + 3] = chr(($t515 >> 24) & 255);
return;
} while (false);
do {
$t516 = $l2; if ($t516 < 0 || $t516 + 4 > $__astroPHP_N) __oob($t516);
$l1 = unpack('V', $__astroPHP_M, $t516)[1];
$t517 = ($l1 === 0);
if ($t517) { break 1; }
do {
$t518 = $l0 + 8; if ($t518 < 0 || $t518 + 4 > $__astroPHP_N) __oob($t518);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t518)[1])) & 0xFFFFFFFF;
$t519 = $l0 + 12; if ($t519 < 0 || $t519 + 4 > $__astroPHP_N) __oob($t519);
$t520 = ($l1 < (unpack('V', $__astroPHP_M, $t519)[1]));
if ($t520) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t521 = $l0 + 16; if ($t521 < 0 || $t521 + 4 > $__astroPHP_N) __oob($t521);
$t522 = $l2; $t523 = ((unpack('V', $__astroPHP_M, $t521)[1]) + $l1) & 0xFFFFFFFF; if ($t522 < 0 || $t522 + 4 > $__astroPHP_N) __oob($t522);
$__astroPHP_M[$t522] = chr($t523 & 255); $__astroPHP_M[$t522 + 1] = chr(($t523 >> 8) & 255); $__astroPHP_M[$t522 + 2] = chr(($t523 >> 16) & 255); $__astroPHP_M[$t522 + 3] = chr(($t523 >> 24) & 255);
} while (false);
C1046::f1046($l0, $l2);
$t524 = $l2 + 4; if ($t524 < 0 || $t524 + 4 > $__astroPHP_N) __oob($t524);
$l1 = unpack('V', $__astroPHP_M, $t524)[1];
$t525 = ($l1 === 0);
if ($t525) { break 8; }
do {
$t526 = $l0 + 8; if ($t526 < 0 || $t526 + 4 > $__astroPHP_N) __oob($t526);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t526)[1])) & 0xFFFFFFFF;
$t527 = $l0 + 12; if ($t527 < 0 || $t527 + 4 > $__astroPHP_N) __oob($t527);
$t528 = ($l1 < (unpack('V', $__astroPHP_M, $t527)[1]));
if ($t528) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t529 = $l0 + 16; if ($t529 < 0 || $t529 + 4 > $__astroPHP_N) __oob($t529);
$t530 = $l2 + 4; $t531 = ((unpack('V', $__astroPHP_M, $t529)[1]) + $l1) & 0xFFFFFFFF; if ($t530 < 0 || $t530 + 4 > $__astroPHP_N) __oob($t530);
$__astroPHP_M[$t530] = chr($t531 & 255); $__astroPHP_M[$t530 + 1] = chr(($t531 >> 8) & 255); $__astroPHP_M[$t530 + 2] = chr(($t531 >> 16) & 255); $__astroPHP_M[$t530 + 3] = chr(($t531 >> 24) & 255);
return;
} while (false);
do {
$t532 = $l2; if ($t532 < 0 || $t532 + 4 > $__astroPHP_N) __oob($t532);
$l1 = unpack('V', $__astroPHP_M, $t532)[1];
$t533 = ($l1 === 0);
if ($t533) { break 1; }
do {
$t534 = $l0 + 8; if ($t534 < 0 || $t534 + 4 > $__astroPHP_N) __oob($t534);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t534)[1])) & 0xFFFFFFFF;
$t535 = $l0 + 12; if ($t535 < 0 || $t535 + 4 > $__astroPHP_N) __oob($t535);
$t536 = ($l1 < (unpack('V', $__astroPHP_M, $t535)[1]));
if ($t536) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t537 = $l0 + 16; if ($t537 < 0 || $t537 + 4 > $__astroPHP_N) __oob($t537);
$t538 = $l2; $t539 = ((unpack('V', $__astroPHP_M, $t537)[1]) + $l1) & 0xFFFFFFFF; if ($t538 < 0 || $t538 + 4 > $__astroPHP_N) __oob($t538);
$__astroPHP_M[$t538] = chr($t539 & 255); $__astroPHP_M[$t538 + 1] = chr(($t539 >> 8) & 255); $__astroPHP_M[$t538 + 2] = chr(($t539 >> 16) & 255); $__astroPHP_M[$t538 + 3] = chr(($t539 >> 24) & 255);
} while (false);
do {
do {
$t540 = $l2 + 8; if ($t540 < 0 || $t540 + 1 > $__astroPHP_N) __oob($t540);
$t541 = ((ord($__astroPHP_M[$t540])) !== 3);
if ($t541) { break 1; }
do {
$t542 = $l2 + 12; if ($t542 < 0 || $t542 + 4 > $__astroPHP_N) __oob($t542);
$l1 = unpack('V', $__astroPHP_M, $t542)[1];
$t543 = $l1; if ($t543 < 0 || $t543 + 4 > $__astroPHP_N) __oob($t543);
$l3 = unpack('V', $__astroPHP_M, $t543)[1];
$t544 = ($l3 === 0);
if ($t544) { break 1; }
do {
$t545 = $l0 + 8; if ($t545 < 0 || $t545 + 4 > $__astroPHP_N) __oob($t545);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t545)[1])) & 0xFFFFFFFF;
$t546 = $l0 + 12; if ($t546 < 0 || $t546 + 4 > $__astroPHP_N) __oob($t546);
$t547 = ($l3 < (unpack('V', $__astroPHP_M, $t546)[1]));
if ($t547) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t548 = $l0 + 16; if ($t548 < 0 || $t548 + 4 > $__astroPHP_N) __oob($t548);
$t549 = $l1; $t550 = ((unpack('V', $__astroPHP_M, $t548)[1]) + $l3) & 0xFFFFFFFF; if ($t549 < 0 || $t549 + 4 > $__astroPHP_N) __oob($t549);
$__astroPHP_M[$t549] = chr($t550 & 255); $__astroPHP_M[$t549 + 1] = chr(($t550 >> 8) & 255); $__astroPHP_M[$t549 + 2] = chr(($t550 >> 16) & 255); $__astroPHP_M[$t549 + 3] = chr(($t550 >> 24) & 255);
} while (false);
C1040::f1040($l0, $l1);
$t551 = $l1 + 4; if ($t551 < 0 || $t551 + 4 > $__astroPHP_N) __oob($t551);
$l3 = unpack('V', $__astroPHP_M, $t551)[1];
$t552 = ($l3 === 0);
if ($t552) { break 2; }
do {
$t553 = $l0 + 8; if ($t553 < 0 || $t553 + 4 > $__astroPHP_N) __oob($t553);
$l3 = ($l3 - (unpack('V', $__astroPHP_M, $t553)[1])) & 0xFFFFFFFF;
$t554 = $l0 + 12; if ($t554 < 0 || $t554 + 4 > $__astroPHP_N) __oob($t554);
$t555 = ($l3 < (unpack('V', $__astroPHP_M, $t554)[1]));
if ($t555) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
break 3;
} while (false);
$t556 = $l0 + 16; if ($t556 < 0 || $t556 + 4 > $__astroPHP_N) __oob($t556);
$t557 = $l1 + 4; $t558 = ((unpack('V', $__astroPHP_M, $t556)[1]) + $l3) & 0xFFFFFFFF; if ($t557 < 0 || $t557 + 4 > $__astroPHP_N) __oob($t557);
$__astroPHP_M[$t557] = chr($t558 & 255); $__astroPHP_M[$t557 + 1] = chr(($t558 >> 8) & 255); $__astroPHP_M[$t557 + 2] = chr(($t558 >> 16) & 255); $__astroPHP_M[$t557 + 3] = chr(($t558 >> 24) & 255);
break 2;
} while (false);
C1032::f1032($l0, ($l2 + 8) & 0xFFFFFFFF);
} while (false);
do {
$t559 = $l2 + 16; if ($t559 < 0 || $t559 + 4 > $__astroPHP_N) __oob($t559);
$l5 = unpack('V', $__astroPHP_M, $t559)[1];
$t560 = ($l5 === 0);
if ($t560) { break 1; }
do {
$t561 = $l5; if ($t561 < 0 || $t561 + 4 > $__astroPHP_N) __oob($t561);
$l1 = unpack('V', $__astroPHP_M, $t561)[1];
$t562 = ($l1 === 0);
if ($t562) { break 1; }
do {
$t563 = $l0 + 8; if ($t563 < 0 || $t563 + 4 > $__astroPHP_N) __oob($t563);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t563)[1])) & 0xFFFFFFFF;
$t564 = $l0 + 12; if ($t564 < 0 || $t564 + 4 > $__astroPHP_N) __oob($t564);
$t565 = ($l1 < (unpack('V', $__astroPHP_M, $t564)[1]));
if ($t565) { break 1; }
C1028::f1028($l0, $l5);
break 2;
} while (false);
$t566 = $l0 + 16; if ($t566 < 0 || $t566 + 4 > $__astroPHP_N) __oob($t566);
$t567 = $l5; $t568 = ((unpack('V', $__astroPHP_M, $t566)[1]) + $l1) & 0xFFFFFFFF; if ($t567 < 0 || $t567 + 4 > $__astroPHP_N) __oob($t567);
$__astroPHP_M[$t567] = chr($t568 & 255); $__astroPHP_M[$t567 + 1] = chr(($t568 >> 8) & 255); $__astroPHP_M[$t567 + 2] = chr(($t568 >> 16) & 255); $__astroPHP_M[$t567 + 3] = chr(($t568 >> 24) & 255);
} while (false);
do {
$t569 = $l5 + 12; if ($t569 < 0 || $t569 + 4 > $__astroPHP_N) __oob($t569);
$l1 = unpack('V', $__astroPHP_M, $t569)[1];
$t570 = ($l1 === 0);
if ($t570) { break 1; }
$l1 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t571 = $l5 + 8; if ($t571 < 0 || $t571 + 4 > $__astroPHP_N) __oob($t571);
$l3 = unpack('V', $__astroPHP_M, $t571)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C1031::f1031($l0, $l3);
$l4 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l1 = $l4;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$t572 = $l4;
if ($t572) { continue 1; }
break;
}
} while (false);
$t573 = $l5 + 4; if ($t573 < 0 || $t573 + 4 > $__astroPHP_N) __oob($t573);
$l1 = unpack('V', $__astroPHP_M, $t573)[1];
$t574 = ($l1 === 0);
if ($t574) { break 1; }
do {
$t575 = $l0 + 8; if ($t575 < 0 || $t575 + 4 > $__astroPHP_N) __oob($t575);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t575)[1])) & 0xFFFFFFFF;
$t576 = $l0 + 12; if ($t576 < 0 || $t576 + 4 > $__astroPHP_N) __oob($t576);
$t577 = ($l1 < (unpack('V', $__astroPHP_M, $t576)[1]));
if ($t577) { break 1; }
C1028::f1028($l0, ($l5 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t578 = $l0 + 16; if ($t578 < 0 || $t578 + 4 > $__astroPHP_N) __oob($t578);
$t579 = $l5 + 4; $t580 = ((unpack('V', $__astroPHP_M, $t578)[1]) + $l1) & 0xFFFFFFFF; if ($t579 < 0 || $t579 + 4 > $__astroPHP_N) __oob($t579);
$__astroPHP_M[$t579] = chr($t580 & 255); $__astroPHP_M[$t579 + 1] = chr(($t580 >> 8) & 255); $__astroPHP_M[$t579 + 2] = chr(($t580 >> 16) & 255); $__astroPHP_M[$t579 + 3] = chr(($t580 >> 24) & 255);
} while (false);
$t581 = $l2 + 4; if ($t581 < 0 || $t581 + 4 > $__astroPHP_N) __oob($t581);
$l1 = unpack('V', $__astroPHP_M, $t581)[1];
$t582 = ($l1 === 0);
if ($t582) { break 7; }
do {
$t583 = $l0 + 8; if ($t583 < 0 || $t583 + 4 > $__astroPHP_N) __oob($t583);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t583)[1])) & 0xFFFFFFFF;
$t584 = $l0 + 12; if ($t584 < 0 || $t584 + 4 > $__astroPHP_N) __oob($t584);
$t585 = ($l1 < (unpack('V', $__astroPHP_M, $t584)[1]));
if ($t585) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t586 = $l0 + 16; if ($t586 < 0 || $t586 + 4 > $__astroPHP_N) __oob($t586);
$t587 = $l2 + 4; $t588 = ((unpack('V', $__astroPHP_M, $t586)[1]) + $l1) & 0xFFFFFFFF; if ($t587 < 0 || $t587 + 4 > $__astroPHP_N) __oob($t587);
$__astroPHP_M[$t587] = chr($t588 & 255); $__astroPHP_M[$t587 + 1] = chr(($t588 >> 8) & 255); $__astroPHP_M[$t587 + 2] = chr(($t588 >> 16) & 255); $__astroPHP_M[$t587 + 3] = chr(($t588 >> 24) & 255);
return;
} while (false);
do {
$t589 = $l2; if ($t589 < 0 || $t589 + 4 > $__astroPHP_N) __oob($t589);
$l1 = unpack('V', $__astroPHP_M, $t589)[1];
$t590 = ($l1 === 0);
if ($t590) { break 1; }
do {
$t591 = $l0 + 8; if ($t591 < 0 || $t591 + 4 > $__astroPHP_N) __oob($t591);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t591)[1])) & 0xFFFFFFFF;
$t592 = $l0 + 12; if ($t592 < 0 || $t592 + 4 > $__astroPHP_N) __oob($t592);
$t593 = ($l1 < (unpack('V', $__astroPHP_M, $t592)[1]));
if ($t593) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t594 = $l0 + 16; if ($t594 < 0 || $t594 + 4 > $__astroPHP_N) __oob($t594);
$t595 = $l2; $t596 = ((unpack('V', $__astroPHP_M, $t594)[1]) + $l1) & 0xFFFFFFFF; if ($t595 < 0 || $t595 + 4 > $__astroPHP_N) __oob($t595);
$__astroPHP_M[$t595] = chr($t596 & 255); $__astroPHP_M[$t595 + 1] = chr(($t596 >> 8) & 255); $__astroPHP_M[$t595 + 2] = chr(($t596 >> 16) & 255); $__astroPHP_M[$t595 + 3] = chr(($t596 >> 24) & 255);
} while (false);
C1032::f1032($l0, ($l2 + 8) & 0xFFFFFFFF);
do {
$t597 = $l2 + 16; if ($t597 < 0 || $t597 + 4 > $__astroPHP_N) __oob($t597);
$l5 = unpack('V', $__astroPHP_M, $t597)[1];
$t598 = ($l5 === 0);
if ($t598) { break 1; }
do {
$t599 = $l5; if ($t599 < 0 || $t599 + 4 > $__astroPHP_N) __oob($t599);
$l1 = unpack('V', $__astroPHP_M, $t599)[1];
$t600 = ($l1 === 0);
if ($t600) { break 1; }
do {
$t601 = $l0 + 8; if ($t601 < 0 || $t601 + 4 > $__astroPHP_N) __oob($t601);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t601)[1])) & 0xFFFFFFFF;
$t602 = $l0 + 12; if ($t602 < 0 || $t602 + 4 > $__astroPHP_N) __oob($t602);
$t603 = ($l1 < (unpack('V', $__astroPHP_M, $t602)[1]));
if ($t603) { break 1; }
C1028::f1028($l0, $l5);
break 2;
} while (false);
$t604 = $l0 + 16; if ($t604 < 0 || $t604 + 4 > $__astroPHP_N) __oob($t604);
$t605 = $l5; $t606 = ((unpack('V', $__astroPHP_M, $t604)[1]) + $l1) & 0xFFFFFFFF; if ($t605 < 0 || $t605 + 4 > $__astroPHP_N) __oob($t605);
$__astroPHP_M[$t605] = chr($t606 & 255); $__astroPHP_M[$t605 + 1] = chr(($t606 >> 8) & 255); $__astroPHP_M[$t605 + 2] = chr(($t606 >> 16) & 255); $__astroPHP_M[$t605 + 3] = chr(($t606 >> 24) & 255);
} while (false);
do {
$t607 = $l5 + 12; if ($t607 < 0 || $t607 + 4 > $__astroPHP_N) __oob($t607);
$l1 = unpack('V', $__astroPHP_M, $t607)[1];
$t608 = ($l1 === 0);
if ($t608) { break 1; }
$l1 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t609 = $l5 + 8; if ($t609 < 0 || $t609 + 4 > $__astroPHP_N) __oob($t609);
$l3 = unpack('V', $__astroPHP_M, $t609)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C1031::f1031($l0, $l3);
$l4 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l1 = $l4;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$t610 = $l4;
if ($t610) { continue 1; }
break;
}
} while (false);
$t611 = $l5 + 4; if ($t611 < 0 || $t611 + 4 > $__astroPHP_N) __oob($t611);
$l1 = unpack('V', $__astroPHP_M, $t611)[1];
$t612 = ($l1 === 0);
if ($t612) { break 1; }
do {
$t613 = $l0 + 8; if ($t613 < 0 || $t613 + 4 > $__astroPHP_N) __oob($t613);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t613)[1])) & 0xFFFFFFFF;
$t614 = $l0 + 12; if ($t614 < 0 || $t614 + 4 > $__astroPHP_N) __oob($t614);
$t615 = ($l1 < (unpack('V', $__astroPHP_M, $t614)[1]));
if ($t615) { break 1; }
C1028::f1028($l0, ($l5 + 4) & 0xFFFFFFFF);
break 2;
} while (false);
$t616 = $l0 + 16; if ($t616 < 0 || $t616 + 4 > $__astroPHP_N) __oob($t616);
$t617 = $l5 + 4; $t618 = ((unpack('V', $__astroPHP_M, $t616)[1]) + $l1) & 0xFFFFFFFF; if ($t617 < 0 || $t617 + 4 > $__astroPHP_N) __oob($t617);
$__astroPHP_M[$t617] = chr($t618 & 255); $__astroPHP_M[$t617 + 1] = chr(($t618 >> 8) & 255); $__astroPHP_M[$t617 + 2] = chr(($t618 >> 16) & 255); $__astroPHP_M[$t617 + 3] = chr(($t618 >> 24) & 255);
} while (false);
$t619 = $l2 + 4; if ($t619 < 0 || $t619 + 4 > $__astroPHP_N) __oob($t619);
$l1 = unpack('V', $__astroPHP_M, $t619)[1];
$t620 = ($l1 === 0);
if ($t620) { break 6; }
do {
$t621 = $l0 + 8; if ($t621 < 0 || $t621 + 4 > $__astroPHP_N) __oob($t621);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t621)[1])) & 0xFFFFFFFF;
$t622 = $l0 + 12; if ($t622 < 0 || $t622 + 4 > $__astroPHP_N) __oob($t622);
$t623 = ($l1 < (unpack('V', $__astroPHP_M, $t622)[1]));
if ($t623) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t624 = $l0 + 16; if ($t624 < 0 || $t624 + 4 > $__astroPHP_N) __oob($t624);
$t625 = $l2 + 4; $t626 = ((unpack('V', $__astroPHP_M, $t624)[1]) + $l1) & 0xFFFFFFFF; if ($t625 < 0 || $t625 + 4 > $__astroPHP_N) __oob($t625);
$__astroPHP_M[$t625] = chr($t626 & 255); $__astroPHP_M[$t625 + 1] = chr(($t626 >> 8) & 255); $__astroPHP_M[$t625 + 2] = chr(($t626 >> 16) & 255); $__astroPHP_M[$t625 + 3] = chr(($t626 >> 24) & 255);
return;
} while (false);
do {
$t627 = $l2; if ($t627 < 0 || $t627 + 4 > $__astroPHP_N) __oob($t627);
$l1 = unpack('V', $__astroPHP_M, $t627)[1];
$t628 = ($l1 === 0);
if ($t628) { break 1; }
do {
$t629 = $l0 + 8; if ($t629 < 0 || $t629 + 4 > $__astroPHP_N) __oob($t629);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t629)[1])) & 0xFFFFFFFF;
$t630 = $l0 + 12; if ($t630 < 0 || $t630 + 4 > $__astroPHP_N) __oob($t630);
$t631 = ($l1 < (unpack('V', $__astroPHP_M, $t630)[1]));
if ($t631) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t632 = $l0 + 16; if ($t632 < 0 || $t632 + 4 > $__astroPHP_N) __oob($t632);
$t633 = $l2; $t634 = ((unpack('V', $__astroPHP_M, $t632)[1]) + $l1) & 0xFFFFFFFF; if ($t633 < 0 || $t633 + 4 > $__astroPHP_N) __oob($t633);
$__astroPHP_M[$t633] = chr($t634 & 255); $__astroPHP_M[$t633 + 1] = chr(($t634 >> 8) & 255); $__astroPHP_M[$t633 + 2] = chr(($t634 >> 16) & 255); $__astroPHP_M[$t633 + 3] = chr(($t634 >> 24) & 255);
} while (false);
do {
$t635 = $l2 + 12; if ($t635 < 0 || $t635 + 4 > $__astroPHP_N) __oob($t635);
$l1 = unpack('V', $__astroPHP_M, $t635)[1];
$t636 = ($l1 === 0);
if ($t636) { break 1; }
$l1 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$t637 = $l2 + 8; if ($t637 < 0 || $t637 + 4 > $__astroPHP_N) __oob($t637);
$l3 = unpack('V', $__astroPHP_M, $t637)[1];
while (true) {
\AstroPHP\Internal\Budget::tick();
$l3 = $l3;
C1031::f1031($l0, $l3);
$l4 = ($l1 + 4294967288) & 0xFFFFFFFF;
$l1 = $l4;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$t638 = $l4;
if ($t638) { continue 1; }
break;
}
} while (false);
$t639 = $l2 + 4; if ($t639 < 0 || $t639 + 4 > $__astroPHP_N) __oob($t639);
$l1 = unpack('V', $__astroPHP_M, $t639)[1];
$t640 = ($l1 === 0);
if ($t640) { break 5; }
do {
$t641 = $l0 + 8; if ($t641 < 0 || $t641 + 4 > $__astroPHP_N) __oob($t641);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t641)[1])) & 0xFFFFFFFF;
$t642 = $l0 + 12; if ($t642 < 0 || $t642 + 4 > $__astroPHP_N) __oob($t642);
$t643 = ($l1 < (unpack('V', $__astroPHP_M, $t642)[1]));
if ($t643) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t644 = $l0 + 16; if ($t644 < 0 || $t644 + 4 > $__astroPHP_N) __oob($t644);
$t645 = $l2 + 4; $t646 = ((unpack('V', $__astroPHP_M, $t644)[1]) + $l1) & 0xFFFFFFFF; if ($t645 < 0 || $t645 + 4 > $__astroPHP_N) __oob($t645);
$__astroPHP_M[$t645] = chr($t646 & 255); $__astroPHP_M[$t645 + 1] = chr(($t646 >> 8) & 255); $__astroPHP_M[$t645 + 2] = chr(($t646 >> 16) & 255); $__astroPHP_M[$t645 + 3] = chr(($t646 >> 24) & 255);
return;
} while (false);
do {
$t647 = $l2; if ($t647 < 0 || $t647 + 4 > $__astroPHP_N) __oob($t647);
$l1 = unpack('V', $__astroPHP_M, $t647)[1];
$t648 = ($l1 === 0);
if ($t648) { break 1; }
do {
$t649 = $l0 + 8; if ($t649 < 0 || $t649 + 4 > $__astroPHP_N) __oob($t649);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t649)[1])) & 0xFFFFFFFF;
$t650 = $l0 + 12; if ($t650 < 0 || $t650 + 4 > $__astroPHP_N) __oob($t650);
$t651 = ($l1 < (unpack('V', $__astroPHP_M, $t650)[1]));
if ($t651) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t652 = $l0 + 16; if ($t652 < 0 || $t652 + 4 > $__astroPHP_N) __oob($t652);
$t653 = $l2; $t654 = ((unpack('V', $__astroPHP_M, $t652)[1]) + $l1) & 0xFFFFFFFF; if ($t653 < 0 || $t653 + 4 > $__astroPHP_N) __oob($t653);
$__astroPHP_M[$t653] = chr($t654 & 255); $__astroPHP_M[$t653 + 1] = chr(($t654 >> 8) & 255); $__astroPHP_M[$t653 + 2] = chr(($t654 >> 16) & 255); $__astroPHP_M[$t653 + 3] = chr(($t654 >> 24) & 255);
} while (false);
C1031::f1031($l0, ($l2 + 8) & 0xFFFFFFFF);
$t655 = $l2 + 4; if ($t655 < 0 || $t655 + 4 > $__astroPHP_N) __oob($t655);
$l1 = unpack('V', $__astroPHP_M, $t655)[1];
$t656 = ($l1 === 0);
if ($t656) { break 4; }
do {
$t657 = $l0 + 8; if ($t657 < 0 || $t657 + 4 > $__astroPHP_N) __oob($t657);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t657)[1])) & 0xFFFFFFFF;
$t658 = $l0 + 12; if ($t658 < 0 || $t658 + 4 > $__astroPHP_N) __oob($t658);
$t659 = ($l1 < (unpack('V', $__astroPHP_M, $t658)[1]));
if ($t659) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t660 = $l0 + 16; if ($t660 < 0 || $t660 + 4 > $__astroPHP_N) __oob($t660);
$t661 = $l2 + 4; $t662 = ((unpack('V', $__astroPHP_M, $t660)[1]) + $l1) & 0xFFFFFFFF; if ($t661 < 0 || $t661 + 4 > $__astroPHP_N) __oob($t661);
$__astroPHP_M[$t661] = chr($t662 & 255); $__astroPHP_M[$t661 + 1] = chr(($t662 >> 8) & 255); $__astroPHP_M[$t661 + 2] = chr(($t662 >> 16) & 255); $__astroPHP_M[$t661 + 3] = chr(($t662 >> 24) & 255);
return;
} while (false);
do {
$t663 = $l2; if ($t663 < 0 || $t663 + 4 > $__astroPHP_N) __oob($t663);
$l1 = unpack('V', $__astroPHP_M, $t663)[1];
$t664 = ($l1 === 0);
if ($t664) { break 1; }
do {
$t665 = $l0 + 8; if ($t665 < 0 || $t665 + 4 > $__astroPHP_N) __oob($t665);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t665)[1])) & 0xFFFFFFFF;
$t666 = $l0 + 12; if ($t666 < 0 || $t666 + 4 > $__astroPHP_N) __oob($t666);
$t667 = ($l1 < (unpack('V', $__astroPHP_M, $t666)[1]));
if ($t667) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t668 = $l0 + 16; if ($t668 < 0 || $t668 + 4 > $__astroPHP_N) __oob($t668);
$t669 = $l2; $t670 = ((unpack('V', $__astroPHP_M, $t668)[1]) + $l1) & 0xFFFFFFFF; if ($t669 < 0 || $t669 + 4 > $__astroPHP_N) __oob($t669);
$__astroPHP_M[$t669] = chr($t670 & 255); $__astroPHP_M[$t669 + 1] = chr(($t670 >> 8) & 255); $__astroPHP_M[$t669 + 2] = chr(($t670 >> 16) & 255); $__astroPHP_M[$t669 + 3] = chr(($t670 >> 24) & 255);
} while (false);
C1031::f1031($l0, ($l2 + 8) & 0xFFFFFFFF);
$t671 = $l2 + 4; if ($t671 < 0 || $t671 + 4 > $__astroPHP_N) __oob($t671);
$l1 = unpack('V', $__astroPHP_M, $t671)[1];
$t672 = ($l1 === 0);
if ($t672) { break 3; }
do {
$t673 = $l0 + 8; if ($t673 < 0 || $t673 + 4 > $__astroPHP_N) __oob($t673);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t673)[1])) & 0xFFFFFFFF;
$t674 = $l0 + 12; if ($t674 < 0 || $t674 + 4 > $__astroPHP_N) __oob($t674);
$t675 = ($l1 < (unpack('V', $__astroPHP_M, $t674)[1]));
if ($t675) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t676 = $l0 + 16; if ($t676 < 0 || $t676 + 4 > $__astroPHP_N) __oob($t676);
$t677 = $l2 + 4; $t678 = ((unpack('V', $__astroPHP_M, $t676)[1]) + $l1) & 0xFFFFFFFF; if ($t677 < 0 || $t677 + 4 > $__astroPHP_N) __oob($t677);
$__astroPHP_M[$t677] = chr($t678 & 255); $__astroPHP_M[$t677 + 1] = chr(($t678 >> 8) & 255); $__astroPHP_M[$t677 + 2] = chr(($t678 >> 16) & 255); $__astroPHP_M[$t677 + 3] = chr(($t678 >> 24) & 255);
return;
} while (false);
do {
$t679 = $l2; if ($t679 < 0 || $t679 + 4 > $__astroPHP_N) __oob($t679);
$l1 = unpack('V', $__astroPHP_M, $t679)[1];
$t680 = ($l1 === 0);
if ($t680) { break 1; }
do {
$t681 = $l0 + 8; if ($t681 < 0 || $t681 + 4 > $__astroPHP_N) __oob($t681);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t681)[1])) & 0xFFFFFFFF;
$t682 = $l0 + 12; if ($t682 < 0 || $t682 + 4 > $__astroPHP_N) __oob($t682);
$t683 = ($l1 < (unpack('V', $__astroPHP_M, $t682)[1]));
if ($t683) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t684 = $l0 + 16; if ($t684 < 0 || $t684 + 4 > $__astroPHP_N) __oob($t684);
$t685 = $l2; $t686 = ((unpack('V', $__astroPHP_M, $t684)[1]) + $l1) & 0xFFFFFFFF; if ($t685 < 0 || $t685 + 4 > $__astroPHP_N) __oob($t685);
$__astroPHP_M[$t685] = chr($t686 & 255); $__astroPHP_M[$t685 + 1] = chr(($t686 >> 8) & 255); $__astroPHP_M[$t685 + 2] = chr(($t686 >> 16) & 255); $__astroPHP_M[$t685 + 3] = chr(($t686 >> 24) & 255);
} while (false);
C1031::f1031($l0, ($l2 + 8) & 0xFFFFFFFF);
$t687 = $l2 + 4; if ($t687 < 0 || $t687 + 4 > $__astroPHP_N) __oob($t687);
$l1 = unpack('V', $__astroPHP_M, $t687)[1];
$t688 = ($l1 === 0);
if ($t688) { break 2; }
do {
$t689 = $l0 + 8; if ($t689 < 0 || $t689 + 4 > $__astroPHP_N) __oob($t689);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t689)[1])) & 0xFFFFFFFF;
$t690 = $l0 + 12; if ($t690 < 0 || $t690 + 4 > $__astroPHP_N) __oob($t690);
$t691 = ($l1 < (unpack('V', $__astroPHP_M, $t690)[1]));
if ($t691) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t692 = $l0 + 16; if ($t692 < 0 || $t692 + 4 > $__astroPHP_N) __oob($t692);
$t693 = $l2 + 4; $t694 = ((unpack('V', $__astroPHP_M, $t692)[1]) + $l1) & 0xFFFFFFFF; if ($t693 < 0 || $t693 + 4 > $__astroPHP_N) __oob($t693);
$__astroPHP_M[$t693] = chr($t694 & 255); $__astroPHP_M[$t693 + 1] = chr(($t694 >> 8) & 255); $__astroPHP_M[$t693 + 2] = chr(($t694 >> 16) & 255); $__astroPHP_M[$t693 + 3] = chr(($t694 >> 24) & 255);
return;
} while (false);
do {
$t695 = $l2; if ($t695 < 0 || $t695 + 4 > $__astroPHP_N) __oob($t695);
$l1 = unpack('V', $__astroPHP_M, $t695)[1];
$t696 = ($l1 === 0);
if ($t696) { break 1; }
do {
$t697 = $l0 + 8; if ($t697 < 0 || $t697 + 4 > $__astroPHP_N) __oob($t697);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t697)[1])) & 0xFFFFFFFF;
$t698 = $l0 + 12; if ($t698 < 0 || $t698 + 4 > $__astroPHP_N) __oob($t698);
$t699 = ($l1 < (unpack('V', $__astroPHP_M, $t698)[1]));
if ($t699) { break 1; }
C1028::f1028($l0, $l2);
break 2;
} while (false);
$t700 = $l0 + 16; if ($t700 < 0 || $t700 + 4 > $__astroPHP_N) __oob($t700);
$t701 = $l2; $t702 = ((unpack('V', $__astroPHP_M, $t700)[1]) + $l1) & 0xFFFFFFFF; if ($t701 < 0 || $t701 + 4 > $__astroPHP_N) __oob($t701);
$__astroPHP_M[$t701] = chr($t702 & 255); $__astroPHP_M[$t701 + 1] = chr(($t702 >> 8) & 255); $__astroPHP_M[$t701 + 2] = chr(($t702 >> 16) & 255); $__astroPHP_M[$t701 + 3] = chr(($t702 >> 24) & 255);
} while (false);
$t703 = $l2 + 4; if ($t703 < 0 || $t703 + 4 > $__astroPHP_N) __oob($t703);
$l1 = unpack('V', $__astroPHP_M, $t703)[1];
$t704 = ($l1 === 0);
if ($t704) { break 1; }
do {
$t705 = $l0 + 8; if ($t705 < 0 || $t705 + 4 > $__astroPHP_N) __oob($t705);
$l1 = ($l1 - (unpack('V', $__astroPHP_M, $t705)[1])) & 0xFFFFFFFF;
$t706 = $l0 + 12; if ($t706 < 0 || $t706 + 4 > $__astroPHP_N) __oob($t706);
$t707 = ($l1 < (unpack('V', $__astroPHP_M, $t706)[1]));
if ($t707) { break 1; }
C1028::f1028($l0, ($l2 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t708 = $l0 + 16; if ($t708 < 0 || $t708 + 4 > $__astroPHP_N) __oob($t708);
$t709 = $l2 + 4; $t710 = ((unpack('V', $__astroPHP_M, $t708)[1]) + $l1) & 0xFFFFFFFF; if ($t709 < 0 || $t709 + 4 > $__astroPHP_N) __oob($t709);
$__astroPHP_M[$t709] = chr($t710 & 255); $__astroPHP_M[$t709 + 1] = chr(($t710 >> 8) & 255); $__astroPHP_M[$t709 + 2] = chr(($t710 >> 16) & 255); $__astroPHP_M[$t709 + 3] = chr(($t710 >> 24) & 255);
} while (false);
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
