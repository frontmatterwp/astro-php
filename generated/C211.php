<?php
namespace AstroPHP\Internal\Generated;
final class C211 {
public static function f211($l0) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l1 = 0;
$l2 = 0;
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
$l1 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l1;
$t0 = $l0 + 312; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 312; $t2 = 0; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$__astroPHP_M[$t1] = chr($t2 & 255); $__astroPHP_M[$t1 + 1] = chr(($t2 >> 8) & 255); $__astroPHP_M[$t1 + 2] = chr(($t2 >> 16) & 255); $__astroPHP_M[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0 + 296; if ($t3 < 0 || $t3 + 8 > $__astroPHP_N) __oob($t3);
$l9 = unpack('P', $__astroPHP_M, $t3)[1];
$t4 = $l1 + 56; $t5 = $l9; if ($t4 < 0 || $t4 + 8 > $__astroPHP_N) __oob($t4);
__st64($__astroPHP_M, $t4, $t5);
$t6 = $l0 + 288; if ($t6 < 0 || $t6 + 8 > $__astroPHP_N) __oob($t6);
$l10 = unpack('P', $__astroPHP_M, $t6)[1];
$t7 = $l1 + 48; $t8 = $l10; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
__st64($__astroPHP_M, $t7, $t8);
$t9 = $l0 + 72; if ($t9 < 0 || $t9 + 8 > $__astroPHP_N) __oob($t9);
$t10 = $l1 + 8; $t11 = unpack('P', $__astroPHP_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroPHP_N) __oob($t10);
__st64($__astroPHP_M, $t10, $t11);
$t12 = $l0 + 64; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$t13 = $l1; $t14 = unpack('P', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$t15 = $l0 + 328; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$l3 = unpack('V', $__astroPHP_M, $t15)[1];
$t16 = $l1 + 76; $t17 = $l3; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$__astroPHP_M[$t16] = chr($t17 & 255); $__astroPHP_M[$t16 + 1] = chr(($t17 >> 8) & 255); $__astroPHP_M[$t16 + 2] = chr(($t17 >> 16) & 255); $__astroPHP_M[$t16 + 3] = chr(($t17 >> 24) & 255);
$t18 = $l0 + 548; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$l4 = unpack('V', $__astroPHP_M, $t18)[1];
$t19 = $l1 + 72; $t20 = $l4; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255); $__astroPHP_M[$t19 + 1] = chr(($t20 >> 8) & 255); $__astroPHP_M[$t19 + 2] = chr(($t20 >> 16) & 255); $__astroPHP_M[$t19 + 3] = chr(($t20 >> 24) & 255);
$t21 = $l0 + 206; if ($t21 < 0 || $t21 + 2 > $__astroPHP_N) __oob($t21);
$t22 = $l1 + 36; $t23 = (ord($__astroPHP_M[$t21]) | (ord($__astroPHP_M[$t21 + 1]) << 8)); if ($t22 < 0 || $t22 + 2 > $__astroPHP_N) __oob($t22);
$__astroPHP_M[$t22] = chr($t23 & 255); $__astroPHP_M[$t22 + 1] = chr(($t23 >> 8) & 255);
$t24 = $l0 + 36; if ($t24 < 0 || $t24 + 4 > $__astroPHP_N) __oob($t24);
$t25 = $l1 + 32; $t26 = unpack('V', $__astroPHP_M, $t24)[1]; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$__astroPHP_M[$t25] = chr($t26 & 255); $__astroPHP_M[$t25 + 1] = chr(($t26 >> 8) & 255); $__astroPHP_M[$t25 + 2] = chr(($t26 >> 16) & 255); $__astroPHP_M[$t25 + 3] = chr(($t26 >> 24) & 255);
$t27 = $l0 + 56; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$t28 = $l1 + 28; $t29 = unpack('V', $__astroPHP_M, $t27)[1]; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$__astroPHP_M[$t28] = chr($t29 & 255); $__astroPHP_M[$t28 + 1] = chr(($t29 >> 8) & 255); $__astroPHP_M[$t28 + 2] = chr(($t29 >> 16) & 255); $__astroPHP_M[$t28 + 3] = chr(($t29 >> 24) & 255);
$t30 = $l0 + 160; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l5 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = $l1 + 20; $t32 = $l5; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$__astroPHP_M[$t31] = chr($t32 & 255); $__astroPHP_M[$t31 + 1] = chr(($t32 >> 8) & 255); $__astroPHP_M[$t31 + 2] = chr(($t32 >> 16) & 255); $__astroPHP_M[$t31 + 3] = chr(($t32 >> 24) & 255);
$t33 = $l1 + 16; $t34 = ($l5) ? 2147483649 : 2147483648; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l0 + 316; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l6 = unpack('V', $__astroPHP_M, $t35)[1];
$t36 = $l1 + 68; $t37 = $l6; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l1 + 64; $t39 = $l2; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
do {
$t40 = (((($l9 & 0xFFFFFFFF)) & 255) !== 39);
if ($t40) { break 1; }
do {
$t41 = $l0 + 298; if ($t41 < 0 || $t41 + 1 > $__astroPHP_N) __oob($t41);
$t42 = ((ord($__astroPHP_M[$t41])) !== 1);
if ($t42) { break 1; }
C150::f150($l0, ($l10 & 0xFFFFFFFF), ((__shru64($l10, 32)) & 0xFFFFFFFF));
} while (false);
$t43 = $l0 + 292; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = $l0 + 548; $t45 = unpack('V', $__astroPHP_M, $t43)[1]; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$__astroPHP_M[$t44] = chr($t45 & 255); $__astroPHP_M[$t44 + 1] = chr(($t45 >> 8) & 255); $__astroPHP_M[$t44 + 2] = chr(($t45 >> 16) & 255); $__astroPHP_M[$t44 + 3] = chr(($t45 >> 24) & 255);
C151::f151(($l1 + 80) & 0xFFFFFFFF, $l0);
$t46 = $l1 + 80; if ($t46 < 0 || $t46 + 8 > $__astroPHP_N) __oob($t46);
$l11 = unpack('P', $__astroPHP_M, $t46)[1];
$t47 = $l1 + 88; if ($t47 < 0 || $t47 + 8 > $__astroPHP_N) __oob($t47);
$t48 = $l0 + 296; $t49 = unpack('P', $__astroPHP_M, $t47)[1]; if ($t48 < 0 || $t48 + 8 > $__astroPHP_N) __oob($t48);
__st64($__astroPHP_M, $t48, $t49);
$t50 = $l0 + 288; $t51 = $l11; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
__st64($__astroPHP_M, $t50, $t51);
} while (false);
do {
do {
$t52 = $l0 + 296; if ($t52 < 0 || $t52 + 8 > $__astroPHP_N) __oob($t52);
$l11 = unpack('P', $__astroPHP_M, $t52)[1];
$t53 = (($l11 & 256) === 0);
if ($t53) { break 1; }
$l5 = 0;
break 2;
} while (false);
$t54 = $l0 + 288; if ($t54 < 0 || $t54 + 8 > $__astroPHP_N) __oob($t54);
$l12 = unpack('P', $__astroPHP_M, $t54)[1];
do {
do {
$l7 = ($l11 & 0xFFFFFFFF);
$t55 = (((($l7 + 4294967292) & 0xFFFFFFFF) & 255) > 87);
if ($t55) { break 1; }
$t56 = C212::f212($l7);
$t57 = ($t56 === 0);
if ($t57) { break 2; }
} while (false);
$l8 = $l7 & 255;
$t58 = ($l8 === 88);
if ($t58) { break 1; }
$l5 = 0;
$t59 = ($l8 !== 5);
if ($t59) { break 2; }
} while (false);
do {
$t60 = (((($l7 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t60) { break 1; }
$t61 = $l0 + 298; if ($t61 < 0 || $t61 + 1 > $__astroPHP_N) __oob($t61);
$t62 = (((ord($__astroPHP_M[$t61])) & 1) === 0);
if ($t62) { break 1; }
C150::f150($l0, ($l12 & 0xFFFFFFFF), ((__shru64($l12, 32)) & 0xFFFFFFFF));
} while (false);
$t63 = $l0 + 292; if ($t63 < 0 || $t63 + 4 > $__astroPHP_N) __oob($t63);
$t64 = $l0 + 548; $t65 = unpack('V', $__astroPHP_M, $t63)[1]; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
C151::f151(($l1 + 80) & 0xFFFFFFFF, $l0);
$t66 = $l1 + 80; if ($t66 < 0 || $t66 + 8 > $__astroPHP_N) __oob($t66);
$l11 = unpack('P', $__astroPHP_M, $t66)[1];
$t67 = $l1 + 88; if ($t67 < 0 || $t67 + 8 > $__astroPHP_N) __oob($t67);
$l12 = unpack('P', $__astroPHP_M, $t67)[1];
$t68 = $l0 + 296; $t69 = $l12; if ($t68 < 0 || $t68 + 8 > $__astroPHP_N) __oob($t68);
__st64($__astroPHP_M, $t68, $t69);
$t70 = $l0 + 288; $t71 = $l11; if ($t70 < 0 || $t70 + 8 > $__astroPHP_N) __oob($t70);
__st64($__astroPHP_M, $t70, $t71);
$l5 = (int)((((($l12 & 0xFFFFFFFF)) & 255) === 148));
} while (false);
$l8 = $l5;
$l7 = ($l0 + 312) & 0xFFFFFFFF;
C207::f207($l0, $l1);
$t72 = $l0 + 296; $t73 = $l9; if ($t72 < 0 || $t72 + 8 > $__astroPHP_N) __oob($t72);
__st64($__astroPHP_M, $t72, $t73);
$t74 = $l0 + 288; $t75 = $l10; if ($t74 < 0 || $t74 + 8 > $__astroPHP_N) __oob($t74);
__st64($__astroPHP_M, $t74, $t75);
$t76 = $l0 + 548; $t77 = $l4; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$__astroPHP_M[$t76] = chr($t77 & 255); $__astroPHP_M[$t76 + 1] = chr(($t77 >> 8) & 255); $__astroPHP_M[$t76 + 2] = chr(($t77 >> 16) & 255); $__astroPHP_M[$t76 + 3] = chr(($t77 >> 24) & 255);
do {
$t78 = $l0 + 328; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$l4 = unpack('V', $__astroPHP_M, $t78)[1];
$t79 = ($l4 < $l3);
if ($t79) { break 1; }
$t80 = $l0 + 328; $t81 = $l3; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$__astroPHP_M[$t80] = chr($t81 & 255); $__astroPHP_M[$t80 + 1] = chr(($t81 >> 8) & 255); $__astroPHP_M[$t80 + 2] = chr(($t81 >> 16) & 255); $__astroPHP_M[$t80 + 3] = chr(($t81 >> 24) & 255);
$t82 = ($l4 === $l3);
if ($t82) { break 1; }
$t83 = $l0 + 324; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$l5 = ((unpack('V', $__astroPHP_M, $t83)[1]) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l3 = ($l4 - $l3) & 0xFFFFFFFF;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l5 = $l5;
C208::f208($l5);
$l5 = ($l5 + 4) & 0xFFFFFFFF;
$l4 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l3 = $l4;
$t84 = $l4;
if ($t84) { continue 1; }
break;
}
} while (false);
do {
$t85 = $l7; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$t86 = ((unpack('V', $__astroPHP_M, $t85)[1]) === 0);
if ($t86) { break 1; }
C208::f208($l7);
} while (false);
$t87 = $l0 + 316; $t88 = $l6; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$__astroPHP_M[$t87] = chr($t88 & 255); $__astroPHP_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroPHP_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroPHP_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = $l0 + 312; $t90 = $l2; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255); $__astroPHP_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroPHP_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroPHP_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$__astroPHP_G0 = ($l1 + 96) & 0xFFFFFFFF;
return $l8;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
