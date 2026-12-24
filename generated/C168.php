<?php
namespace AstroPHP\Internal\Generated;
final class C168 {
public static function f168($l0, $l1, $l2) {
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
$l3 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
C429::f429(($l3 + 48) & 0xFFFFFFFF, $l2);
$t0 = $l3 + 52; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l3 + 60; $t2 = $l4; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l3 + 48; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l5 = ord($__astroPHP_M[$t3]);
$t4 = $l3 + 56; $t5 = $l5; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$__astroPHP_M[$t4] = chr($t5 & 255);
$l6 = $l5;
$l7 = $l4;
do {
do {
do {
do {
do {
$t6 = ($l5 + 4294967232) & 0xFFFFFFFF;
if ($t6 === 0) { break 4; } elseif ($t6 === 1) { break 1; } else { break 2; }
} while (false);
do {
do {
$t7 = $l7 + 8; if ($t7 < 0 || $t7 + 1 > $__astroPHP_N) __oob($t7);
$t8 = ((ord($__astroPHP_M[$t7])) + 4294967282) & 0xFFFFFFFF;
if ($t8 === 0) { break 2; } elseif ($t8 === 1) { break 4; } elseif ($t8 === 2) { break 4; } elseif ($t8 === 3) { break 4; } elseif ($t8 === 4) { break 4; } elseif ($t8 === 5) { break 4; } elseif ($t8 === 6) { break 4; } elseif ($t8 === 7) { break 4; } elseif ($t8 === 8) { break 4; } elseif ($t8 === 9) { break 4; } elseif ($t8 === 10) { break 4; } elseif ($t8 === 11) { break 4; } elseif ($t8 === 12) { break 4; } elseif ($t8 === 13) { break 4; } elseif ($t8 === 14) { break 4; } elseif ($t8 === 15) { break 4; } elseif ($t8 === 16) { break 4; } elseif ($t8 === 17) { break 4; } elseif ($t8 === 18) { break 1; } else { break 4; }
} while (false);
$t9 = $l7 + 12; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l8 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l8 + 8; if ($t10 < 0 || $t10 + 1 > $__astroPHP_N) __oob($t10);
$t11 = ord($__astroPHP_M[$t10]);
if ($t11) { break 3; }
$t12 = $l8 + 12; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l8 = unpack('V', $__astroPHP_M, $t12)[1];
$t13 = $l8 + 12; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = ((unpack('V', $__astroPHP_M, $t13)[1]) !== 5);
if ($t14) { break 3; }
$t15 = $l8 + 8; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l8 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = $l8; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = (($l8 + 4) & 0xFFFFFFFF); if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$t18 = ((unpack('V', $__astroPHP_M, $t16)[1]) ^ 1634890305) | ((ord($__astroPHP_M[$t17])) ^ 121);
if ($t18) { break 3; }
} while (false);
do {
$t19 = $l1; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l8 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = $l8; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = ((unpack('V', $__astroPHP_M, $t20)[1]) === 0);
if ($t21) { break 1; }
$t22 = $l8 + 8; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l9 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = $l8 + 4; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l10 = unpack('V', $__astroPHP_M, $t23)[1];
C1504::f1504(($l3 + 40) & 0xFFFFFFFF, ($l3 + 56) & 0xFFFFFFFF);
$t24 = $l3 + 40; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = $l3 + 44; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = C430::f430($l10, $l9, unpack('V', $__astroPHP_M, $t24)[1], unpack('V', $__astroPHP_M, $t25)[1]);
$l10 = $t26;
do {
$t27 = $l2 + 328; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$l9 = unpack('V', $__astroPHP_M, $t27)[1];
$t28 = $l2 + 320; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = ($l9 !== (unpack('V', $__astroPHP_M, $t28)[1]));
if ($t29) { break 1; }
C201::f201(($l2 + 320) & 0xFFFFFFFF);
} while (false);
$t30 = $l2 + 324; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$t31 = (((unpack('V', $__astroPHP_M, $t30)[1]) + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t32 = $l10; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l2 + 328; $t34 = ($l9 + 1) & 0xFFFFFFFF; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
} while (false);
C1504::f1504(($l3 + 32) & 0xFFFFFFFF, ($l3 + 56) & 0xFFFFFFFF);
$t35 = $l3 + 32; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
$t36 = $l8 + 4; $t37 = unpack('P', $__astroPHP_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
__st64($__astroPHP_M, $t36, $t37);
$t38 = $l8; $t39 = 1; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
break 2;
} while (false);
do {
$t40 = ($l5 !== 24);
if ($t40) { break 1; }
$t41 = $l7 + 44; if ($t41 < 0 || $t41 + 1 > $__astroPHP_N) __oob($t41);
$t42 = ((ord($__astroPHP_M[$t41])) === 1);
if ($t42) { break 2; }
} while (false);
$t43 = $l1 + 4; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l8 = unpack('V', $__astroPHP_M, $t43)[1];
$t44 = $l8; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$t45 = ((unpack('V', $__astroPHP_M, $t44)[1]) !== 1);
if ($t45) { break 1; }
$t46 = $l8 + 8; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l9 = unpack('V', $__astroPHP_M, $t46)[1];
$t47 = $l8 + 4; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l8 = unpack('V', $__astroPHP_M, $t47)[1];
C1504::f1504(($l3 + 24) & 0xFFFFFFFF, ($l3 + 56) & 0xFFFFFFFF);
$t48 = $l3 + 24; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$t49 = $l3 + 28; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$t50 = C431::f431(unpack('V', $__astroPHP_M, $t48)[1], unpack('V', $__astroPHP_M, $t49)[1], $l8, $l9);
$l9 = $t50;
do {
$t51 = $l2 + 328; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$l8 = unpack('V', $__astroPHP_M, $t51)[1];
$t52 = $l2 + 320; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$t53 = ($l8 !== (unpack('V', $__astroPHP_M, $t52)[1]));
if ($t53) { break 1; }
C201::f201(($l2 + 320) & 0xFFFFFFFF);
} while (false);
$t54 = $l2 + 324; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$t55 = (((unpack('V', $__astroPHP_M, $t54)[1]) + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t56 = $l9; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l2 + 328; $t58 = ($l8 + 1) & 0xFFFFFFFF; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
} while (false);
do {
$t59 = ($l5 === 24);
if ($t59) { break 1; }
$t60 = ($l5 === 64);
if ($t60) { break 2; }
break 3;
} while (false);
$t61 = $l7 + 44; if ($t61 < 0 || $t61 + 1 > $__astroPHP_N) __oob($t61);
$t62 = ((ord($__astroPHP_M[$t61])) !== 1);
if ($t62) { break 2; }
} while (false);
do {
$t63 = $l1; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l5 = unpack('V', $__astroPHP_M, $t63)[1];
$t64 = $l5; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$t65 = ((unpack('V', $__astroPHP_M, $t64)[1]) === 0);
if ($t65) { break 1; }
$t66 = $l5 + 8; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$l7 = unpack('V', $__astroPHP_M, $t66)[1];
$t67 = $l5 + 4; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$l5 = unpack('V', $__astroPHP_M, $t67)[1];
C1504::f1504(($l3 + 16) & 0xFFFFFFFF, ($l3 + 56) & 0xFFFFFFFF);
$t68 = $l3 + 16; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$t69 = $l3 + 20; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$t70 = C432::f432(unpack('V', $__astroPHP_M, $t68)[1], unpack('V', $__astroPHP_M, $t69)[1], $l5, $l7);
$l7 = $t70;
do {
$t71 = $l2 + 328; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$l5 = unpack('V', $__astroPHP_M, $t71)[1];
$t72 = $l2 + 320; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$t73 = ($l5 !== (unpack('V', $__astroPHP_M, $t72)[1]));
if ($t73) { break 1; }
C201::f201(($l2 + 320) & 0xFFFFFFFF);
} while (false);
$t74 = $l2 + 324; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$t75 = (((unpack('V', $__astroPHP_M, $t74)[1]) + (($l5 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t76 = $l7; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$__astroPHP_M[$t75] = chr($t76 & 255); $__astroPHP_M[$t75 + 1] = chr(($t76 >> 8) & 255); $__astroPHP_M[$t75 + 2] = chr(($t76 >> 16) & 255); $__astroPHP_M[$t75 + 3] = chr(($t76 >> 24) & 255);
$t77 = $l2 + 328; $t78 = ($l5 + 1) & 0xFFFFFFFF; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$__astroPHP_M[$t77] = chr($t78 & 255); $__astroPHP_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroPHP_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroPHP_M[$t77 + 3] = chr(($t78 >> 24) & 255);
} while (false);
C1504::f1504(($l3 + 8) & 0xFFFFFFFF, ($l3 + 56) & 0xFFFFFFFF);
$t79 = $l1 + 4; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$l5 = unpack('V', $__astroPHP_M, $t79)[1];
$t80 = $l3 + 8; if ($t80 < 0 || $t80 + 8 > $__astroPHP_N) __oob($t80);
$t81 = $l5 + 4; $t82 = unpack('P', $__astroPHP_M, $t80)[1]; if ($t81 < 0 || $t81 + 8 > $__astroPHP_N) __oob($t81);
__st64($__astroPHP_M, $t81, $t82);
$t83 = $l5; $t84 = 1; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$__astroPHP_M[$t83] = chr($t84 & 255); $__astroPHP_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroPHP_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroPHP_M[$t83 + 3] = chr(($t84 >> 24) & 255);
} while (false);
$t85 = $l0; $t86 = $l6; if ($t85 < 0 || $t85 + 1 > $__astroPHP_N) __oob($t85);
$__astroPHP_M[$t85] = chr($t86 & 255);
$t87 = $l0 + 4; $t88 = $l4; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$__astroPHP_M[$t87] = chr($t88 & 255); $__astroPHP_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroPHP_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroPHP_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$__astroPHP_G0 = ($l3 + 64) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
