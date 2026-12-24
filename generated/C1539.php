<?php
namespace AstroPHP\Internal\Generated;
final class C1539 {
public static function f1539($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroPHP_G0 - 32) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
do {
do {
do {
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$t1 = ord($__astroPHP_M[$t0]);
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } elseif ($t1 === 3) { break 4; } elseif ($t1 === 4) { break 5; } else { break 1; }
} while (false);
C1781::f1781($l1, 5);
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l0 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l1 + 8; $t4 = ($l0 + 5) & 0xFFFFFFFF; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l1 + 4; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l1 = unpack('V', $__astroPHP_M, $t5)[1];
$t6 = $l2 + 28; $t7 = 1; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l2 + 24; $t9 = 1111095; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$__astroPHP_M[$t8] = chr($t9 & 255); $__astroPHP_M[$t8 + 1] = chr(($t9 >> 8) & 255); $__astroPHP_M[$t8 + 2] = chr(($t9 >> 16) & 255); $__astroPHP_M[$t8 + 3] = chr(($t9 >> 24) & 255);
$t10 = $l2 + 20; $t11 = 3; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$__astroPHP_M[$t10] = chr($t11 & 255); $__astroPHP_M[$t10 + 1] = chr(($t11 >> 8) & 255); $__astroPHP_M[$t10 + 2] = chr(($t11 >> 16) & 255); $__astroPHP_M[$t10 + 3] = chr(($t11 >> 24) & 255);
$t12 = $l2 + 16; $t13 = 1116064; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$__astroPHP_M[$t12] = chr($t13 & 255); $__astroPHP_M[$t12 + 1] = chr(($t13 >> 8) & 255); $__astroPHP_M[$t12 + 2] = chr(($t13 >> 16) & 255); $__astroPHP_M[$t12 + 3] = chr(($t13 >> 24) & 255);
$t14 = $l2 + 12; $t15 = 1; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$__astroPHP_M[$t14] = chr($t15 & 255); $__astroPHP_M[$t14 + 1] = chr(($t15 >> 8) & 255); $__astroPHP_M[$t14 + 2] = chr(($t15 >> 16) & 255); $__astroPHP_M[$t14 + 3] = chr(($t15 >> 24) & 255);
$t16 = $l2 + 8; $t17 = 1111095; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l2; $t19 = 12884901888; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
$l3 = ($l2 + 8) & 0xFFFFFFFF;
$l4 = 0;
$l1 = ($l1 + $l0) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l1;
$l0 = 3;
$l6 = 0;
do {
$l4 = $l4;
$t20 = ($l4 === 3);
if ($t20) { break 1; }
$l0 = ($l4 + 1) & 0xFFFFFFFF;
$l6 = ($l3 + (($l4 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t21 = $l6 + 4; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$l1 = unpack('V', $__astroPHP_M, $t21)[1];
$t22 = $l6; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l6 = unpack('V', $__astroPHP_M, $t22)[1];
} while (false);
$l1 = $l1;
$l0 = $l0;
$l6 = $l6;
$t23 = ($l6 === 0);
if ($t23) { break 6; }
do {
$t24 = ($l1 === 0);
if ($t24) { break 1; }
__copy($__astroPHP_M, $l5, $l6, $l1);
} while (false);
$l4 = $l0;
$l1 = ($l5 + $l1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1781::f1781($l1, 5);
$t25 = $l1 + 8; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l0 = unpack('V', $__astroPHP_M, $t25)[1];
$t26 = $l1 + 8; $t27 = ($l0 + 5) & 0xFFFFFFFF; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
$t28 = $l1 + 4; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l1 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = $l2 + 28; $t30 = 1; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
$t31 = $l2 + 24; $t32 = 1111095; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l2 + 20; $t34 = 3; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l2 + 16; $t36 = 1116067; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$__astroPHP_M[$t35] = chr($t36 & 255); $__astroPHP_M[$t35 + 1] = chr(($t36 >> 8) & 255); $__astroPHP_M[$t35 + 2] = chr(($t36 >> 16) & 255); $__astroPHP_M[$t35 + 3] = chr(($t36 >> 24) & 255);
$t37 = $l2 + 12; $t38 = 1; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$__astroPHP_M[$t37] = chr($t38 & 255); $__astroPHP_M[$t37 + 1] = chr(($t38 >> 8) & 255); $__astroPHP_M[$t37 + 2] = chr(($t38 >> 16) & 255); $__astroPHP_M[$t37 + 3] = chr(($t38 >> 24) & 255);
$t39 = $l2 + 8; $t40 = 1111095; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$__astroPHP_M[$t39] = chr($t40 & 255); $__astroPHP_M[$t39 + 1] = chr(($t40 >> 8) & 255); $__astroPHP_M[$t39 + 2] = chr(($t40 >> 16) & 255); $__astroPHP_M[$t39 + 3] = chr(($t40 >> 24) & 255);
$t41 = $l2; $t42 = 12884901888; if ($t41 < 0 || $t41 + 8 > $__astroPHP_N) __oob($t41);
__st64($__astroPHP_M, $t41, $t42);
$l3 = ($l2 + 8) & 0xFFFFFFFF;
$l4 = 0;
$l1 = ($l1 + $l0) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l1;
$l0 = 3;
$l6 = 0;
do {
$l4 = $l4;
$t43 = ($l4 === 3);
if ($t43) { break 1; }
$l0 = ($l4 + 1) & 0xFFFFFFFF;
$l6 = ($l3 + (($l4 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t44 = $l6 + 4; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l1 = unpack('V', $__astroPHP_M, $t44)[1];
$t45 = $l6; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l6 = unpack('V', $__astroPHP_M, $t45)[1];
} while (false);
$l1 = $l1;
$l0 = $l0;
$l6 = $l6;
$t46 = ($l6 === 0);
if ($t46) { break 5; }
do {
$t47 = ($l1 === 0);
if ($t47) { break 1; }
__copy($__astroPHP_M, $l5, $l6, $l1);
} while (false);
$l4 = $l0;
$l1 = ($l5 + $l1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1781::f1781($l1, 7);
$t48 = $l1 + 8; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$l0 = unpack('V', $__astroPHP_M, $t48)[1];
$t49 = $l1 + 8; $t50 = ($l0 + 7) & 0xFFFFFFFF; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l1 + 4; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l1 = unpack('V', $__astroPHP_M, $t51)[1];
$t52 = $l2 + 28; $t53 = 1; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l2 + 24; $t55 = 1111095; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l2 + 20; $t57 = 5; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l2 + 16; $t59 = 1114108; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l2 + 12; $t61 = 1; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l2 + 8; $t63 = 1111095; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l2; $t65 = 12884901888; if ($t64 < 0 || $t64 + 8 > $__astroPHP_N) __oob($t64);
__st64($__astroPHP_M, $t64, $t65);
$l3 = ($l2 + 8) & 0xFFFFFFFF;
$l4 = 0;
$l1 = ($l1 + $l0) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l1;
$l0 = 3;
$l6 = 0;
do {
$l4 = $l4;
$t66 = ($l4 === 3);
if ($t66) { break 1; }
$l0 = ($l4 + 1) & 0xFFFFFFFF;
$l6 = ($l3 + (($l4 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t67 = $l6 + 4; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$l1 = unpack('V', $__astroPHP_M, $t67)[1];
$t68 = $l6; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$l6 = unpack('V', $__astroPHP_M, $t68)[1];
} while (false);
$l1 = $l1;
$l0 = $l0;
$l6 = $l6;
$t69 = ($l6 === 0);
if ($t69) { break 4; }
do {
$t70 = ($l1 === 0);
if ($t70) { break 1; }
__copy($__astroPHP_M, $l5, $l6, $l1);
} while (false);
$l4 = $l0;
$l1 = ($l5 + $l1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1781::f1781($l1, 7);
$t71 = $l1 + 8; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$l0 = unpack('V', $__astroPHP_M, $t71)[1];
$t72 = $l1 + 8; $t73 = ($l0 + 7) & 0xFFFFFFFF; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$__astroPHP_M[$t72] = chr($t73 & 255); $__astroPHP_M[$t72 + 1] = chr(($t73 >> 8) & 255); $__astroPHP_M[$t72 + 2] = chr(($t73 >> 16) & 255); $__astroPHP_M[$t72 + 3] = chr(($t73 >> 24) & 255);
$t74 = $l1 + 4; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$l1 = unpack('V', $__astroPHP_M, $t74)[1];
$t75 = $l2 + 28; $t76 = 1; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255); $__astroPHP_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroPHP_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroPHP_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l2 + 24; $t78 = 1111095; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$__astroPHP_M[$t77] = chr($t78 & 255); $__astroPHP_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroPHP_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroPHP_M[$t77 + 3] = chr(($t78 >> 24) & 255);
$t79 = $l2 + 20; $t80 = 5; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$__astroPHP_M[$t79] = chr($t80 & 255); $__astroPHP_M[$t79 + 1] = chr(($t80 >> 8) & 255); $__astroPHP_M[$t79 + 2] = chr(($t80 >> 16) & 255); $__astroPHP_M[$t79 + 3] = chr(($t80 >> 24) & 255);
$t81 = $l2 + 16; $t82 = 1116070; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$__astroPHP_M[$t81] = chr($t82 & 255); $__astroPHP_M[$t81 + 1] = chr(($t82 >> 8) & 255); $__astroPHP_M[$t81 + 2] = chr(($t82 >> 16) & 255); $__astroPHP_M[$t81 + 3] = chr(($t82 >> 24) & 255);
$t83 = $l2 + 12; $t84 = 1; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$__astroPHP_M[$t83] = chr($t84 & 255); $__astroPHP_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroPHP_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroPHP_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l2 + 8; $t86 = 1111095; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$__astroPHP_M[$t85] = chr($t86 & 255); $__astroPHP_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroPHP_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroPHP_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l2; $t88 = 12884901888; if ($t87 < 0 || $t87 + 8 > $__astroPHP_N) __oob($t87);
__st64($__astroPHP_M, $t87, $t88);
$l3 = ($l2 + 8) & 0xFFFFFFFF;
$l4 = 0;
$l1 = ($l1 + $l0) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l1;
$l0 = 3;
$l6 = 0;
do {
$l4 = $l4;
$t89 = ($l4 === 3);
if ($t89) { break 1; }
$l0 = ($l4 + 1) & 0xFFFFFFFF;
$l6 = ($l3 + (($l4 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t90 = $l6 + 4; if ($t90 < 0 || $t90 + 4 > $__astroPHP_N) __oob($t90);
$l1 = unpack('V', $__astroPHP_M, $t90)[1];
$t91 = $l6; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$l6 = unpack('V', $__astroPHP_M, $t91)[1];
} while (false);
$l1 = $l1;
$l0 = $l0;
$l6 = $l6;
$t92 = ($l6 === 0);
if ($t92) { break 3; }
do {
$t93 = ($l1 === 0);
if ($t93) { break 1; }
__copy($__astroPHP_M, $l5, $l6, $l1);
} while (false);
$l4 = $l0;
$l1 = ($l5 + $l1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1781::f1781($l1, 13);
$t94 = $l1 + 8; if ($t94 < 0 || $t94 + 4 > $__astroPHP_N) __oob($t94);
$l0 = unpack('V', $__astroPHP_M, $t94)[1];
$t95 = $l1 + 8; $t96 = ($l0 + 13) & 0xFFFFFFFF; if ($t95 < 0 || $t95 + 4 > $__astroPHP_N) __oob($t95);
$__astroPHP_M[$t95] = chr($t96 & 255); $__astroPHP_M[$t95 + 1] = chr(($t96 >> 8) & 255); $__astroPHP_M[$t95 + 2] = chr(($t96 >> 16) & 255); $__astroPHP_M[$t95 + 3] = chr(($t96 >> 24) & 255);
$t97 = $l1 + 4; if ($t97 < 0 || $t97 + 4 > $__astroPHP_N) __oob($t97);
$l1 = unpack('V', $__astroPHP_M, $t97)[1];
$t98 = $l2 + 28; $t99 = 1; if ($t98 < 0 || $t98 + 4 > $__astroPHP_N) __oob($t98);
$__astroPHP_M[$t98] = chr($t99 & 255); $__astroPHP_M[$t98 + 1] = chr(($t99 >> 8) & 255); $__astroPHP_M[$t98 + 2] = chr(($t99 >> 16) & 255); $__astroPHP_M[$t98 + 3] = chr(($t99 >> 24) & 255);
$t100 = $l2 + 24; $t101 = 1111095; if ($t100 < 0 || $t100 + 4 > $__astroPHP_N) __oob($t100);
$__astroPHP_M[$t100] = chr($t101 & 255); $__astroPHP_M[$t100 + 1] = chr(($t101 >> 8) & 255); $__astroPHP_M[$t100 + 2] = chr(($t101 >> 16) & 255); $__astroPHP_M[$t100 + 3] = chr(($t101 >> 24) & 255);
$t102 = $l2 + 20; $t103 = 11; if ($t102 < 0 || $t102 + 4 > $__astroPHP_N) __oob($t102);
$__astroPHP_M[$t102] = chr($t103 & 255); $__astroPHP_M[$t102 + 1] = chr(($t103 >> 8) & 255); $__astroPHP_M[$t102 + 2] = chr(($t103 >> 16) & 255); $__astroPHP_M[$t102 + 3] = chr(($t103 >> 24) & 255);
$t104 = $l2 + 16; $t105 = 1116075; if ($t104 < 0 || $t104 + 4 > $__astroPHP_N) __oob($t104);
$__astroPHP_M[$t104] = chr($t105 & 255); $__astroPHP_M[$t104 + 1] = chr(($t105 >> 8) & 255); $__astroPHP_M[$t104 + 2] = chr(($t105 >> 16) & 255); $__astroPHP_M[$t104 + 3] = chr(($t105 >> 24) & 255);
$t106 = $l2 + 12; $t107 = 1; if ($t106 < 0 || $t106 + 4 > $__astroPHP_N) __oob($t106);
$__astroPHP_M[$t106] = chr($t107 & 255); $__astroPHP_M[$t106 + 1] = chr(($t107 >> 8) & 255); $__astroPHP_M[$t106 + 2] = chr(($t107 >> 16) & 255); $__astroPHP_M[$t106 + 3] = chr(($t107 >> 24) & 255);
$t108 = $l2 + 8; $t109 = 1111095; if ($t108 < 0 || $t108 + 4 > $__astroPHP_N) __oob($t108);
$__astroPHP_M[$t108] = chr($t109 & 255); $__astroPHP_M[$t108 + 1] = chr(($t109 >> 8) & 255); $__astroPHP_M[$t108 + 2] = chr(($t109 >> 16) & 255); $__astroPHP_M[$t108 + 3] = chr(($t109 >> 24) & 255);
$t110 = $l2; $t111 = 12884901888; if ($t110 < 0 || $t110 + 8 > $__astroPHP_N) __oob($t110);
__st64($__astroPHP_M, $t110, $t111);
$l3 = ($l2 + 8) & 0xFFFFFFFF;
$l4 = 0;
$l1 = ($l1 + $l0) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l1;
$l0 = 3;
$l6 = 0;
do {
$l4 = $l4;
$t112 = ($l4 === 3);
if ($t112) { break 1; }
$l0 = ($l4 + 1) & 0xFFFFFFFF;
$l6 = ($l3 + (($l4 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t113 = $l6 + 4; if ($t113 < 0 || $t113 + 4 > $__astroPHP_N) __oob($t113);
$l1 = unpack('V', $__astroPHP_M, $t113)[1];
$t114 = $l6; if ($t114 < 0 || $t114 + 4 > $__astroPHP_N) __oob($t114);
$l6 = unpack('V', $__astroPHP_M, $t114)[1];
} while (false);
$l1 = $l1;
$l0 = $l0;
$l6 = $l6;
$t115 = ($l6 === 0);
if ($t115) { break 2; }
do {
$t116 = ($l1 === 0);
if ($t116) { break 1; }
__copy($__astroPHP_M, $l5, $l6, $l1);
} while (false);
$l4 = $l0;
$l1 = ($l5 + $l1) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__astroPHP_G0 = ($l2 + 32) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
