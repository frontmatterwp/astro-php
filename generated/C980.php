<?php
namespace AstroPHP\Internal\Generated;
final class C980 {
public static function f980($l0, $l1, $l2) {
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
$l3 = ($__astroPHP_G0 - 16) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = ($l4 === 4294967295);
if ($t1) { break 1; }
$t2 = $l1 + 8; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l5 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l1 + 4; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l6 = unpack('V', $__astroPHP_M, $t3)[1];
break 2;
} while (false);
do {
$t4 = $l1 + 4; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = ((unpack('V', $__astroPHP_M, $t4)[1]) === 1);
if ($t5) { break 1; }
$l5 = 0;
$l6 = 4;
break 2;
} while (false);
$l5 = 1;
$l6 = ($l1 + 8) & 0xFFFFFFFF;
} while (false);
$l7 = $l6;
$l5 = $l5;
do {
do {
$t6 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l8 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = ($l8 === 4294967295);
if ($t7) { break 1; }
$t8 = $l2 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l6 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l2 + 4; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l9 = unpack('V', $__astroPHP_M, $t9)[1];
break 2;
} while (false);
do {
$t10 = $l2 + 4; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = ((unpack('V', $__astroPHP_M, $t10)[1]) === 1);
if ($t11) { break 1; }
$l6 = 0;
$l9 = 4;
break 2;
} while (false);
$l6 = 1;
$l9 = ($l2 + 8) & 0xFFFFFFFF;
} while (false);
$l9 = $l9;
$l6 = $l6;
do {
do {
do {
$t12 = ($l5 === 0);
if ($t12) { break 1; }
$t13 = $l6;
if ($t13) { break 2; }
} while (false);
$t14 = 0 + 1105360; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = $l0 + 8; $t16 = unpack('V', $__astroPHP_M, $t14)[1]; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = 0 + 1105352; if ($t17 < 0 || $t17 + 8 > $__astroPHP_N) __oob($t17);
$t18 = $l0; $t19 = unpack('P', $__astroPHP_M, $t17)[1]; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
__st64($__astroPHP_M, $t18, $t19);
break 2;
} while (false);
do {
$t20 = ($l6 === 1);
if ($t20) { break 1; }
do {
do {
do {
do {
do {
do {
do {
$t21 = ($l5 !== 1);
if ($t21) { break 1; }
$t22 = $l7; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l9 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = $l2 + 8; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l1 = unpack('V', $__astroPHP_M, $t23)[1];
do {
do {
$t24 = ($l8 === 4294967295);
if ($t24) { break 1; }
$t25 = $l2 + 4; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l4 = unpack('V', $__astroPHP_M, $t25)[1];
$l2 = $l1;
$l6 = 4294967295;
do {
do {
$t26 = $l1;
if ($t26 === 0) { break 11; } elseif ($t26 === 1) { break 1; } else { break 2; }
} while (false);
$t27 = $l4; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l5 = unpack('V', $__astroPHP_M, $t27)[1];
$l2 = 1;
break 3;
} while (false);
do {
do {
do {
$t28 = $l1;
if ($t28) { break 1; }
$l2 = 4;
$l5 = 0;
break 2;
} while (false);
C87::f87();
do {
$l5 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$t29 = C83::f83($l5, 4);
$l2 = $t29;
$t30 = $l2;
if ($t30) { break 1; }
$l2 = $l5;
$l5 = 4;
$l6 = 1;
break 3;
} while (false);
$l2 = $l2;
$l5 = $l1;
} while (false);
$l6 = 0;
} while (false);
$l7 = $l5;
$l2 = $l2;
$t31 = $l6;
if ($t31) { break 4; }
do {
$t32 = $l1;
if ($t32) { break 1; }
$l5 = 0;
break 9;
} while (false);
$l5 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$t33 = ($l5 === 0);
if ($t33) { break 7; }
__copy($__astroPHP_M, $l2, $l4, $l5);
break 7;
} while (false);
$l5 = $l1;
$t34 = $l2 + 4; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l2 = unpack('V', $__astroPHP_M, $t34)[1];
} while (false);
$l6 = 4294967295;
break 7;
} while (false);
$l2 = ($l6 + $l5) & 0xFFFFFFFF;
$l1 = ($l2 + 1) & 0xFFFFFFFF;
$t35 = ($l2 > 1073741822);
if ($t35) { break 2; }
$l10 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$t36 = ($l10 > 2147483644);
if ($t36) { break 2; }
do {
$t37 = $l10;
if ($t37) { break 1; }
$l4 = 0;
$l8 = 0;
$l2 = 4;
break 4;
} while (false);
C87::f87();
$l4 = 4;
$l8 = 1;
$l2 = $l10;
$t38 = C86::f86($l10, 4);
$l10 = $t38;
$t39 = ($l10 === 0);
if ($t39) { break 3; }
$l4 = $l1;
$l8 = 0;
$l2 = $l10;
break 3;
} while (false);
C1851::f1851($l7, $l2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = 0;
$l8 = 1;
} while (false);
$l2 = $l2;
$l4 = $l4;
do {
$t40 = $l8;
if ($t40) { break 1; }
$t41 = $l3 + 12; $t42 = $l1; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255); $__astroPHP_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroPHP_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroPHP_M[$t41 + 3] = chr(($t42 >> 24) & 255);
$t43 = $l3 + 8; $t44 = $l2; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l3 + 4; $t46 = $l4; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
C994::f994($l2, $l1, $l7, $l5, $l9, $l6);
C984::f984(($l3 + 4) & 0xFFFFFFFF);
$t47 = $l3 + 12; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$t48 = $l0 + 8; $t49 = unpack('V', $__astroPHP_M, $t47)[1]; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255); $__astroPHP_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroPHP_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroPHP_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l3 + 4; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
$t51 = $l0; $t52 = unpack('P', $__astroPHP_M, $t50)[1]; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
__st64($__astroPHP_M, $t51, $t52);
break 6;
} while (false);
C1851::f1851($l4, $l2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = $l1;
} while (false);
$l2 = $l2;
$l6 = $l7;
} while (false);
$t53 = $l3 + 12; $t54 = $l5; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l3 + 8; $t56 = $l2; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l3 + 4; $t58 = $l6; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
C985::f985(($l3 + 4) & 0xFFFFFFFF, $l9);
$t59 = $l3 + 12; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$t60 = $l0 + 8; $t61 = unpack('V', $__astroPHP_M, $t59)[1]; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l3 + 4; if ($t62 < 0 || $t62 + 8 > $__astroPHP_N) __oob($t62);
$t63 = $l0; $t64 = unpack('P', $__astroPHP_M, $t62)[1]; if ($t63 < 0 || $t63 + 8 > $__astroPHP_N) __oob($t63);
__st64($__astroPHP_M, $t63, $t64);
break 2;
} while (false);
$t65 = $l9; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$l9 = unpack('V', $__astroPHP_M, $t65)[1];
$t66 = $l1 + 8; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$l2 = unpack('V', $__astroPHP_M, $t66)[1];
do {
do {
do {
do {
do {
do {
$t67 = ($l4 === 4294967295);
if ($t67) { break 1; }
$t68 = $l1 + 4; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$l4 = unpack('V', $__astroPHP_M, $t68)[1];
$l1 = $l2;
$l6 = 4294967295;
do {
do {
$t69 = $l2;
if ($t69 === 0) { break 8; } elseif ($t69 === 1) { break 1; } else { break 2; }
} while (false);
$t70 = $l4; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$l5 = unpack('V', $__astroPHP_M, $t70)[1];
$l1 = 1;
break 3;
} while (false);
do {
do {
do {
$t71 = $l2;
if ($t71) { break 1; }
$l1 = 4;
$l5 = 0;
break 2;
} while (false);
C87::f87();
do {
$l5 = ($l2 << (2 & 31)) & 0xFFFFFFFF;
$t72 = C83::f83($l5, 4);
$l1 = $t72;
$t73 = $l1;
if ($t73) { break 1; }
$l1 = $l5;
$l5 = 4;
$l6 = 1;
break 3;
} while (false);
$l1 = $l1;
$l5 = $l2;
} while (false);
$l6 = 0;
} while (false);
$l7 = $l5;
$l1 = $l1;
$t74 = $l6;
if ($t74) { break 3; }
do {
$t75 = $l2;
if ($t75) { break 1; }
$l5 = 0;
break 6;
} while (false);
$l5 = ($l2 << (2 & 31)) & 0xFFFFFFFF;
$t76 = ($l5 === 0);
if ($t76) { break 4; }
__copy($__astroPHP_M, $l1, $l4, $l5);
break 4;
} while (false);
$l5 = $l2;
$t77 = $l1 + 4; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$l1 = unpack('V', $__astroPHP_M, $t77)[1];
} while (false);
$l6 = 4294967295;
break 4;
} while (false);
C1851::f1851($l7, $l1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = $l2;
} while (false);
$l1 = $l1;
$l6 = $l7;
} while (false);
$t78 = $l3 + 12; $t79 = $l5; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255); $__astroPHP_M[$t78 + 1] = chr(($t79 >> 8) & 255); $__astroPHP_M[$t78 + 2] = chr(($t79 >> 16) & 255); $__astroPHP_M[$t78 + 3] = chr(($t79 >> 24) & 255);
$t80 = $l3 + 8; $t81 = $l1; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255); $__astroPHP_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroPHP_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroPHP_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = $l3 + 4; $t83 = $l6; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$__astroPHP_M[$t82] = chr($t83 & 255); $__astroPHP_M[$t82 + 1] = chr(($t83 >> 8) & 255); $__astroPHP_M[$t82 + 2] = chr(($t83 >> 16) & 255); $__astroPHP_M[$t82 + 3] = chr(($t83 >> 24) & 255);
C985::f985(($l3 + 4) & 0xFFFFFFFF, $l9);
$t84 = $l3 + 12; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$t85 = $l0 + 8; $t86 = unpack('V', $__astroPHP_M, $t84)[1]; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$__astroPHP_M[$t85] = chr($t86 & 255); $__astroPHP_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroPHP_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroPHP_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l3 + 4; if ($t87 < 0 || $t87 + 8 > $__astroPHP_N) __oob($t87);
$t88 = $l0; $t89 = unpack('P', $__astroPHP_M, $t87)[1]; if ($t88 < 0 || $t88 + 8 > $__astroPHP_N) __oob($t88);
__st64($__astroPHP_M, $t88, $t89);
} while (false);
$__astroPHP_G0 = ($l3 + 16) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
