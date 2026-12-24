<?php
namespace AstroPHP\Internal\Generated;
final class C99 {
public static function f99($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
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
do {
$t0 = $l1 + 32; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l2;
if ($t1) { break 1; }
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l3 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l1; $t4 = 0; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$__astroPHP_M[$t3] = chr($t4 & 255); $__astroPHP_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroPHP_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroPHP_M[$t3 + 3] = chr(($t4 >> 24) & 255);
$l2 = 0;
do {
$t5 = ($l3 !== 1);
if ($t5) { break 1; }
$t6 = $l1 + 8; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$l3 = unpack('V', $__astroPHP_M, $t6)[1];
do {
$t7 = $l1 + 4; if ($t7 < 0 || $t7 + 4 > $__astroPHP_N) __oob($t7);
$l2 = unpack('V', $__astroPHP_M, $t7)[1];
$t8 = ($l2 === 0);
if ($t8) { break 1; }
$l2 = $l2;
$l4 = $l3;
break 2;
} while (false);
do {
do {
$t9 = $l1 + 12; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$l5 = unpack('V', $__astroPHP_M, $t9)[1];
$t10 = $l5;
if ($t10) { break 1; }
$l2 = $l3;
break 2;
} while (false);
do {
do {
$l2 = $l5 & 7;
$t11 = $l2;
if ($t11) { break 1; }
$l2 = $l3;
$l6 = $l5;
break 2;
} while (false);
$l4 = $l2;
$l3 = $l3;
$l7 = $l5;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l4 = $l8;
$t12 = $l3 + 408; if ($t12 < 0 || $t12 + 4 > $__astroPHP_N) __oob($t12);
$l2 = unpack('V', $__astroPHP_M, $t12)[1];
$l3 = $l2;
$l6 = ($l7 + 4294967295) & 0xFFFFFFFF;
$l7 = $l6;
$l9 = $l2;
$l2 = $l2;
$l6 = $l6;
$t13 = $l8;
if ($t13) { continue 1; }
break;
}
} while (false);
$l4 = $l6;
$l2 = $l2;
$l3 = $l9;
do {
$t14 = ($l5 >= 8);
if ($t14) { break 1; }
$l2 = $l3;
break 2;
} while (false);
$l2 = $l2;
$l4 = $l4;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t15 = $l2 + 408; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$t16 = (unpack('V', $__astroPHP_M, $t15)[1]) + 408; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = (unpack('V', $__astroPHP_M, $t16)[1]) + 408; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$t18 = (unpack('V', $__astroPHP_M, $t17)[1]) + 408; if ($t18 < 0 || $t18 + 4 > $__astroPHP_N) __oob($t18);
$t19 = (unpack('V', $__astroPHP_M, $t18)[1]) + 408; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$t20 = (unpack('V', $__astroPHP_M, $t19)[1]) + 408; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$t21 = (unpack('V', $__astroPHP_M, $t20)[1]) + 408; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = (unpack('V', $__astroPHP_M, $t21)[1]) + 408; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l7 = unpack('V', $__astroPHP_M, $t22)[1];
$l2 = $l7;
$l3 = ($l4 + 4294967288) & 0xFFFFFFFF;
$l4 = $l3;
$t23 = $l3;
if ($t23) { continue 1; }
break;
}
$l2 = $l7;
} while (false);
$l4 = 0;
} while (false);
$l3 = $l4;
do {
$l2 = $l2;
$t24 = ($l2 === 0);
if ($t24) { break 1; }
$l3 = $l3;
$l7 = $l2;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l7 = $l7;
$t25 = $l7 + 264; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$l2 = unpack('V', $__astroPHP_M, $t25)[1];
$l3 = $l3;
C84::f84($l7, ($l3) ? 456 : 408, 8);
$l3 = ($l2) ? (($l3 + 1) & 0xFFFFFFFF) : $l4;
$l4 = $l3;
$l3 = $l3;
$l7 = $l2;
$t26 = $l2;
if ($t26) { continue 1; }
break;
}
} while (false);
$t27 = $l0; $t28 = 0; if ($t27 < 0 || $t27 + 4 > $__astroPHP_N) __oob($t27);
$__astroPHP_M[$t27] = chr($t28 & 255); $__astroPHP_M[$t27 + 1] = chr(($t28 >> 8) & 255); $__astroPHP_M[$t27 + 2] = chr(($t28 >> 16) & 255); $__astroPHP_M[$t27 + 3] = chr(($t28 >> 24) & 255);
return;
} while (false);
$t29 = $l1 + 32; $t30 = ($l2 + 4294967295) & 0xFFFFFFFF; if ($t29 < 0 || $t29 + 4 > $__astroPHP_N) __oob($t29);
$__astroPHP_M[$t29] = chr($t30 & 255); $__astroPHP_M[$t29 + 1] = chr(($t30 >> 8) & 255); $__astroPHP_M[$t29 + 2] = chr(($t30 >> 16) & 255); $__astroPHP_M[$t29 + 3] = chr(($t30 >> 24) & 255);
do {
$t31 = $l1; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = ((unpack('V', $__astroPHP_M, $t31)[1]) !== 1);
if ($t32) { break 1; }
$t33 = $l1 + 4; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = unpack('V', $__astroPHP_M, $t33)[1];
if ($t34) { break 1; }
$t35 = $l1 + 8; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l2 = unpack('V', $__astroPHP_M, $t35)[1];
do {
do {
$t36 = $l1 + 12; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l5 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = $l5;
if ($t37) { break 1; }
$l7 = $l2;
break 2;
} while (false);
do {
do {
$l4 = $l5 & 7;
$t38 = $l4;
if ($t38) { break 1; }
$l2 = $l2;
$l6 = $l5;
break 2;
} while (false);
$l4 = $l4;
$l3 = $l2;
$l7 = $l5;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l8 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l4 = $l8;
$t39 = $l3 + 408; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l2 = unpack('V', $__astroPHP_M, $t39)[1];
$l3 = $l2;
$l6 = ($l7 + 4294967295) & 0xFFFFFFFF;
$l7 = $l6;
$l9 = $l2;
$l2 = $l2;
$l6 = $l6;
$t40 = $l8;
if ($t40) { continue 1; }
break;
}
} while (false);
$l4 = $l6;
$l2 = $l2;
$l7 = $l9;
$t41 = ($l5 < 8);
if ($t41) { break 1; }
$l2 = $l2;
$l4 = $l4;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t42 = $l2 + 408; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = (unpack('V', $__astroPHP_M, $t42)[1]) + 408; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$t44 = (unpack('V', $__astroPHP_M, $t43)[1]) + 408; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$t45 = (unpack('V', $__astroPHP_M, $t44)[1]) + 408; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$t46 = (unpack('V', $__astroPHP_M, $t45)[1]) + 408; if ($t46 < 0 || $t46 + 4 > $__astroPHP_N) __oob($t46);
$t47 = (unpack('V', $__astroPHP_M, $t46)[1]) + 408; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$t48 = (unpack('V', $__astroPHP_M, $t47)[1]) + 408; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$t49 = (unpack('V', $__astroPHP_M, $t48)[1]) + 408; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$l2 = unpack('V', $__astroPHP_M, $t49)[1];
$l7 = $l2;
$l2 = $l2;
$l3 = ($l4 + 4294967288) & 0xFFFFFFFF;
$l4 = $l3;
$t50 = $l3;
if ($t50) { continue 1; }
break;
}
} while (false);
$t51 = $l1 + 8; $t52 = 0; if ($t51 < 0 || $t51 + 8 > $__astroPHP_N) __oob($t51);
__st64($__astroPHP_M, $t51, $t52);
$t53 = $l1 + 4; $t54 = $l7; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255); $__astroPHP_M[$t53 + 1] = chr(($t54 >> 8) & 255); $__astroPHP_M[$t53 + 2] = chr(($t54 >> 16) & 255); $__astroPHP_M[$t53 + 3] = chr(($t54 >> 24) & 255);
$t55 = $l1; $t56 = 1; if ($t55 < 0 || $t55 + 4 > $__astroPHP_N) __oob($t55);
$__astroPHP_M[$t55] = chr($t56 & 255); $__astroPHP_M[$t55 + 1] = chr(($t56 >> 8) & 255); $__astroPHP_M[$t55 + 2] = chr(($t56 >> 16) & 255); $__astroPHP_M[$t55 + 3] = chr(($t56 >> 24) & 255);
} while (false);
do {
do {
$t57 = $l1; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$t58 = ((unpack('V', $__astroPHP_M, $t57)[1]) === 0);
if ($t58) { break 1; }
$t59 = $l1 + 12; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l8 = unpack('V', $__astroPHP_M, $t59)[1];
$t60 = $l1 + 8; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$l6 = unpack('V', $__astroPHP_M, $t60)[1];
$t61 = $l1 + 4; if ($t61 < 0 || $t61 + 4 > $__astroPHP_N) __oob($t61);
$l9 = unpack('V', $__astroPHP_M, $t61)[1];
do {
do {
while (true) {
\AstroPHP\Internal\Budget::tick();
$l4 = $l6;
$l7 = $l7;
$l3 = $l3;
$l5 = $l8;
$l2 = $l9;
$t62 = $l2 + 402; if ($t62 < 0 || $t62 + 2 > $__astroPHP_N) __oob($t62);
$t63 = ($l5 < ((ord($__astroPHP_M[$t62]) | (ord($__astroPHP_M[$t62 + 1]) << 8))));
if ($t63) { break 2; }
do {
do {
$t64 = $l2 + 264; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l9 = unpack('V', $__astroPHP_M, $t64)[1];
$t65 = ($l9 === 0);
if ($t65) { break 1; }
$t66 = $l2 + 400; if ($t66 < 0 || $t66 + 2 > $__astroPHP_N) __oob($t66);
$l8 = (ord($__astroPHP_M[$t66]) | (ord($__astroPHP_M[$t66 + 1]) << 8));
$l6 = ($l4 + 1) & 0xFFFFFFFF;
$l9 = $l9;
break 2;
} while (false);
$l8 = $l4;
$l6 = $l2;
$l9 = 0;
} while (false);
C84::f84($l2, ($l4) ? 456 : 408, 8);
$l4 = $l9;
$l6 = ($l4) ? $l6 : $l3;
$l3 = $l6;
$l8 = ($l4) ? $l8 : $l7;
$l7 = $l8;
$l8 = $l8;
$l6 = $l6;
$l9 = $l4;
$t67 = $l4;
if ($t67) { continue 1; }
break;
}
$l7 = 0;
break 2;
} while (false);
$l3 = ($l5 + 1) & 0xFFFFFFFF;
do {
$t68 = $l4;
if ($t68) { break 1; }
$l3 = $l3;
$l7 = $l2;
$l4 = 0;
break 2;
} while (false);
$l7 = ((($l2 + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 408) & 0xFFFFFFFF;
do {
do {
$l3 = $l4 & 7;
$t69 = $l3;
if ($t69) { break 1; }
$l10 = $l7;
$l11 = $l4;
break 2;
} while (false);
$l3 = $l3;
$l7 = $l7;
$l8 = $l4;
while (true) {
\AstroPHP\Internal\Budget::tick();
$l6 = ($l3 + 4294967295) & 0xFFFFFFFF;
$l3 = $l6;
$t70 = $l7; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$l9 = unpack('V', $__astroPHP_M, $t70)[1];
$l10 = ($l9 + 408) & 0xFFFFFFFF;
$l7 = $l10;
$l11 = ($l8 + 4294967295) & 0xFFFFFFFF;
$l8 = $l11;
$l9 = $l9;
$l10 = $l10;
$l11 = $l11;
$t71 = $l6;
if ($t71) { continue 1; }
break;
}
} while (false);
$l7 = $l11;
$l3 = $l10;
$l8 = $l9;
do {
do {
$t72 = ($l4 >= 8);
if ($t72) { break 1; }
$l3 = 0;
$l7 = $l8;
break 2;
} while (false);
$l3 = $l3;
$l7 = $l7;
while (true) {
\AstroPHP\Internal\Budget::tick();
$t73 = $l3; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$t74 = (unpack('V', $__astroPHP_M, $t73)[1]) + 408; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$t75 = (unpack('V', $__astroPHP_M, $t74)[1]) + 408; if ($t75 < 0 || $t75 + 4 > $__astroPHP_N) __oob($t75);
$t76 = (unpack('V', $__astroPHP_M, $t75)[1]) + 408; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$t77 = (unpack('V', $__astroPHP_M, $t76)[1]) + 408; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$t78 = (unpack('V', $__astroPHP_M, $t77)[1]) + 408; if ($t78 < 0 || $t78 + 4 > $__astroPHP_N) __oob($t78);
$t79 = (unpack('V', $__astroPHP_M, $t78)[1]) + 408; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$t80 = (unpack('V', $__astroPHP_M, $t79)[1]) + 408; if ($t80 < 0 || $t80 + 4 > $__astroPHP_N) __oob($t80);
$l6 = unpack('V', $__astroPHP_M, $t80)[1];
$l3 = ($l6 + 408) & 0xFFFFFFFF;
$l8 = ($l7 + 4294967288) & 0xFFFFFFFF;
$l7 = $l8;
$t81 = $l8;
if ($t81) { continue 1; }
break;
}
$l3 = 0;
$l7 = $l6;
} while (false);
$l4 = $l4;
} while (false);
$l4 = $l4;
$l3 = $l3;
$l7 = $l7;
$t82 = ($l7 === 0);
if ($t82) { break 2; }
$t83 = $l1 + 12; $t84 = $l3; if ($t83 < 0 || $t83 + 4 > $__astroPHP_N) __oob($t83);
$__astroPHP_M[$t83] = chr($t84 & 255); $__astroPHP_M[$t83 + 1] = chr(($t84 >> 8) & 255); $__astroPHP_M[$t83 + 2] = chr(($t84 >> 16) & 255); $__astroPHP_M[$t83 + 3] = chr(($t84 >> 24) & 255);
$t85 = $l1 + 8; $t86 = 0; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$__astroPHP_M[$t85] = chr($t86 & 255); $__astroPHP_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroPHP_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroPHP_M[$t85 + 3] = chr(($t86 >> 24) & 255);
$t87 = $l1 + 4; $t88 = $l7; if ($t87 < 0 || $t87 + 4 > $__astroPHP_N) __oob($t87);
$__astroPHP_M[$t87] = chr($t88 & 255); $__astroPHP_M[$t87 + 1] = chr(($t88 >> 8) & 255); $__astroPHP_M[$t87 + 2] = chr(($t88 >> 16) & 255); $__astroPHP_M[$t87 + 3] = chr(($t88 >> 24) & 255);
$t89 = $l0 + 8; $t90 = $l5; if ($t89 < 0 || $t89 + 4 > $__astroPHP_N) __oob($t89);
$__astroPHP_M[$t89] = chr($t90 & 255); $__astroPHP_M[$t89 + 1] = chr(($t90 >> 8) & 255); $__astroPHP_M[$t89 + 2] = chr(($t90 >> 16) & 255); $__astroPHP_M[$t89 + 3] = chr(($t90 >> 24) & 255);
$t91 = $l0 + 4; $t92 = $l4; if ($t91 < 0 || $t91 + 4 > $__astroPHP_N) __oob($t91);
$__astroPHP_M[$t91] = chr($t92 & 255); $__astroPHP_M[$t91 + 1] = chr(($t92 >> 8) & 255); $__astroPHP_M[$t91 + 2] = chr(($t92 >> 16) & 255); $__astroPHP_M[$t91 + 3] = chr(($t92 >> 24) & 255);
$t93 = $l0; $t94 = $l2; if ($t93 < 0 || $t93 + 4 > $__astroPHP_N) __oob($t93);
$__astroPHP_M[$t93] = chr($t94 & 255); $__astroPHP_M[$t93 + 1] = chr(($t94 >> 8) & 255); $__astroPHP_M[$t93 + 2] = chr(($t94 >> 16) & 255); $__astroPHP_M[$t93 + 3] = chr(($t94 >> 24) & 255);
return;
} while (false);
C1902::f1902(1061104);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C1902::f1902(1060840);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
