<?php
namespace AstroPHP\Internal\Generated;
final class C649 {
public static function f649($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__astroPHP_G0 - 80) & 0xFFFFFFFF;
$__astroPHP_G0 = $l2;
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l3 = ((unpack('P', $__astroPHP_M, $t0)[1]) & 0xFFFFFFFF);
$t1 = (($l3 & 255) !== 160);
if ($t1) { break 1; }
C539::f539($l2, $l1);
$t2 = $l2 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l1 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l2; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$l3 = ord($__astroPHP_M[$t3]);
$l4 = 0;
break 2;
} while (false);
do {
do {
$t4 = (((($l3 + 107) & 0xFFFFFFFF) & 255) < 11);
if ($t4) { break 1; }
do {
do {
$l4 = $l3 & 255;
$t5 = ($l4 === 108);
if ($t5) { break 1; }
$t6 = ($l4 === 166);
if ($t6) { break 2; }
C515::f515(($l2 + 48) & 0xFFFFFFFF, $l1);
do {
do {
$t7 = $l1 + 544; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l5 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l5 + 8; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l3 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l3 + 16; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l4 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = ($l4 >= 24);
if ($t10) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l4 = (($l4 + 4294967272) & 0xFFFFFFFF) & 4294967292;
$t11 = $l3; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = ($l4 < (unpack('V', $__astroPHP_M, $t11)[1]));
if ($t12) { break 1; }
$t13 = $l3 + 16; $t14 = $l4; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$__astroPHP_M[$t13] = chr($t14 & 255); $__astroPHP_M[$t13 + 1] = chr(($t14 >> 8) & 255); $__astroPHP_M[$t13 + 2] = chr(($t14 >> 16) & 255); $__astroPHP_M[$t13 + 3] = chr(($t14 >> 24) & 255);
$l1 = $l4;
} while (false);
$l3 = $l1;
$l1 = $l3;
do {
$t15 = $l3;
if ($t15) { break 1; }
$t16 = C1786::f1786($l5, 4, 24);
$l1 = $t16;
} while (false);
$l1 = $l1;
$t17 = ($l1 === 0);
if ($t17) { break 4; }
$t18 = $l2 + 64; if ($t18 < 0 || $t18 + 8 > $__astroPHP_N) __oob($t18);
$t19 = $l1 + 16; $t20 = unpack('P', $__astroPHP_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
__st64($__astroPHP_M, $t19, $t20);
$t21 = $l2 + 56; if ($t21 < 0 || $t21 + 8 > $__astroPHP_N) __oob($t21);
$t22 = $l1 + 8; $t23 = unpack('P', $__astroPHP_M, $t21)[1]; if ($t22 < 0 || $t22 + 8 > $__astroPHP_N) __oob($t22);
__st64($__astroPHP_M, $t22, $t23);
$t24 = $l2 + 48; if ($t24 < 0 || $t24 + 8 > $__astroPHP_N) __oob($t24);
$t25 = $l1; $t26 = unpack('P', $__astroPHP_M, $t24)[1]; if ($t25 < 0 || $t25 + 8 > $__astroPHP_N) __oob($t25);
__st64($__astroPHP_M, $t25, $t26);
$l1 = $l1;
$l3 = 64;
$l4 = 0;
break 5;
} while (false);
do {
$t27 = (((($l3 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t27) { break 1; }
$t28 = $l1 + 298; if ($t28 < 0 || $t28 + 1 > $__astroPHP_N) __oob($t28);
$t29 = (((ord($__astroPHP_M[$t28])) & 1) === 0);
if ($t29) { break 1; }
$t30 = $l1 + 288; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
$l6 = unpack('P', $__astroPHP_M, $t30)[1];
C150::f150($l1, ($l6 & 0xFFFFFFFF), ((__shru64($l6, 32)) & 0xFFFFFFFF));
} while (false);
$t31 = $l1 + 292; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = $l1 + 548; $t33 = unpack('V', $__astroPHP_M, $t31)[1]; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255); $__astroPHP_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroPHP_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroPHP_M[$t32 + 3] = chr(($t33 >> 24) & 255);
C151::f151(($l2 + 48) & 0xFFFFFFFF, $l1);
$t34 = $l2 + 48; if ($t34 < 0 || $t34 + 8 > $__astroPHP_N) __oob($t34);
$l6 = unpack('P', $__astroPHP_M, $t34)[1];
$t35 = $l2 + 56; if ($t35 < 0 || $t35 + 8 > $__astroPHP_N) __oob($t35);
$t36 = $l1 + 296; $t37 = unpack('P', $__astroPHP_M, $t35)[1]; if ($t36 < 0 || $t36 + 8 > $__astroPHP_N) __oob($t36);
__st64($__astroPHP_M, $t36, $t37);
$t38 = $l1 + 288; $t39 = $l6; if ($t38 < 0 || $t38 + 8 > $__astroPHP_N) __oob($t38);
__st64($__astroPHP_M, $t38, $t39);
$t40 = $l1 + 553; if ($t40 < 0 || $t40 + 1 > $__astroPHP_N) __oob($t40);
$l3 = ord($__astroPHP_M[$t40]);
$t41 = $l1 + 553; $t42 = $l3 | 1; if ($t41 < 0 || $t41 + 1 > $__astroPHP_N) __oob($t41);
$__astroPHP_M[$t41] = chr($t42 & 255);
C177::f177(($l2 + 16) & 0xFFFFFFFF, $l1, 1);
$t43 = $l2 + 20; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l4 = unpack('V', $__astroPHP_M, $t43)[1];
$t44 = $l2 + 16; if ($t44 < 0 || $t44 + 1 > $__astroPHP_N) __oob($t44);
$l5 = ord($__astroPHP_M[$t44]);
$t45 = $l1 + 553; $t46 = $l3; if ($t45 < 0 || $t45 + 1 > $__astroPHP_N) __oob($t45);
$__astroPHP_M[$t45] = chr($t46 & 255);
do {
$t47 = $l1 + 296; if ($t47 < 0 || $t47 + 1 > $__astroPHP_N) __oob($t47);
$t48 = ((ord($__astroPHP_M[$t47])) === 131);
if ($t48) { break 1; }
C149::f149($l1, 131);
} while (false);
$t49 = $l1 + 292; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$t50 = $l1 + 548; $t51 = unpack('V', $__astroPHP_M, $t49)[1]; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
C151::f151(($l2 + 48) & 0xFFFFFFFF, $l1);
$t52 = $l2 + 48; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
$l6 = unpack('P', $__astroPHP_M, $t52)[1];
$t53 = $l2 + 56; if ($t53 < 0 || $t53 + 8 > $__astroPHP_N) __oob($t53);
$t54 = $l1 + 296; $t55 = unpack('P', $__astroPHP_M, $t53)[1]; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
__st64($__astroPHP_M, $t54, $t55);
$t56 = $l1 + 288; $t57 = $l6; if ($t56 < 0 || $t56 + 8 > $__astroPHP_N) __oob($t56);
__st64($__astroPHP_M, $t56, $t57);
$l1 = $l4;
$l3 = $l5;
$l4 = 1;
break 4;
} while (false);
C550::f550(($l2 + 24) & 0xFFFFFFFF, $l1);
$t58 = $l2 + 32; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$t59 = $l2 + 36; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$t60 = $l2 + 24; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$t61 = $l2 + 28; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$t62 = C706::f706(unpack('V', $__astroPHP_M, $t58)[1], unpack('V', $__astroPHP_M, $t59)[1], unpack('V', $__astroPHP_M, $t60)[1], unpack('V', $__astroPHP_M, $t61)[1]);
$l4 = $t62;
do {
$t63 = $l1 + 328; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$l3 = unpack('V', $__astroPHP_M, $t63)[1];
$t64 = $l1 + 320; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$t65 = ($l3 !== (unpack('V', $__astroPHP_M, $t64)[1]));
if ($t65) { break 1; }
C201::f201(($l1 + 320) & 0xFFFFFFFF);
} while (false);
$t66 = $l1 + 324; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$t67 = (((unpack('V', $__astroPHP_M, $t66)[1]) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t68 = $l4; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroPHP_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroPHP_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l1 + 328; $t70 = ($l3 + 1) & 0xFFFFFFFF; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = C255::f255($l1, ($l2 + 24) & 0xFFFFFFFF);
$l1 = $t71;
$l3 = 65;
$l4 = 0;
break 3;
} while (false);
C539::f539(($l2 + 8) & 0xFFFFFFFF, $l1);
$t72 = $l2 + 12; if ($t72 < 0 || $t72 + 4 > $__astroPHP_N) __oob($t72);
$l1 = unpack('V', $__astroPHP_M, $t72)[1];
$t73 = $l2 + 8; if ($t73 < 0 || $t73 + 1 > $__astroPHP_N) __oob($t73);
$l3 = ord($__astroPHP_M[$t73]);
$l4 = 0;
break 2;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t74 = $l0 + 8; $t75 = $l4; if ($t74 < 0 || $t74 + 1 > $__astroPHP_N) __oob($t74);
$__astroPHP_M[$t74] = chr($t75 & 255);
$t76 = $l0 + 4; $t77 = $l1; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255); $__astroPHP_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroPHP_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroPHP_M[$t76 + 3] = chr(($t77 >> 24) & 255);
$t78 = $l0; $t79 = $l3; if ($t78 < 0 || $t78 + 1 > $__astroPHP_N) __oob($t78);
$__astroPHP_M[$t78] = chr($t79 & 255);
$__astroPHP_G0 = ($l2 + 80) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
