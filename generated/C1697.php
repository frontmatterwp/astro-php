<?php
namespace AstroPHP\Internal\Generated;
final class C1697 {
public static function f1697($l0, $l1, $l2, $l3) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l4 = ($__astroPHP_G0 - 48) & 0xFFFFFFFF;
$__astroPHP_G0 = $l4;
$t0 = $l4 + 40; $t1 = 0; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$__astroPHP_M[$t0] = chr($t1 & 255); $__astroPHP_M[$t0 + 1] = chr(($t1 >> 8) & 255); $__astroPHP_M[$t0 + 2] = chr(($t1 >> 16) & 255); $__astroPHP_M[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l4 + 32; $t3 = 4; if ($t2 < 0 || $t2 + 8 > $__astroPHP_N) __oob($t2);
__st64($__astroPHP_M, $t2, $t3);
$t4 = $l1 + 52; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = $l4 + 44; $t6 = unpack('V', $__astroPHP_M, $t4)[1]; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
do {
do {
$t7 = C153::f153(($l4 + 32) & 0xFFFFFFFF, 0, 1);
$l5 = $t7 & 255;
$t8 = ($l5 !== 2);
if ($t8) { break 1; }
$t9 = $l4 + 32; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = $l4 + 36; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l5 = unpack('V', $__astroPHP_M, $t10)[1];
$l6 = ((unpack('V', $__astroPHP_M, $t9)[1]) + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t11 = $l6 + 4; $t12 = $l3; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$__astroPHP_M[$t11] = chr($t12 & 255); $__astroPHP_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroPHP_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroPHP_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l6; $t14 = $l2; if ($t13 < 0 || $t13 + 1 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255);
$t15 = $l4 + 36; $t16 = ($l5 + 1) & 0xFFFFFFFF; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
do {
do {
do {
$t17 = $l1 + 20; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l2 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l1 + 8; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l3 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = ($l2 >= $l3);
if ($t19) { break 1; }
$l3 = $l3;
$l5 = $l2;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l2 = $l3;
$t20 = $l1 + 4; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l3 = $l5;
$l5 = ($l3 << (4 & 31)) & 0xFFFFFFFF;
$t21 = (((unpack('V', $__astroPHP_M, $t20)[1]) + $l5) & 0xFFFFFFFF) + 8; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = ((unpack('V', $__astroPHP_M, $t21)[1]) === 93);
if ($t22) { break 3; }
$t23 = $l1 + 4; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l6 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = (($l6 + $l5) & 0xFFFFFFFF) + 8; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = ((unpack('V', $__astroPHP_M, $t24)[1]) !== 38);
if ($t25) { break 2; }
$l5 = ($l3 + 1) & 0xFFFFFFFF;
$t26 = ($l5 >= $l2);
if ($t26) { break 2; }
$l5 = ($l6 + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t27 = $l5 + 8; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = ((unpack('V', $__astroPHP_M, $t27)[1]) !== 38);
if ($t28) { break 2; }
$t29 = $l5 + 4; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l6 = unpack('V', $__astroPHP_M, $t29)[1];
$t30 = $l1 + 24; $t31 = $l6; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$l5 = ($l3 + 2) & 0xFFFFFFFF;
$t32 = $l1 + 20; $t33 = $l5; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
do {
$t34 = ($l5 >= $l2);
if ($t34) { break 1; }
$t35 = $l1 + 4; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l2 = ((unpack('V', $__astroPHP_M, $t35)[1]) + (($l5 << (4 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t36 = $l2 + 8; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$t37 = ((unpack('V', $__astroPHP_M, $t36)[1]) !== 38);
if ($t37) { break 1; }
$t38 = $l2 + 4; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l2 = unpack('V', $__astroPHP_M, $t38)[1];
$t39 = $l1 + 24; $t40 = $l2; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l1 + 20; $t42 = ($l3 + 3) & 0xFFFFFFFF; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l1 + 56; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l1 = unpack('V', $__astroPHP_M, $t43)[1];
$t44 = C1703::f1703(($l1 + $l6) & 0xFFFFFFFF, ($l1 + $l2) & 0xFFFFFFFF);
$l1 = $t44;
$t45 = $l0; $t46 = 255; if ($t45 < 0 || $t45 + 1 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255);
$t47 = $l0 + 4; $t48 = $l1; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
break 5;
} while (false);
C1694::f1694(($l4 + 12) & 0xFFFFFFFF, $l1);
$t49 = $l4 + 16; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l3 = unpack('V', $__astroPHP_M, $t49)[1];
do {
do {
$t50 = $l4 + 12; if ($t50 < 0 || $t50 + 1 > $__astroPHP_N) __oob($t50);
$l2 = ord($__astroPHP_M[$t50]);
$t51 = ($l2 + 4294967042) & 0xFFFFFFFF;
if ($t51 === 0) { break 1; } elseif ($t51 === 1) { break 4; } else { break 2; }
} while (false);
$t52 = $l0; $t53 = 255; if ($t52 < 0 || $t52 + 1 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255);
$t54 = $l0 + 4; $t55 = $l3; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
break 5;
} while (false);
do {
$t56 = $l4 + 36; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$t57 = $l4 + 40; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$l5 = unpack('V', $__astroPHP_M, $t57)[1];
$t58 = ((unpack('V', $__astroPHP_M, $t56)[1]) !== $l5);
if ($t58) { break 1; }
$t59 = C153::f153(($l4 + 32) & 0xFFFFFFFF, $l5, 1);
$l5 = $t59 & 255;
$t60 = ($l5 !== 2);
if ($t60) { break 7; }
} while (false);
$t61 = $l4 + 32; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$t62 = $l4 + 36; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$l5 = unpack('V', $__astroPHP_M, $t62)[1];
$l6 = ((unpack('V', $__astroPHP_M, $t61)[1]) + (($l5 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t63 = $l6 + 4; $t64 = $l3; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l6; $t66 = $l2; if ($t65 < 0 || $t65 + 1 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255);
$t67 = $l4 + 36; $t68 = ($l5 + 1) & 0xFFFFFFFF; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroPHP_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroPHP_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l1 + 8; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$l2 = unpack('V', $__astroPHP_M, $t69)[1];
$l3 = $l2;
$t70 = $l1 + 20; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$l6 = unpack('V', $__astroPHP_M, $t70)[1];
$l5 = $l6;
$t71 = ($l6 < $l2);
if ($t71) { continue 1; }
break;
}
} while (false);
$t72 = $l1 + 56; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$t73 = $l1 + 24; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$l1 = ((unpack('V', $__astroPHP_M, $t72)[1]) + (unpack('V', $__astroPHP_M, $t73)[1])) & 0xFFFFFFFF;
$t74 = C1702::f1702($l1, $l1, 1117116, 18);
$l1 = $t74;
$t75 = $l0; $t76 = 255; if ($t75 < 0 || $t75 + 1 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255);
$t77 = $l0 + 4; $t78 = $l1; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$__astroPHP_M[$t77] = chr($t78 & 255); $__astroPHP_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroPHP_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroPHP_M[$t77 + 3] = chr(($t78 >> 24) & 255);
break 2;
} while (false);
$t79 = $l0; $t80 = 1; if ($t79 < 0 || $t79 + 1 > $__astroPHP_N) __oob($t79);
$__astroPHP_M[$t79] = chr($t80 & 255);
$t81 = $l4 + 32; if ($t81 < 0 || $t81 + 8 > $__astroPHP_N) __oob($t81);
$t82 = $l4 + 15; $t83 = unpack('P', $__astroPHP_M, $t81)[1]; if ($t82 < 0 || $t82 + 8 > $__astroPHP_N) __oob($t82);
__st64($__astroPHP_M, $t82, $t83);
$t84 = $l4 + 12; if ($t84 < 0 || $t84 + 8 > $__astroPHP_N) __oob($t84);
$t85 = $l0 + 1; $t86 = unpack('P', $__astroPHP_M, $t84)[1]; if ($t85 < 0 || $t85 + 8 > $__astroPHP_N) __oob($t85);
__st64($__astroPHP_M, $t85, $t86);
$t87 = $l4 + 40; if ($t87 < 0 || $t87 + 8 > $__astroPHP_N) __oob($t87);
$t88 = $l4 + 23; $t89 = unpack('P', $__astroPHP_M, $t87)[1]; if ($t88 < 0 || $t88 + 8 > $__astroPHP_N) __oob($t88);
__st64($__astroPHP_M, $t88, $t89);
$t90 = $l4 + 20; if ($t90 < 0 || $t90 + 8 > $__astroPHP_N) __oob($t90);
$t91 = $l0 + 9; $t92 = unpack('P', $__astroPHP_M, $t90)[1]; if ($t91 < 0 || $t91 + 8 > $__astroPHP_N) __oob($t91);
__st64($__astroPHP_M, $t91, $t92);
$t93 = $l4 + 27; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$t94 = $l0 + 16; $t95 = unpack('V', $__astroPHP_M, $t93)[1]; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$__astroPHP_M[$t94] = chr($t95 & 255); $__astroPHP_M[$t94 + 1] = chr(($t95 >> 8) & 255); $__astroPHP_M[$t94 + 2] = chr(($t95 >> 16) & 255); $__astroPHP_M[$t94 + 3] = chr(($t95 >> 24) & 255);
} while (false);
$__astroPHP_G0 = ($l4 + 48) & 0xFFFFFFFF;
return;
} while (false);
C1790::f1790($l5 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1790::f1790($l5 & 1);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
