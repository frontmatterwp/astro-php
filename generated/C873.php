<?php
namespace AstroPHP\Internal\Generated;
final class C873 {
public static function f873($l0, $l1, $l2) {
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
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l3 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
C874::f874(($l3 + 56) & 0xFFFFFFFF, $l0, $l1, $l2);
$t0 = $l3 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l4 = unpack('V', $__astroPHP_M, $t0)[1];
do {
do {
do {
do {
$t1 = $l3 + 60; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$t2 = ord($__astroPHP_M[$t1]);
if ($t2) { break 1; }
C875::f875(($l3 + 64) & 0xFFFFFFFF, $l0, $l2);
$t3 = $l3 + 84; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l5 = unpack('V', $__astroPHP_M, $t3)[1];
do {
$t4 = $l3 + 80; if ($t4 < 0 || $t4 + 4 > $__astroPHP_N) __oob($t4);
$t5 = (((unpack('V', $__astroPHP_M, $t4)[1]) & 1) === 0);
if ($t5) { break 1; }
$t6 = $l3 + 88; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l1 = unpack('V', $__astroPHP_M, $t6)[1];
$l2 = ($l4 + 8) & 0xFFFFFFFF;
C1504::f1504(($l3 + 16) & 0xFFFFFFFF, $l2);
$t7 = $l3 + 20; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l4 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = $l3 + 16; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l6 = unpack('V', $__astroPHP_M, $t8)[1];
C1504::f1504(($l3 + 8) & 0xFFFFFFFF, $l2);
$t9 = $l3 + 8; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = $l3 + 12; if ($t10 < 0 || $t10 + 4 > $__astroPHP_N) __oob($t10);
$t11 = $l0 + 304; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$t12 = $l0 + 308; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
C1741::f1741($l3, unpack('V', $__astroPHP_M, $t9)[1], unpack('V', $__astroPHP_M, $t10)[1], unpack('V', $__astroPHP_M, $t11)[1], unpack('V', $__astroPHP_M, $t12)[1]);
$t13 = $l3; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$t14 = $l3 + 4; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = C876::f876($l6, $l4, $l5, $l1, unpack('V', $__astroPHP_M, $t13)[1], unpack('V', $__astroPHP_M, $t14)[1]);
$t16 = C146::f146($l0, $t15);
$l0 = $t16;
break 4;
} while (false);
$t17 = $l3 + 76; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l7 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l3 + 72; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l2 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = $l3 + 68; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l6 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = $l3 + 64; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l8 = unpack('V', $__astroPHP_M, $t20)[1];
$l9 = $l5;
do {
$l10 = ($l4 + 8) & 0xFFFFFFFF;
$l11 = ($l5 + 8) & 0xFFFFFFFF;
$t21 = C877::f877($l10, $l11);
$t22 = ($t21 === 0);
if ($t22) { break 1; }
$l2 = $l2;
$l6 = $l6;
$l8 = $l8;
$l7 = $l7;
$l5 = $l9;
break 3;
} while (false);
C1504::f1504(($l3 + 48) & 0xFFFFFFFF, $l10);
$t23 = $l3 + 52; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l9 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = $l3 + 48; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$l12 = unpack('V', $__astroPHP_M, $t24)[1];
C1504::f1504(($l3 + 40) & 0xFFFFFFFF, $l11);
$t25 = $l3 + 44; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l11 = unpack('V', $__astroPHP_M, $t25)[1];
$t26 = $l3 + 40; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$l13 = unpack('V', $__astroPHP_M, $t26)[1];
C1504::f1504(($l3 + 32) & 0xFFFFFFFF, $l10);
$t27 = $l3 + 32; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = $l3 + 36; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$t29 = $l0 + 304; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$t30 = $l0 + 308; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
C1741::f1741(($l3 + 24) & 0xFFFFFFFF, unpack('V', $__astroPHP_M, $t27)[1], unpack('V', $__astroPHP_M, $t28)[1], unpack('V', $__astroPHP_M, $t29)[1], unpack('V', $__astroPHP_M, $t30)[1]);
$t31 = $l3 + 24; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = $l3 + 28; if ($t32 < 0 || $t32 + 4 > $__astroPHP_N) __oob($t32);
$t33 = C876::f876($l12, $l9, $l13, $l11, unpack('V', $__astroPHP_M, $t31)[1], unpack('V', $__astroPHP_M, $t32)[1]);
$l10 = $t33;
do {
$t34 = $l0 + 328; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l9 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = $l0 + 320; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = ($l9 !== (unpack('V', $__astroPHP_M, $t35)[1]));
if ($t36) { break 1; }
C201::f201(($l0 + 320) & 0xFFFFFFFF);
} while (false);
$t37 = $l0 + 324; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$t38 = (((unpack('V', $__astroPHP_M, $t37)[1]) + (($l9 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); $t39 = $l10; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l0 + 328; $t41 = ($l9 + 1) & 0xFFFFFFFF; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$__astroPHP_M[$t40] = chr($t41 & 255); $__astroPHP_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroPHP_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroPHP_M[$t40 + 3] = chr(($t41 >> 24) & 255);
$l2 = $l2;
$l6 = $l6;
$l8 = $l8;
$l7 = $l7;
$l5 = $l5;
break 2;
} while (false);
$l6 = 0;
$l2 = $l6;
$l6 = $l6;
$l8 = 4;
$t42 = $l0 + 544; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$l7 = unpack('V', $__astroPHP_M, $t42)[1];
$l5 = 0;
} while (false);
$l5 = $l5;
$l7 = $l7;
$l8 = $l8;
$l6 = $l6;
$l9 = $l2;
$t43 = $l0 + 548; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$l10 = unpack('V', $__astroPHP_M, $t43)[1];
do {
do {
$t44 = $l0 + 544; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l12 = unpack('V', $__astroPHP_M, $t44)[1];
$t45 = $l12 + 8; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l2 = unpack('V', $__astroPHP_M, $t45)[1];
$t46 = $l2 + 16; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$l11 = unpack('V', $__astroPHP_M, $t46)[1];
$t47 = ($l11 >= 36);
if ($t47) { break 1; }
$l0 = 0;
break 2;
} while (false);
$l0 = 0;
$l11 = (($l11 + 4294967260) & 0xFFFFFFFF) & 4294967292;
$t48 = $l2; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$t49 = ($l11 < (unpack('V', $__astroPHP_M, $t48)[1]));
if ($t49) { break 1; }
$t50 = $l2 + 16; $t51 = $l11; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$l0 = $l11;
} while (false);
$l2 = $l0;
$l0 = $l2;
do {
$t52 = $l2;
if ($t52) { break 1; }
$t53 = C1786::f1786($l12, 4, 36);
$l0 = $t53;
} while (false);
$l0 = $l0;
$t54 = ($l0 === 0);
if ($t54) { break 2; }
$t55 = $l0 + 32; $t56 = 4294967295; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
$t57 = $l0 + 28; $t58 = $l5; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$__astroPHP_M[$t57] = chr($t58 & 255); $__astroPHP_M[$t57 + 1] = chr(($t58 >> 8) & 255); $__astroPHP_M[$t57 + 2] = chr(($t58 >> 16) & 255); $__astroPHP_M[$t57 + 3] = chr(($t58 >> 24) & 255);
$t59 = $l0 + 24; $t60 = $l7; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$__astroPHP_M[$t59] = chr($t60 & 255); $__astroPHP_M[$t59 + 1] = chr(($t60 >> 8) & 255); $__astroPHP_M[$t59 + 2] = chr(($t60 >> 16) & 255); $__astroPHP_M[$t59 + 3] = chr(($t60 >> 24) & 255);
$t61 = $l0 + 20; $t62 = $l9; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$__astroPHP_M[$t61] = chr($t62 & 255); $__astroPHP_M[$t61 + 1] = chr(($t62 >> 8) & 255); $__astroPHP_M[$t61 + 2] = chr(($t62 >> 16) & 255); $__astroPHP_M[$t61 + 3] = chr(($t62 >> 24) & 255);
$t63 = $l0 + 16; $t64 = $l6; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$__astroPHP_M[$t63] = chr($t64 & 255); $__astroPHP_M[$t63 + 1] = chr(($t64 >> 8) & 255); $__astroPHP_M[$t63 + 2] = chr(($t64 >> 16) & 255); $__astroPHP_M[$t63 + 3] = chr(($t64 >> 24) & 255);
$t65 = $l0 + 12; $t66 = $l8; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$__astroPHP_M[$t65] = chr($t66 & 255); $__astroPHP_M[$t65 + 1] = chr(($t66 >> 8) & 255); $__astroPHP_M[$t65 + 2] = chr(($t66 >> 16) & 255); $__astroPHP_M[$t65 + 3] = chr(($t66 >> 24) & 255);
$t67 = $l0 + 8; $t68 = $l4; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$__astroPHP_M[$t67] = chr($t68 & 255); $__astroPHP_M[$t67 + 1] = chr(($t68 >> 8) & 255); $__astroPHP_M[$t67 + 2] = chr(($t68 >> 16) & 255); $__astroPHP_M[$t67 + 3] = chr(($t68 >> 24) & 255);
$t69 = $l0 + 4; $t70 = $l10; if ($t69 < 0 || $t69 + 4 > $__astroPHP_N) __oob($t69);
$__astroPHP_M[$t69] = chr($t70 & 255); $__astroPHP_M[$t69 + 1] = chr(($t70 >> 8) & 255); $__astroPHP_M[$t69 + 2] = chr(($t70 >> 16) & 255); $__astroPHP_M[$t69 + 3] = chr(($t70 >> 24) & 255);
$t71 = $l0; $t72 = $l1; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$__astroPHP_M[$t71] = chr($t72 & 255); $__astroPHP_M[$t71 + 1] = chr(($t72 >> 8) & 255); $__astroPHP_M[$t71 + 2] = chr(($t72 >> 16) & 255); $__astroPHP_M[$t71 + 3] = chr(($t72 >> 24) & 255);
$l0 = $l0;
} while (false);
$__astroPHP_G0 = ($l3 + 96) & 0xFFFFFFFF;
$s0 = $l0;
return $s0;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
