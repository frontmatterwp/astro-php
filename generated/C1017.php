<?php
namespace AstroPHP\Internal\Generated;
final class C1017 {
public static function f1017($l0, $l1, $l2, $l3, $l4) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l5 = ($__astroPHP_G0 - 208) & 0xFFFFFFFF;
$__astroPHP_G0 = $l5;
$l4 = $l4 >> (1 & 31);
C1014::f1014(($l5 + 24) & 0xFFFFFFFF, $l1, $l4);
$t0 = $l5 + 44; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$t1 = $l5 + 16; $t2 = unpack('V', $__astroPHP_M, $t0)[1]; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l5 + 36; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$t4 = $l5 + 8; $t5 = unpack('P', $__astroPHP_M, $t3)[1]; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
__st64($__astroPHP_M, $t4, $t5);
C1014::f1014(($l5 + 48) & 0xFFFFFFFF, $l2, $l4);
C1014::f1014(($l5 + 72) & 0xFFFFFFFF, $l3, $l4);
$t6 = $l5 + 92; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l1 = unpack('V', $__astroPHP_M, $t6)[1];
$t7 = $l5 + 88; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l6 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l5 + 84; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l7 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l5 + 80; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l2 = unpack('V', $__astroPHP_M, $t9)[1];
$l3 = $l2;
$t10 = $l5 + 76; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l8 = unpack('V', $__astroPHP_M, $t10)[1];
$l9 = $l8;
$l10 = 4294967295;
do {
do {
do {
$t11 = $l5 + 72; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l11 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = ($l11 === 4294967295);
if ($t12) { break 1; }
$l9 = $l2;
$l10 = 4294967295;
do {
do {
$t13 = $l2;
if ($t13 === 0) { break 3; } elseif ($t13 === 1) { break 1; } else { break 2; }
} while (false);
$t14 = $l8; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l3 = unpack('V', $__astroPHP_M, $t14)[1];
$l9 = 1;
$l10 = 4294967295;
break 2;
} while (false);
do {
do {
do {
$t15 = $l2;
if ($t15) { break 1; }
$l3 = 4;
$l9 = 0;
break 2;
} while (false);
C87::f87();
do {
$l9 = ($l2 << (2 & 31)) & 0xFFFFFFFF;
$t16 = C83::f83($l9, 4);
$l3 = $t16;
$t17 = $l3;
if ($t17) { break 1; }
$l3 = $l9;
$l9 = 4;
$l10 = 1;
break 3;
} while (false);
$l3 = $l3;
$l9 = $l2;
} while (false);
$l10 = 0;
} while (false);
$l12 = $l9;
$l9 = $l3;
$t18 = $l10;
if ($t18) { break 2; }
do {
do {
$t19 = $l2;
if ($t19) { break 1; }
$l3 = 0;
break 2;
} while (false);
do {
$l3 = ($l2 << (2 & 31)) & 0xFFFFFFFF;
$t20 = ($l3 === 0);
if ($t20) { break 1; }
__copy($__astroPHP_M, $l9, $l8, $l3);
} while (false);
$l3 = $l2;
} while (false);
$l9 = $l9;
$l10 = $l12;
} while (false);
$t21 = $l5 + 204; $t22 = $l3; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$__astroPHP_M[$t21] = chr($t22 & 255); $__astroPHP_M[$t21 + 1] = chr(($t22 >> 8) & 255); $__astroPHP_M[$t21 + 2] = chr(($t22 >> 16) & 255); $__astroPHP_M[$t21 + 3] = chr(($t22 >> 24) & 255);
$t23 = $l5 + 200; $t24 = $l9; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$__astroPHP_M[$t23] = chr($t24 & 255); $__astroPHP_M[$t23 + 1] = chr(($t24 >> 8) & 255); $__astroPHP_M[$t23 + 2] = chr(($t24 >> 16) & 255); $__astroPHP_M[$t23 + 3] = chr(($t24 >> 24) & 255);
$t25 = $l5 + 196; $t26 = $l10; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
do {
do {
$t27 = ($l7 !== 4294967295);
if ($t27) { break 1; }
$l3 = $l1;
$l9 = $l6;
$l10 = 4294967295;
break 2;
} while (false);
$l9 = $l1;
$l10 = 4294967295;
do {
do {
$t28 = $l1;
if ($t28 === 0) { break 3; } elseif ($t28 === 1) { break 1; } else { break 2; }
} while (false);
$t29 = $l6; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$l3 = unpack('V', $__astroPHP_M, $t29)[1];
$l9 = 1;
$l10 = 4294967295;
break 2;
} while (false);
do {
do {
do {
$t30 = $l1;
if ($t30) { break 1; }
$l3 = 4;
$l9 = 0;
break 2;
} while (false);
C87::f87();
do {
$l9 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$t31 = C83::f83($l9, 4);
$l3 = $t31;
$t32 = $l3;
if ($t32) { break 1; }
$l3 = $l9;
$l9 = 4;
$l10 = 1;
break 3;
} while (false);
$l3 = $l3;
$l9 = $l1;
} while (false);
$l10 = 0;
} while (false);
$l12 = $l9;
$l9 = $l3;
$t33 = $l10;
if ($t33) { break 3; }
do {
do {
$t34 = $l1;
if ($t34) { break 1; }
$l3 = 0;
break 2;
} while (false);
do {
$l3 = ($l1 << (2 & 31)) & 0xFFFFFFFF;
$t35 = ($l3 === 0);
if ($t35) { break 1; }
__copy($__astroPHP_M, $l9, $l6, $l3);
} while (false);
$l3 = $l1;
} while (false);
$l9 = $l9;
$l10 = $l12;
} while (false);
$t36 = $l5 + 80; $t37 = $l3; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l5 + 76; $t39 = $l9; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l5 + 72; $t41 = $l10; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
C1018::f1018(($l5 + 112) & 0xFFFFFFFF, ($l5 + 24) & 0xFFFFFFFF, ($l5 + 8) & 0xFFFFFFFF, ($l5 + 48) & 0xFFFFFFFF, ($l5 + 196) & 0xFFFFFFFF, ($l5 + 72) & 0xFFFFFFFF, $l4);
$t42 = $l5 + 132; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = $l5 + 104; $t44 = unpack('V', $__astroPHP_M, $t42)[1]; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l5 + 124; if ($t45 < 0 || $t45 + 8 > $__astroPHP_N) __oob($t45);
$t46 = $l5 + 96; $t47 = unpack('P', $__astroPHP_M, $t45)[1]; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
__st64($__astroPHP_M, $t46, $t47);
C1014::f1014(($l5 + 148) & 0xFFFFFFFF, ($l5 + 96) & 0xFFFFFFFF, $l4);
$t48 = $l5 + 168; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$t49 = $l5 + 144; $t50 = unpack('V', $__astroPHP_M, $t48)[1]; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l5 + 160; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
$t52 = $l5 + 136; $t53 = unpack('P', $__astroPHP_M, $t51)[1]; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
__st64($__astroPHP_M, $t52, $t53);
$t54 = $l5 + 204; $t55 = $l2; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
$t56 = $l5 + 200; $t57 = $l8; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l5 + 196; $t59 = $l11; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255); $__astroPHP_M[$t58 + 1] = chr(($t59 >> 8) & 255); $__astroPHP_M[$t58 + 2] = chr(($t59 >> 16) & 255); $__astroPHP_M[$t58 + 3] = chr(($t59 >> 24) & 255);
$t60 = $l5 + 80; $t61 = $l1; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l5 + 76; $t63 = $l6; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255); $__astroPHP_M[$t62 + 1] = chr(($t63 >> 8) & 255); $__astroPHP_M[$t62 + 2] = chr(($t63 >> 16) & 255); $__astroPHP_M[$t62 + 3] = chr(($t63 >> 24) & 255);
$t64 = $l5 + 72; $t65 = $l7; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
C1018::f1018(($l5 + 172) & 0xFFFFFFFF, ($l5 + 148) & 0xFFFFFFFF, ($l5 + 136) & 0xFFFFFFFF, ((($l5 + 48) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF, ($l5 + 196) & 0xFFFFFFFF, ($l5 + 72) & 0xFFFFFFFF, $l4);
C1016::f1016($l0, ($l5 + 112) & 0xFFFFFFFF, ($l5 + 172) & 0xFFFFFFFF, $l4);
$l4 = ((($l5 + 172) & 0xFFFFFFFF) + 12) & 0xFFFFFFFF;
$t66 = $l4 + 8; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$t67 = $l0 + 20; $t68 = unpack('V', $__astroPHP_M, $t66)[1]; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroPHP_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroPHP_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l4; if ($t69 < 0 || $t69 + 8 > $__astroPHP_N) __oob($t69);
$t70 = $l0 + 12; $t71 = unpack('P', $__astroPHP_M, $t69)[1]; if ($t70 < 0 || $t70 + 8 > $__astroPHP_N) __oob($t70);
__st64($__astroPHP_M, $t70, $t71);
do {
$t72 = $l5 + 112; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l4 = unpack('V', $__astroPHP_M, $t72)[1];
$t73 = ((($l4 + 4294967295) & 0xFFFFFFFF) > 4294967293);
if ($t73) { break 1; }
$t74 = $l5 + 116; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
C84::f84(unpack('V', $__astroPHP_M, $t74)[1], ($l4 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
$__astroPHP_G0 = ($l5 + 208) & 0xFFFFFFFF;
return;
} while (false);
C1851::f1851($l12, $l9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1851::f1851($l12, $l9);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
