<?php
namespace AstroPHP\Internal\Generated;
final class C500 {
public static function f500($l0, $l1, $l2, $l3, $l4, $l5) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l6 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l6;
do {
do {
$t0 = $l4;
if ($t0) { break 1; }
$t1 = $l6 + 36; $t2 = $l2; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l6 + 32; $t4 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l6 + 28; $t6 = 4294967295; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$__astroPHP_M[$t5] = chr($t6 & 255); $__astroPHP_M[$t5 + 1] = chr(($t6 >> 8) & 255); $__astroPHP_M[$t5 + 2] = chr(($t6 >> 16) & 255); $__astroPHP_M[$t5 + 3] = chr(($t6 >> 24) & 255);
break 2;
} while (false);
C1735::f1735(($l6 + 64) & 0xFFFFFFFF, 95, $l1, $l2);
C137::f137(($l6 + 28) & 0xFFFFFFFF, $l1, $l2, ($l6 + 64) & 0xFFFFFFFF, 1, 0);
} while (false);
$l2 = 2;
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
$t7 = (($l3 & 255) + 4294967147) & 0xFFFFFFFF;
if ($t7 === 0) { break 2; } elseif ($t7 === 1) { break 1; } elseif ($t7 === 2) { break 6; } elseif ($t7 === 3) { break 3; } elseif ($t7 === 4) { break 5; } else { break 1; }
} while (false);
C1867::f1867(1078912, 40, 1095920);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t8 = $l6 + 28; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = ((unpack('V', $__astroPHP_M, $t8)[1]) === 4294967295);
if ($t9) { break 1; }
do {
do {
$t10 = $l6 + 36; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$l2 = unpack('V', $__astroPHP_M, $t10)[1];
$t11 = $l5 + 8; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l3 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = $l3 + 16; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l4 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = ($l2 <= $l4);
if ($t13) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l4 = ($l4 - $l2) & 0xFFFFFFFF;
$t14 = $l3; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = ($l4 < (unpack('V', $__astroPHP_M, $t14)[1]));
if ($t15) { break 1; }
$t16 = $l3 + 16; $t17 = $l4; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$l1 = $l4;
} while (false);
$t18 = $l6 + 32; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l4 = unpack('V', $__astroPHP_M, $t18)[1];
$l3 = $l1;
$l1 = $l3;
do {
$t19 = $l3;
if ($t19) { break 1; }
$t20 = C1786::f1786($l5, 1, $l2);
$l1 = $t20;
} while (false);
$l1 = $l1;
$t21 = ($l1 === 0);
if ($t21) { break 3; }
$t22 = ($l2 === 0);
if ($t22) { break 6; }
__copy($__astroPHP_M, $l1, $l4, $l2);
break 6;
} while (false);
$t23 = $l6 + 32; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l1 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = $l6 + 36; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l2 = unpack('V', $__astroPHP_M, $t24)[1];
break 6;
} while (false);
$l2 = 8;
break 3;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = 16;
} while (false);
$l4 = $l2;
C1591::f1591(($l6 + 16) & 0xFFFFFFFF, ($l6 + 28) & 0xFFFFFFFF);
$t25 = $l6 + 16; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l1 = unpack('V', $__astroPHP_M, $t25)[1];
do {
do {
$t26 = $l6 + 20; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l2 = unpack('V', $__astroPHP_M, $t26)[1];
$t27 = ($l2 > 2);
if ($t27) { break 1; }
$l3 = (int)(($l2 === 2));
break 2;
} while (false);
$t28 = $l1 + 2; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$l3 = (int)((__s32((__s8_32(ord($__astroPHP_M[$t28])))) > __s32(4294967231)));
} while (false);
do {
do {
do {
$l7 = $l3;
$t29 = ($l7 === 0);
if ($t29) { break 1; }
$l1 = ($l1 + 2) & 0xFFFFFFFF;
$l3 = ($l2 + 4294967294) & 0xFFFFFFFF;
C1783::f1783(($l6 + 8) & 0xFFFFFFFF, $l1, $l3, 45);
do {
do {
$t30 = $l6 + 8; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l2 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = $l2;
if ($t31) { break 1; }
$l8 = 2;
$l3 = $l3;
$l2 = $l1;
break 2;
} while (false);
$t32 = $l6 + 12; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$l9 = unpack('V', $__astroPHP_M, $t32)[1];
$l8 = 0;
$t33 = C1129::f1129($l2, $l9, 43);
$l10 = $t33;
$l3 = ($l10) ? $l3 : $l9;
$l2 = ($l10) ? (($l7) ? $l1 : 0) : $l2;
} while (false);
$l7 = $l8;
C1026::f1026(($l6 + 64) & 0xFFFFFFFF, $l2, $l3, $l4);
$t34 = $l6 + 69; if ($t34 < 0 || $t34 + 2 > $__astroPHP_N) __oob($t34);
$l10 = (ord($__astroPHP_M[$t34]) | (ord($__astroPHP_M[$t34 + 1]) << 8));
$t35 = (($l6 + 71) & 0xFFFFFFFF); if ($t35 < 0 || $t35 + 1 > $__astroPHP_N) __oob($t35);
$l11 = ord($__astroPHP_M[$t35]);
$t36 = $l6 + 68; if ($t36 < 0 || $t36 + 1 > $__astroPHP_N) __oob($t36);
$l8 = ord($__astroPHP_M[$t36]);
$t37 = $l6 + 72; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l9 = unpack('V', $__astroPHP_M, $t37)[1];
$l1 = 0;
do {
do {
do {
do {
$t38 = $l6 + 64; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l2 = unpack('V', $__astroPHP_M, $t38)[1];
$l12 = (int)(($l2 === 4294967294));
$l2 = ($l12) ? 4294967294 : $l2;
$t39 = ($l2 + 2) & 0xFFFFFFFF;
if ($t39 === 0) { break 4; } elseif ($t39 === 1) { break 2; } else { break 1; }
} while (false);
$l3 = (int)(($l9 === 0));
break 2;
} while (false);
$l3 = $l8 ^ 1;
} while (false);
$l1 = ($l12) ? 0 : ((($l11 << (24 & 31)) & 0xFFFFFFFF) | (($l10 << (8 & 31)) & 0xFFFFFFFF));
$l3 = ($l3 & 1) ? 1 : $l7;
$l4 = $l9;
} while (false);
$l4 = $l4;
$l3 = $l3;
$l1 = $l1;
$t40 = ($l2 === 4294967294);
if ($t40) { break 2; }
$t41 = $l6 + 52; $t42 = $l3; if ($t41 < 0 || $t41 + 1 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255);
$t43 = $l6 + 48; $t44 = $l4; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$t45 = $l6 + 40; $t46 = $l2; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255); $__astroPHP_M[$t45 + 1] = chr(($t46 >> 8) & 255); $__astroPHP_M[$t45 + 2] = chr(($t46 >> 16) & 255); $__astroPHP_M[$t45 + 3] = chr(($t46 >> 24) & 255);
$t47 = $l6 + 44; $t48 = $l1 | $l8; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
$t49 = $l6 + 76; $t50 = $l5; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$__astroPHP_M[$t49] = chr($t50 & 255); $__astroPHP_M[$t49 + 1] = chr(($t50 >> 8) & 255); $__astroPHP_M[$t49 + 2] = chr(($t50 >> 16) & 255); $__astroPHP_M[$t49 + 3] = chr(($t50 >> 24) & 255);
$t51 = $l6 + 72; $t52 = 1; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroPHP_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroPHP_M[$t51 + 3] = chr(($t52 >> 24) & 255);
$t53 = $l6 + 64; $t54 = 4294967297; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
__st64($__astroPHP_M, $t53, $t54);
$t55 = $l6 + 60; $t56 = 23; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l6 + 56; $t58 = ($l6 + 40) & 0xFFFFFFFF; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = C1870::f1870(($l6 + 64) & 0xFFFFFFFF, 1101536, 1049731, ($l6 + 56) & 0xFFFFFFFF);
$t60 = $t59;
if ($t60) { break 3; }
$t61 = $l6 + 64; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$l2 = unpack('V', $__astroPHP_M, $t61)[1];
$t62 = $l6 + 68; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$l1 = unpack('V', $__astroPHP_M, $t62)[1];
do {
$t63 = $l6 + 40; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$t64 = ((unpack('V', $__astroPHP_M, $t63)[1]) === 4294967295);
if ($t64) { break 1; }
C132::f132(($l6 + 40) & 0xFFFFFFFF);
C1024::f1024(($l6 + 40) & 0xFFFFFFFF);
} while (false);
$l3 = $l2;
$l1 = ($l1 - $l2) & 0xFFFFFFFF;
$l4 = $l1;
$l2 = $l2;
$l1 = $l1;
$t65 = $l6 + 28; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$t66 = ((unpack('V', $__astroPHP_M, $t65)[1]) !== 4294967295);
if ($t66) { break 6; }
break 7;
} while (false);
C1898::f1898($l1, $l2, 2, $l2, 1095872);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t67 = $l6 + 64; $t68 = $l8; if ($t67 < 0 || $t67 + 1 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255);
C1904::f1904(1079948, 43, ($l6 + 64) & 0xFFFFFFFF, 1079992, 1095888);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1904::f1904(1079948, 43, ($l6 + 95) & 0xFFFFFFFF, 1080072, 1095904);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = $l1;
$l2 = $l2;
} while (false);
$l1 = $l1;
$l3 = $l1;
$l5 = $l2;
$l4 = $l5;
$l2 = $l1;
$l1 = $l5;
$t69 = $l6 + 28; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$t70 = ((unpack('V', $__astroPHP_M, $t69)[1]) === 4294967295);
if ($t70) { break 2; }
} while (false);
C132::f132(($l6 + 28) & 0xFFFFFFFF);
C106::f106(($l6 + 28) & 0xFFFFFFFF);
$l2 = $l3;
$l1 = $l4;
} while (false);
$t71 = $l0 + 4; $t72 = $l1; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255); $__astroPHP_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroPHP_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroPHP_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$t73 = $l0; $t74 = $l2; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$__astroPHP_M[$t73] = chr($t74 & 255); $__astroPHP_M[$t73 + 1] = chr(($t74 >> 8) & 255); $__astroPHP_M[$t73 + 2] = chr(($t74 >> 16) & 255); $__astroPHP_M[$t73 + 3] = chr(($t74 >> 24) & 255);
$__astroPHP_G0 = ($l6 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
